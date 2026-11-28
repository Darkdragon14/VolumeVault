<?php

namespace App\Actions\Runs;

use App\Actions\Backup\AdvanceBackupGroupRun;
use App\Actions\Backup\RunBackup;
use App\Actions\Backup\RunBackupGroup;
use App\Actions\Restore\RunRestore;
use App\Jobs\RunBackupGroupJob;
use App\Jobs\RunBackupJob;
use App\Jobs\RunRestoreJob;
use App\Models\BackupGroupRun;
use App\Models\BackupRun;
use App\Models\DockerHost;
use App\Models\RestoreRun;
use App\Services\Agents\DispatchAgentOperation;
use App\Services\Agents\HostWorkAdmission;
use App\Support\DeploymentMode;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Contracts\Queue\Factory as QueueFactory;
use Illuminate\Database\Query\Builder;
use Illuminate\Queue\DatabaseQueue;
use Illuminate\Queue\SyncQueue;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class DispatchQueuedRun
{
    public const LEASE_MINUTES = 5;

    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly QueueFactory $queue,
    ) {}

    public function handle(BackupRun|RestoreRun|BackupGroupRun $run): bool
    {
        $run->refresh();

        if ($run instanceof RestoreRun && ($relay = $run->archiveRelay) !== null && $relay->status !== 'ready'
            && ! ($run->target_docker_host_id === DockerHost::LOCAL_ID && $relay->status === 'downloading')) {
            return false;
        }

        if ($run instanceof BackupGroupRun && $run->member_run_ids !== null) {
            app(AdvanceBackupGroupRun::class)->handle($run);

            return true;
        }
        if ($run instanceof BackupRun && $run->belongsToGroupRun() && ! AdvanceBackupGroupRun::authorizes($run)) {
            return false;
        }

        if (($run instanceof BackupRun && $run->docker_host_id !== DockerHost::LOCAL_ID)
            || ($run instanceof RestoreRun && $run->target_docker_host_id !== DockerHost::LOCAL_ID)) {
            return app(DispatchAgentOperation::class)->handle($run);
        }

        if (app(HostWorkAdmission::class)->isWaiting($run)) {
            return false;
        }

        if (DeploymentMode::isOrchestrator()) {
            return false;
        }

        $connection = $this->queue->connection();
        if ($connection instanceof SyncQueue) {
            throw new RuntimeException('Queued backup and restore runs require an asynchronous queue connection; QUEUE_CONNECTION=sync is not supported.');
        }

        if ($run instanceof BackupRun && $run->trigger === BackupRun::TRIGGER_PRE_RESTORE) {
            return false;
        }

        if ($connection instanceof DatabaseQueue) {
            $database = $run->getConnection();
            $separateQueue = $connection->getDatabase() !== $database;

            if ($separateQueue && $database->transactionLevel() > 0) {
                $database->afterCommit(fn () => $this->publishToDatabase($run, separateQueue: true));

                return false;
            }

            return $this->publishToDatabase($run, $separateQueue);
        }

        return $this->publish($run);
    }

    private function publishToDatabase(BackupRun|RestoreRun|BackupGroupRun $run, bool $separateQueue): bool
    {
        $database = $run->getConnection();
        $query = $run->newQuery()->whereKey($run->getKey())->where('status', BackupRun::STATUS_QUEUED);

        if ($separateQueue) {
            // The queue insert can commit independently. Keep a durable token
            // even if the transaction around enqueue and confirmation rolls back.
            (clone $query)->whereNull('dispatch_token')
                ->tap(fn ($candidate) => app(HostWorkAdmission::class)->constrain($candidate))
                ->update(['dispatch_token' => (string) Str::uuid()]);
        }

        return $database->transaction(function () use ($query, $database, $run, $separateQueue): bool {
            // SQLite has no row locks. Acquire its write lock before checking the queue.
            if ($database->getDriverName() === 'sqlite') {
                (clone $query)->toBase()->update(['dispatch_token' => $database->raw('dispatch_token')]);
            }

            if ($query->lockForUpdate()->first() === null) {
                return false;
            }

            return $this->publish($run, immediate: true, reuseToken: $separateQueue);
        });
    }

    private function publish(BackupRun|RestoreRun|BackupGroupRun $run, bool $immediate = false, bool $reuseToken = false): bool
    {
        $run->refresh();

        if ($run->dispatch_published_at !== null) {
            return $this->republish($run, $immediate);
        }

        $attemptedAt = $run->dispatch_attempted_at;

        if ($attemptedAt?->isAfter(now()->subMinutes(self::LEASE_MINUTES))) {
            return false;
        }

        // A publisher can exit after inserting the job but before recording confirmation.
        if ($this->hasDatabasePayload($run)) {
            $confirmedAt = $attemptedAt ?? now();

            return $run->newQuery()
                ->whereKey($run->getKey())
                ->where('status', BackupRun::STATUS_QUEUED)
                ->where('dispatch_token', $run->dispatch_token)
                ->where('dispatch_attempted_at', $attemptedAt)
                ->whereNull('dispatch_published_at')
                ->update(['dispatch_attempted_at' => $confirmedAt, 'dispatch_published_at' => $confirmedAt]) === 1;
        }

        $attemptedAt = now();
        $dispatchToken = $reuseToken ? $run->dispatch_token : (string) Str::uuid();
        if ($dispatchToken === null) {
            return false;
        }
        $claimed = $run->newQuery()
            ->whereKey($run->getKey())
            ->where('status', BackupRun::STATUS_QUEUED)
            ->whereNull('dispatch_published_at')
            ->where(function ($query): void {
                $query->whereNull('dispatch_attempted_at')
                    ->orWhere('dispatch_attempted_at', '<=', now()->subMinutes(self::LEASE_MINUTES));
            })
            ->tap(fn ($query) => app(HostWorkAdmission::class)->constrain($query))
            ->update([
                'dispatch_token' => $dispatchToken,
                'dispatch_attempted_at' => $attemptedAt,
            ]);

        if ($claimed === 0) {
            return false;
        }

        try {
            $this->dispatch($run, $dispatchToken, $immediate);
        } catch (Throwable $exception) {
            $run->newQuery()
                ->whereKey($run->getKey())
                ->where('status', BackupRun::STATUS_QUEUED)
                ->where('dispatch_token', $dispatchToken)
                ->update([
                    'dispatch_token' => null,
                    'dispatch_attempted_at' => null,
                    'dispatch_published_at' => null,
                ]);

            throw $exception;
        }

        $publishedAt = now();
        $published = $run->newQuery()
            ->whereKey($run->getKey())
            ->where('status', BackupRun::STATUS_QUEUED)
            ->where('dispatch_token', $dispatchToken)
            ->whereNull('dispatch_published_at')
            ->update(['dispatch_published_at' => $publishedAt]);

        if ($published === 1) {
            $run->forceFill([
                'dispatch_token' => $dispatchToken,
                'dispatch_attempted_at' => $attemptedAt,
                'dispatch_published_at' => $publishedAt,
            ]);
        } else {
            $run->refresh();
        }

        return true;
    }

    private function republish(BackupRun|RestoreRun|BackupGroupRun $run, bool $immediate): bool
    {
        $dispatchToken = (string) $run->dispatch_token;

        if ($dispatchToken === '' || $run->dispatch_attempted_at === null || $run->dispatch_published_at === null) {
            return false;
        }

        $previousAttemptedAt = $run->dispatch_attempted_at;
        $publishedAt = $run->dispatch_published_at;

        if ($previousAttemptedAt->isAfter($publishedAt)
            || $publishedAt->isAfter(now()->subMinutes(self::LEASE_MINUTES))
            || $this->hasDatabasePayload($run)) {
            return false;
        }

        $attemptedAt = now();
        $claimed = $run->newQuery()
            ->whereKey($run->getKey())
            ->where('status', BackupRun::STATUS_QUEUED)
            ->where('dispatch_token', $dispatchToken)
            ->where('dispatch_attempted_at', '<=', $publishedAt)
            ->where('dispatch_published_at', '<=', now()->subMinutes(self::LEASE_MINUTES))
            ->tap(fn ($query) => app(HostWorkAdmission::class)->constrain($query))
            ->update(['dispatch_attempted_at' => $attemptedAt]);

        if ($claimed === 0) {
            $run->refresh();

            return false;
        }

        try {
            $this->dispatch($run, $dispatchToken, $immediate);
        } catch (Throwable $exception) {
            $run->newQuery()
                ->whereKey($run->getKey())
                ->where('status', BackupRun::STATUS_QUEUED)
                ->where('dispatch_token', $dispatchToken)
                ->where('dispatch_attempted_at', $attemptedAt)
                ->where('dispatch_published_at', $publishedAt)
                ->update(['dispatch_attempted_at' => $previousAttemptedAt]);

            $run->forceFill(['dispatch_attempted_at' => $previousAttemptedAt]);

            throw $exception;
        }

        $run->forceFill(['dispatch_attempted_at' => $attemptedAt]);

        return true;
    }

    private function dispatch(BackupRun|RestoreRun|BackupGroupRun $run, string $dispatchToken, bool $immediate): void
    {
        $job = $this->job($run, $dispatchToken);
        $this->dispatcher->dispatch($immediate ? $job->beforeCommit() : $job);
    }

    public function hasDatabasePayload(BackupRun|RestoreRun|BackupGroupRun $run, bool $currentRead = false): bool
    {
        $token = $run->dispatch_token;
        if ($token === null || $token === '') {
            return false;
        }

        $connection = $this->queue->connection();
        if (! $connection instanceof DatabaseQueue) {
            return false;
        }

        // These jobs are unencrypted and dispatched with only the run ID and
        // token. Compare Laravel's serialized command without deserializing
        // queue data. Reservations and releases preserve this command.
        $commands = $this->serializedCommands($run, $token);

        $database = $connection->getDatabase();
        $jobs = $this->databaseJobs($connection);

        // Laravel stores the payload as text, including on PostgreSQL. Narrow
        // the candidates by the UUID before checking the decoded payload.
        if (Str::isUuid($token)) {
            $jobs->whereLike('payload', '%'.$token.'%');
        }

        if ($currentRead && in_array($database->getDriverName(), ['mysql', 'mariadb'], true) && $database->transactionLevel() > 0) {
            // A MySQL repeatable-read snapshot can predate the locked run row.
            $jobs->sharedLock();
        }

        return $jobs->select('payload')->cursor()
            ->contains(function (object $row) use ($commands): bool {
                $data = json_decode($row->payload, true)['data'] ?? [];

                return ($data['commandName'] ?? null) === $commands['class'] && in_array($data['command'] ?? null, $commands['payloads'], true);
            });
    }

    /** @return array<string, array<string, true>> */
    public function databasePayloadSnapshot(): array
    {
        $queue = $this->queue->connection();
        if (! $queue instanceof DatabaseQueue) {
            return [];
        }

        $snapshot = [];
        foreach ($this->databaseJobs($queue)->select('payload')->cursor() as $row) {
            $data = json_decode($row->payload, true)['data'] ?? [];
            $class = $data['commandName'] ?? null;
            $command = $data['command'] ?? null;
            if (in_array($class, [RunBackupJob::class, RunRestoreJob::class, RunBackupGroupJob::class], true) && is_string($command)) {
                $snapshot[$class][$command] = true;
            }
        }

        return $snapshot;
    }

    /** @param array<string, array<string, true>> $snapshot */
    public function snapshotHasPayload(BackupRun|RestoreRun|BackupGroupRun $run, array $snapshot): bool
    {
        if ($run->dispatch_token === null) {
            return false;
        }

        $commands = $this->serializedCommands($run, $run->dispatch_token);

        foreach ($commands['payloads'] as $payload) {
            if (isset($snapshot[$commands['class']][$payload])) {
                return true;
            }
        }

        return false;
    }

    private function databaseJobs(DatabaseQueue $queue): Builder
    {
        return $queue->getDatabase()
            ->table(config('queue.connections.'.$queue->getConnectionName().'.table'))
            ->useWritePdo()
            ->where('queue', $queue->getQueue(null));
    }

    /** @return array{class: class-string, payloads: list<string>} */
    private function serializedCommands(BackupRun|RestoreRun|BackupGroupRun $run, string $token): array
    {
        $job = $this->job($run, $token);

        return ['class' => $job::class, 'payloads' => [serialize($job), serialize($job->beforeCommit())]];
    }

    private function publicationMayBeLost(BackupRun|RestoreRun|BackupGroupRun $run): bool
    {
        try {
            return ! $this->hasDatabasePayload($run, currentRead: true);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }

    public function failExpiredRetryWindow(BackupRun|RestoreRun|BackupGroupRun $run, string $token): void
    {
        $reason = new RuntimeException('Queue retry window expired before the run could start.');

        if ($run instanceof BackupRun) {
            $backup = app(RunBackup::class);
            if ($backup->markFailed($run, $reason, BackupRun::STATUS_QUEUED, expectedDispatchToken: $token)) {
                $backup->applyPendingLabelReconciliationIfReady($run);
            }
        } elseif ($run instanceof RestoreRun) {
            $restore = app(RunRestore::class);
            if ($restore->markFailed($run, $reason, RestoreRun::STATUS_QUEUED, expectedDispatchToken: $token)) {
                $restore->applyPendingLabelReconciliationIfReady($run);
            }
        } else {
            app(RunBackupGroup::class)->markFailed($run, $reason, BackupGroupRun::STATUS_QUEUED, expectedDispatchToken: $token);
        }
    }

    public function publicationExhausted(BackupRun|RestoreRun|BackupGroupRun $run, CarbonInterface $cutoff): bool
    {
        return $run->dispatch_attempted_at !== null
            && $run->dispatch_published_at !== null
            && $run->dispatch_attempted_at->isAfter($run->dispatch_published_at)
            && $run->dispatch_attempted_at->lessThan($cutoff)
            && $this->publicationMayBeLost($run);
    }

    private function job(BackupRun|RestoreRun|BackupGroupRun $run, string $dispatchToken): RunBackupJob|RunRestoreJob|RunBackupGroupJob
    {
        return match (true) {
            $run instanceof BackupRun => new RunBackupJob($run->getKey(), $dispatchToken),
            $run instanceof RestoreRun => new RunRestoreJob($run->getKey(), $dispatchToken),
            $run instanceof BackupGroupRun => new RunBackupGroupJob($run->getKey(), $dispatchToken),
        };
    }
}

<?php

namespace App\Jobs;

use App\Actions\Backup\RunBackupGroup;
use App\Actions\Runs\DispatchQueuedRun;
use App\Models\BackupGroupRun;
use App\Services\Agents\HostWorkAdmission;
use App\Support\DeploymentMode;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Throwable;

class RunBackupGroupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 0;

    public ?string $dispatchToken = null;

    public function __construct(public readonly int $backupGroupRunId, ?string $dispatchToken = null)
    {
        $this->dispatchToken = $dispatchToken;
    }

    /**
     * A group run drives its members sequentially and each may wait on its
     * volume lock, so use a time-based budget rather than a fixed try count.
     * RunBackupGroup catches member failures and never throws for them, so this
     * only affects genuine infrastructure faults. Aligned with the member locks.
     */
    public function retryUntil(): Carbon
    {
        return now()->addDay();
    }

    public function middleware(): array
    {
        // Serialize on the group (not the individual run) so two runs of the same
        // group — e.g. a manual run racing a scheduled one — can never fan out to
        // the same member volumes concurrently.
        $run = BackupGroupRun::find($this->backupGroupRunId);
        $key = 'backup-group-'.($run?->backup_job_group_id ?? $this->backupGroupRunId);

        // shared() so the cache key is exactly the prefixed key (no job-class
        // segment), which lets stale-run reconciliation force-release an orphaned
        // group lock via VolumeJobLock::cacheKeyFor() after a worker crash.
        //
        // releaseAfter(60): a group backup can run longer than the queue's
        // retry_after, so the job may be redelivered while the first worker is
        // still running it. Without releaseAfter the redelivered copy that loses
        // the lock is dropped (or churns); instead it is released back with a delay
        // and keeps retrying (under retryUntil) until the lock frees — at which
        // point RunBackupGroup's atomic claim finds the run terminal and no-ops.
        return [(new WithoutOverlapping($key))->shared()->releaseAfter(60)->expireAfter(86400)];
    }

    public function handle(RunBackupGroup $runBackupGroup): void
    {
        if (DeploymentMode::isOrchestrator()) {
            return;
        }

        $groupRun = BackupGroupRun::findOrFail($this->backupGroupRunId);

        if (app(HostWorkAdmission::class)->isWaiting($groupRun)) {
            $this->release(60);

            return;
        }

        $runBackupGroup->handle($groupRun);

        if (app(HostWorkAdmission::class)->isWaiting($groupRun->refresh())) {
            $this->release(60);
        }
    }

    /**
     * Queue failure is not authoritative for terminal lifecycle state. It may only
     * make a still-queued run eligible for publication again; a worker that already
     * claimed the row keeps its running state and publication markers.
     */
    public function failed(Throwable $exception): void
    {
        if ($this->dispatchToken !== null && RunDatabaseQueue::retryWindowExpired($this->job)) {
            $run = BackupGroupRun::find($this->backupGroupRunId);
            if ($run !== null) {
                app(DispatchQueuedRun::class)->failExpiredRetryWindow($run, $this->dispatchToken);
            }

            return;
        }

        BackupGroupRun::query()
            ->whereKey($this->backupGroupRunId)
            ->where('status', BackupGroupRun::STATUS_QUEUED)
            ->where('dispatch_token', $this->dispatchToken)
            ->update([
                'dispatch_token' => null,
                'dispatch_attempted_at' => null,
                'dispatch_published_at' => null,
            ]);
    }
}

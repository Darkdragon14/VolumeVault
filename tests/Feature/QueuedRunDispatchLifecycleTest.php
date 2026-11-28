<?php

namespace Tests\Feature;

use App\Actions\Backup\RunBackup;
use App\Actions\Backup\RunBackupGroup;
use App\Actions\Runs\DispatchQueuedRun;
use App\Jobs\RunBackupGroupJob;
use App\Jobs\RunBackupJob;
use App\Jobs\RunRestoreJob;
use App\Models\BackupDestination;
use App\Models\BackupGroupRun;
use App\Models\BackupJob;
use App\Models\BackupJobGroup;
use App\Models\BackupRun;
use App\Models\RestoreRun;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class QueuedRunDispatchLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['queue.default' => 'database']);
    }

    public function test_a_database_queue_backlog_does_not_republish_or_fail_a_waiting_backup(): void
    {
        $busy = $this->backupRun([
            'source_type_snapshot' => BackupJob::SOURCE_TYPE_DOCKER_VOLUME,
            'source_volume_name' => 'app_data',
        ]);
        $waiting = $this->backupRun([
            'source_type_snapshot' => BackupJob::SOURCE_TYPE_DOCKER_VOLUME,
            'source_volume_name' => 'other_volume',
        ]);
        app(DispatchQueuedRun::class)->handle($busy);
        app(DispatchQueuedRun::class)->handle($waiting);
        $attemptedAt = $waiting->dispatch_attempted_at;

        $queue = Queue::connection('database');
        $reserved = $queue->pop();
        $this->assertNotNull($reserved);
        $this->assertSame(RunBackupJob::class, $reserved->resolveName());
        $busy->update(['status' => BackupRun::STATUS_RUNNING, 'started_at' => now()]);

        $this->travel(6)->minutes();
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();
        $this->travel(16)->minutes();
        $busy->update(['last_heartbeat_at' => now()]);
        $this->artisan('volumevault:reconcile-stale-runs')->assertSuccessful();

        $this->assertSame(BackupRun::STATUS_QUEUED, $waiting->refresh()->status);
        $this->assertTrue($attemptedAt->equalTo($waiting->dispatch_attempted_at));
        $this->assertDatabaseCount('jobs', 2);

        $this->travel(25)->hours();
        $reserved->delete();
        $busy->update(['status' => BackupRun::STATUS_SUCCESS]);
        $this->mock(RunBackup::class)->shouldReceive('handle')->once()
            ->withArgs(fn (BackupRun $run): bool => $run->is($waiting))
            ->andReturnUsing(fn (BackupRun $run) => $run->update(['status' => BackupRun::STATUS_SUCCESS]));

        $this->artisan('queue:work', ['--once' => true, '--sleep' => 0])->assertSuccessful();
        $this->assertSame(BackupRun::STATUS_SUCCESS, $waiting->refresh()->status);
        $this->assertDatabaseCount('jobs', 0);
    }

    public function test_dispatch_sweep_reads_all_intact_backlog_payloads_in_one_query(): void
    {
        $dispatch = app(DispatchQueuedRun::class);
        foreach (range(1, 12) as $index) {
            $this->assertTrue($dispatch->handle($this->backupRun(['source_volume_name' => 'volume_'.$index])));
        }

        $transactionLevel = DB::transactionLevel();
        $payloadReadLevels = [];
        DB::listen(function ($event) use (&$payloadReadLevels): void {
            $sql = str_replace(['`', '"'], '', $event->sql);
            if (str_starts_with($sql, 'select payload from jobs ')) {
                $payloadReadLevels[] = $event->connection->transactionLevel();
            }
        });

        $this->travel(6)->minutes();
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();
        $this->assertSame([$transactionLevel], $payloadReadLevels);
        $this->assertDatabaseCount('jobs', 12);
    }

    public function test_legacy_database_payload_gets_its_retry_window_on_first_reservation(): void
    {
        $run = $this->backupRun();
        $token = (string) Str::uuid();
        $run->forceFill([
            'dispatch_token' => $token,
            'dispatch_attempted_at' => now(),
            'dispatch_published_at' => now(),
        ])->save();
        Queue::connection('database')->push(new RunBackupJob($run->id, $token));
        $this->travel(25)->hours();
        $this->mock(RunBackup::class)->shouldReceive('handle')->once()
            ->withArgs(fn (BackupRun $candidate): bool => $candidate->is($run))
            ->andReturnUsing(fn (BackupRun $candidate) => $candidate->update(['status' => BackupRun::STATUS_SUCCESS]));

        $this->artisan('queue:work', ['--once' => true, '--sleep' => 0])->assertSuccessful();

        $this->assertSame(BackupRun::STATUS_SUCCESS, $run->refresh()->status);
        $this->assertDatabaseCount('jobs', 0);
        $this->assertDatabaseCount('failed_jobs', 0);
    }

    public function test_legacy_released_payload_adopts_its_last_progress_as_the_retry_window_start(): void
    {
        $run = $this->backupRun();
        $queue = Queue::connection('database');
        $queue->push(new RunBackupJob($run->id, (string) Str::uuid()));
        $this->travel(23)->hours();
        $lastProgress = now()->timestamp;
        DB::table('jobs')->update(['attempts' => 1, 'created_at' => $lastProgress]);

        $this->travel(2)->hours();
        $job = $queue->pop();

        $this->assertNotNull($job);
        $this->assertSame(2, $job->attempts());
        $this->assertSame($lastProgress + 86400, $job->retryUntil());
    }

    public function test_expired_database_queue_jobs_fail_the_run_instead_of_restarting_the_retry_window(): void
    {
        $runs = [$this->backupRun(), $this->restoreRun(), $this->groupRun()];
        $queue = Queue::connection('database');

        foreach ($runs as $run) {
            $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));
        }

        foreach ($runs as $run) {
            $job = $queue->pop();
            $this->assertNotNull($job);
            $job->release(60);
        }

        $this->travel(25)->hours();
        foreach ($runs as $run) {
            $this->artisan('queue:work', ['--once' => true, '--sleep' => 0])->assertSuccessful();
            $this->assertSame(BackupRun::STATUS_FAILED, $run->refresh()->status);
            $this->assertStringContainsString('Queue retry window expired', $run->error_message);
        }

        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();
        $this->assertSame(0, $queue->size());
        $this->assertDatabaseCount('failed_jobs', 3);
    }

    public function test_expiration_marks_the_run_terminal_before_the_database_job_is_deleted(): void
    {
        $run = $this->backupRun();
        app(DispatchQueuedRun::class)->handle($run);
        $queue = Queue::connection('database');
        $job = $queue->pop();
        $this->assertNotNull($job);
        $deadline = $job->retryUntil();
        $job->release(60);

        $statusAtDeletion = null;
        DB::listen(function ($event) use ($run, &$statusAtDeletion): void {
            if ($statusAtDeletion === null && str_starts_with($event->sql, 'delete from ') && str_contains($event->sql, 'jobs')) {
                $statusAtDeletion = $run->fresh()->status;
            }
        });

        $this->travelTo(now()->setTimestamp($deadline));
        $this->artisan('queue:work', ['--once' => true, '--sleep' => 0])->assertSuccessful();
        $this->assertSame(BackupRun::STATUS_FAILED, $statusAtDeletion);
    }

    public function test_database_queue_alias_to_the_same_sqlite_file_shares_the_run_transaction(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'vv-queue-');
        $this->assertIsString($file);
        $original = DB::getDefaultConnection();
        config([
            'database.connections.runs_file' => ['driver' => 'sqlite', 'database' => $file, 'foreign_key_constraints' => true],
            'database.connections.queue_alias' => ['driver' => 'sqlite', 'database' => $file, 'busy_timeout' => 1],
            'queue.connections.database.connection' => 'queue_alias',
        ]);
        DB::setDefaultConnection('runs_file');

        try {
            $this->artisan('migrate', ['--force' => true])->assertSuccessful();
            $run = $this->backupRun();
            $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));
            $this->assertNotNull($run->refresh()->dispatch_published_at);
            $this->assertSame(1, DB::connection('queue_alias')->table('jobs')->count());

            config(['database.connections.queue_alias.prefix' => 'queue_']);
            DB::purge('queue_alias');
            config([
                'queue.connections.prefixed_alias' => config('queue.connections.database'),
                'queue.default' => 'prefixed_alias',
            ]);
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('must use the same table prefix');
            app(DispatchQueuedRun::class)->handle($this->backupRun());
        } finally {
            DB::setDefaultConnection($original);
            DB::purge('queue_alias');
            DB::purge('runs_file');
            unlink($file);
        }
    }

    public function test_slow_database_publication_keeps_the_enqueue_and_lease_in_one_transaction(): void
    {
        $run = $this->backupRun();
        $transactionLevel = DB::transactionLevel();
        $queue = Queue::connection('database');
        $this->mock(Dispatcher::class)->shouldReceive('dispatch')->once()
            ->andReturnUsing(function (RunBackupJob $job) use ($queue, $transactionLevel): int {
                $this->assertGreaterThan($transactionLevel, DB::transactionLevel());
                $this->travel(21)->minutes();
                $queue->push($job);

                return 1;
            });

        $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();
        $this->artisan('volumevault:reconcile-stale-runs')->assertSuccessful();

        $this->assertSame(BackupRun::STATUS_QUEUED, $run->refresh()->status);
        $this->assertTrue($run->dispatch_published_at->greaterThan($run->dispatch_attempted_at));
        $this->assertDatabaseCount('jobs', 1);
    }

    public function test_database_queue_keeps_the_first_reservation_deadline_after_release(): void
    {
        $run = $this->backupRun();
        app(DispatchQueuedRun::class)->handle($run);
        $this->travel(25)->hours();
        $queue = Queue::connection('database');
        $first = $queue->pop();
        $this->assertNotNull($first);
        $this->assertSame(now()->addDay()->timestamp, $first->retryUntil());
        $first->release(60);

        DB::table('jobs')->update(['attempts' => 255]);
        $this->travel(2)->minutes();
        $second = $queue->pop();
        $this->assertNotNull($second);
        $this->assertSame(256, $second->attempts());
        $this->assertSame($first->retryUntil(), $second->retryUntil());
    }

    public function test_database_queue_on_a_separate_connection_recovers_an_insert_after_publication_rolls_back(): void
    {
        config([
            'database.connections.separate_queue' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'queue.connections.database.connection' => 'separate_queue',
        ]);
        $queueDatabase = DB::connection('separate_queue');
        $queueDatabase->getSchemaBuilder()->create('jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        $run = $this->backupRun();
        $this->mock(Dispatcher::class)->shouldReceive('dispatch')->once()
            ->andReturnUsing(function (RunBackupJob $job): never {
                Queue::connection('database')->push($job);

                throw new RuntimeException('Interrupted after enqueue.');
            });

        try {
            app(DispatchQueuedRun::class)->handle($run);
            $this->fail('The simulated publication interruption should propagate.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Interrupted after enqueue.', $exception->getMessage());
        }

        $token = $run->refresh()->dispatch_token;
        $this->assertNotNull($token);
        $this->assertNull($run->dispatch_published_at);
        $this->assertSame(1, $queueDatabase->table('jobs')->count());

        $this->travel(6)->minutes();
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();

        $this->assertSame(1, $queueDatabase->table('jobs')->count());
        $this->assertSame($token, $run->refresh()->dispatch_token);
        $this->assertNotNull($run->dispatch_published_at);
    }

    public function test_database_queue_recovers_a_missing_publication_then_fails_when_both_payloads_are_lost(): void
    {
        $runs = [$this->backupRun(), $this->restoreRun(), $this->groupRun()];

        foreach ($runs as $run) {
            $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));
        }
        $this->assertDatabaseCount('jobs', 3);
        DB::table('jobs')->delete();

        $this->travel(6)->minutes();
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();
        $this->assertDatabaseCount('jobs', 3);

        $this->travel(16)->minutes();
        $this->artisan('volumevault:reconcile-stale-runs')->assertSuccessful();
        foreach ($runs as $run) {
            $this->assertSame(BackupRun::STATUS_QUEUED, $run->refresh()->status);
        }

        DB::table('jobs')->delete();
        $this->artisan('volumevault:reconcile-stale-runs')->assertSuccessful();
        foreach ($runs as $run) {
            $this->assertSame(BackupRun::STATUS_FAILED, $run->refresh()->status);
        }
    }

    public function test_database_queue_confirms_an_inserted_but_unconfirmed_payload_without_republishing(): void
    {
        config(['queue.connections.database.queue' => 'custom-backups']);
        $run = $this->backupRun();
        $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));
        $token = $run->dispatch_token;
        $this->assertDatabaseHas('jobs', ['queue' => 'custom-backups']);
        $run->refresh()->forceFill(['dispatch_published_at' => null])->save();
        $this->assertNull($run->fresh()->dispatch_published_at);

        $this->travel(6)->minutes();
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();

        $this->assertSame($token, $run->refresh()->dispatch_token);
        $this->assertTrue($run->dispatch_attempted_at->equalTo($run->dispatch_published_at));
        $this->assertDatabaseCount('jobs', 1);
    }

    public function test_database_queue_recognizes_reserved_and_delayed_payloads_but_not_other_generations(): void
    {
        $run = $this->backupRun();
        $dispatch = app(DispatchQueuedRun::class);
        $this->assertTrue($dispatch->handle($run));
        $queue = Queue::connection('database');
        $job = $queue->pop();
        $this->assertNotNull($job);
        $this->assertTrue($dispatch->hasDatabasePayload($run));

        $job->release(3600);
        $this->assertNull($queue->pop());
        $this->assertTrue($dispatch->hasDatabasePayload($run));

        $queue->clear();
        $queue->push(new RunBackupJob($run->id, 'different-generation'));
        $queue->push(new RunBackupJob($run->id + 1, $run->dispatch_token));
        $queue->push(new RunBackupJob($run->id, $run->dispatch_token), queue: 'metadata');
        $this->assertFalse($dispatch->hasDatabasePayload($run));
    }

    public function test_queue_lookup_failure_does_not_prove_a_publication_was_lost(): void
    {
        Exceptions::fake();
        $run = $this->backupRun();
        $run->forceFill([
            'dispatch_token' => (string) Str::uuid(),
            'dispatch_published_at' => now()->subMinutes(30),
            'dispatch_attempted_at' => now()->subMinutes(20),
        ])->save();
        config(['queue.connections.database.connection' => 'unavailable_queue_connection']);

        $this->artisan('volumevault:reconcile-stale-runs')->assertSuccessful();

        $this->assertSame(BackupRun::STATUS_QUEUED, $run->refresh()->status);
        Exceptions::assertReported(InvalidArgumentException::class);
    }

    public function test_dispatch_exceptions_clear_each_run_type_lease_and_leave_the_runs_recoverable(): void
    {
        $runs = [$this->backupRun(), $this->restoreRun(), $this->groupRun()];
        $this->mock(Dispatcher::class)
            ->shouldReceive('dispatch')
            ->times(count($runs))
            ->andThrow(new RuntimeException('queue unavailable'));

        foreach ($runs as $run) {
            try {
                app(DispatchQueuedRun::class)->handle($run);
                $this->fail('The dispatch exception should be propagated.');
            } catch (RuntimeException $exception) {
                $this->assertSame('queue unavailable', $exception->getMessage());
            }

            $run->refresh();
            $this->assertSame(BackupRun::STATUS_QUEUED, $run->status);
            $this->assertNull($run->dispatch_token);
            $this->assertNull($run->dispatch_attempted_at);
            $this->assertNull($run->dispatch_published_at);
        }
    }

    public function test_sync_queue_is_rejected_before_any_run_is_claimed(): void
    {
        config(['queue.default' => 'sync']);

        foreach ([$this->backupRun(), $this->restoreRun(), $this->groupRun()] as $run) {
            try {
                app(DispatchQueuedRun::class)->handle($run);
                $this->fail('The synchronous queue should be rejected.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString('QUEUE_CONNECTION=sync is not supported', $exception->getMessage());
            }

            $run->refresh();
            $this->assertSame(BackupRun::STATUS_QUEUED, $run->status);
            $this->assertNull($run->dispatch_token);
            $this->assertNull($run->dispatch_attempted_at);
            $this->assertNull($run->dispatch_published_at);
        }
    }

    public function test_sweep_redispatches_backup_restore_and_group_runs_with_missing_or_stale_leases(): void
    {
        Queue::fake();
        $backupRun = $this->backupRun();
        $restoreRun = $this->restoreRun();
        $groupRun = $this->groupRun();
        $restoreRun->forceFill(['dispatch_attempted_at' => now()->subMinutes(DispatchQueuedRun::LEASE_MINUTES + 1)])->save();
        $groupRun->forceFill(['dispatch_attempted_at' => now()->subMinutes(DispatchQueuedRun::LEASE_MINUTES + 1)])->save();

        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();

        $backupRun->refresh();
        $restoreRun->refresh();
        $groupRun->refresh();
        Queue::assertPushed(RunBackupJob::class, fn (RunBackupJob $job): bool => $job->backupRunId === $backupRun->id && $job->dispatchToken === $backupRun->dispatch_token);
        Queue::assertPushed(RunRestoreJob::class, fn (RunRestoreJob $job): bool => $job->restoreRunId === $restoreRun->id && $job->dispatchToken === $restoreRun->dispatch_token);
        Queue::assertPushed(RunBackupGroupJob::class, fn (RunBackupGroupJob $job): bool => $job->backupGroupRunId === $groupRun->id && $job->dispatchToken === $groupRun->dispatch_token);
        $this->assertNotNull($backupRun->dispatch_token);
        $this->assertNotNull($restoreRun->dispatch_token);
        $this->assertNotNull($groupRun->dispatch_token);
        $this->assertNotNull($backupRun->dispatch_attempted_at);
        $this->assertNotNull($restoreRun->dispatch_attempted_at);
        $this->assertNotNull($groupRun->dispatch_attempted_at);
        $this->assertNotNull($backupRun->dispatch_published_at);
        $this->assertNotNull($restoreRun->dispatch_published_at);
        $this->assertNotNull($groupRun->dispatch_published_at);
    }

    public function test_sweep_does_not_republish_a_fresh_confirmed_payload(): void
    {
        Queue::fake();
        $run = $this->backupRun();
        $run->forceFill([
            'dispatch_attempted_at' => now(),
            'dispatch_published_at' => now(),
        ])->save();

        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();

        Queue::assertNotPushed(RunBackupJob::class, fn (RunBackupJob $job): bool => $job->backupRunId === $run->id);
        $this->assertSame($run->dispatch_published_at->timestamp, $run->fresh()->dispatch_published_at->timestamp);
    }

    public function test_sweep_republishes_stale_confirmed_payloads_without_invalidating_the_existing_generation(): void
    {
        Queue::fake();
        $runs = [$this->backupRun(), $this->restoreRun(), $this->groupRun()];
        $publishedAt = now()->subMinutes(DispatchQueuedRun::LEASE_MINUTES + 1);

        foreach ($runs as $run) {
            $run->forceFill([
                'dispatch_token' => 'lost-'.$run::class,
                'dispatch_attempted_at' => $publishedAt,
                'dispatch_published_at' => $publishedAt,
            ])->save();
        }

        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();
        $this->travel(DispatchQueuedRun::LEASE_MINUTES + 1)->minutes();
        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();

        foreach ($runs as $run) {
            $run->refresh();
            $this->assertSame('lost-'.$run::class, $run->dispatch_token);
            $this->assertSame($publishedAt->timestamp, $run->dispatch_published_at->timestamp);
            $this->assertTrue($run->dispatch_attempted_at->isAfter($run->dispatch_published_at));
        }

        Queue::assertPushed(RunBackupJob::class, 1);
        Queue::assertPushed(RunRestoreJob::class, 1);
        Queue::assertPushed(RunBackupGroupJob::class, 1);
    }

    public function test_failed_stale_republication_restores_the_previous_attempt_lease(): void
    {
        $run = $this->backupRun();
        $attemptedAt = now()->subMinutes(DispatchQueuedRun::LEASE_MINUTES + 2);
        $publishedAt = now()->subMinutes(DispatchQueuedRun::LEASE_MINUTES + 1);
        $run->forceFill([
            'dispatch_token' => 'existing-generation',
            'dispatch_attempted_at' => $attemptedAt,
            'dispatch_published_at' => $publishedAt,
        ])->save();
        $this->mock(Dispatcher::class)
            ->shouldReceive('dispatch')
            ->once()
            ->andThrow(new RuntimeException('queue unavailable'));

        try {
            app(DispatchQueuedRun::class)->handle($run);
            $this->fail('The dispatch exception should be propagated.');
        } catch (RuntimeException $exception) {
            $this->assertSame('queue unavailable', $exception->getMessage());
        }

        $run->refresh();
        $this->assertSame('existing-generation', $run->dispatch_token);
        $this->assertSame($attemptedAt->timestamp, $run->dispatch_attempted_at->timestamp);
        $this->assertSame($publishedAt->timestamp, $run->dispatch_published_at->timestamp);
    }

    public function test_stale_failed_payloads_cannot_clear_a_newer_dispatch_generation(): void
    {
        foreach ([$this->backupRun(), $this->restoreRun(), $this->groupRun()] as $run) {
            $newToken = 'new-'.$run::class;
            $attemptedAt = now()->subMinute();
            $publishedAt = now();
            $run->forceFill([
                'dispatch_token' => $newToken,
                'dispatch_attempted_at' => $attemptedAt,
                'dispatch_published_at' => $publishedAt,
            ])->save();

            $this->queueJob($run, 'old-'.$run::class)->failed(new RuntimeException('stale payload'));

            $run->refresh();
            $this->assertSame($newToken, $run->dispatch_token);
            $this->assertSame($attemptedAt->timestamp, $run->dispatch_attempted_at->timestamp);
            $this->assertSame($publishedAt->timestamp, $run->dispatch_published_at->timestamp);
        }
    }

    public function test_current_failed_payloads_clear_their_dispatch_generation(): void
    {
        foreach ([$this->backupRun(), $this->restoreRun(), $this->groupRun()] as $run) {
            $token = 'current-'.$run::class;
            $run->forceFill([
                'dispatch_token' => $token,
                'dispatch_attempted_at' => now(),
                'dispatch_published_at' => now(),
            ])->save();

            $this->queueJob($run, $token)->failed(new RuntimeException('current payload'));

            $run->refresh();
            $this->assertSame(BackupRun::STATUS_QUEUED, $run->status);
            $this->assertNull($run->dispatch_token);
            $this->assertNull($run->dispatch_attempted_at);
            $this->assertNull($run->dispatch_published_at);
        }
    }

    public function test_late_dispatch_completion_cannot_confirm_a_newer_generation(): void
    {
        $run = $this->backupRun();
        $this->mock(Dispatcher::class)
            ->shouldReceive('dispatch')
            ->once()
            ->andReturnUsing(function () use ($run): int {
                BackupRun::query()->whereKey($run->id)->update([
                    'dispatch_token' => 'newer-generation',
                    'dispatch_attempted_at' => now(),
                    'dispatch_published_at' => null,
                ]);

                return 1;
            });

        $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));

        $this->assertSame('newer-generation', $run->dispatch_token);
        $this->assertNull($run->dispatch_published_at);
        $this->assertSame('newer-generation', $run->fresh()->dispatch_token);
    }

    public function test_late_dispatch_completion_cannot_confirm_a_run_already_claimed_by_the_worker(): void
    {
        $run = $this->backupRun();
        $this->mock(Dispatcher::class)
            ->shouldReceive('dispatch')
            ->once()
            ->andReturnUsing(function () use ($run): int {
                BackupRun::query()->whereKey($run->id)->update([
                    'status' => BackupRun::STATUS_RUNNING,
                    'started_at' => now(),
                    'last_heartbeat_at' => now(),
                ]);

                return 1;
            });

        $this->assertTrue(app(DispatchQueuedRun::class)->handle($run));

        $run->refresh();
        $this->assertSame(BackupRun::STATUS_RUNNING, $run->status);
        $this->assertNull($run->dispatch_published_at);
    }

    public function test_sweep_excludes_inline_backup_runs(): void
    {
        Queue::fake();
        $groupRun = $this->groupRun();
        $groupMember = $this->backupRun([
            'backup_group_run_id' => $groupRun->id,
        ]);
        $preRestore = $this->backupRun([
            'trigger' => BackupRun::TRIGGER_PRE_RESTORE,
        ]);

        $this->artisan('volumevault:dispatch-queued-runs')->assertSuccessful();

        Queue::assertNotPushed(RunBackupJob::class, fn (RunBackupJob $job): bool => in_array($job->backupRunId, [$groupMember->id, $preRestore->id], true));
        $this->assertNull($groupMember->refresh()->dispatch_attempted_at);
        $this->assertNull($preRestore->refresh()->dispatch_attempted_at);
    }

    public function test_queued_candidate_claimed_before_mark_failed_is_not_failed(): void
    {
        $run = $this->backupRun();
        $cutoff = now()->subMinutes(15);
        $run->forceFill(['created_at' => now()->subHour()])->save();
        BackupRun::query()->whereKey($run->id)->update([
            'status' => BackupRun::STATUS_RUNNING,
            'started_at' => now(),
            'last_heartbeat_at' => now(),
        ]);

        $transitioned = app(RunBackup::class)->markFailed(
            $run,
            new RuntimeException('stale queued candidate'),
            BackupRun::STATUS_QUEUED,
            $cutoff,
        );

        $this->assertFalse($transitioned);
        $this->assertSame(BackupRun::STATUS_RUNNING, $run->refresh()->status);
    }

    public function test_group_heartbeat_renewed_after_selection_is_revalidated_under_locks(): void
    {
        $run = $this->groupRun([
            'status' => BackupGroupRun::STATUS_RUNNING,
            'started_at' => now()->subHour(),
            'last_heartbeat_at' => now()->subHour(),
        ]);
        $cutoff = now()->subMinutes(15);
        BackupGroupRun::query()->whereKey($run->id)->update(['last_heartbeat_at' => now()]);

        $transitioned = app(RunBackupGroup::class)->markFailed(
            $run,
            new RuntimeException('stale group candidate'),
            BackupGroupRun::STATUS_RUNNING,
            $cutoff,
        );

        $this->assertFalse($transitioned);
        $this->assertSame(BackupGroupRun::STATUS_RUNNING, $run->refresh()->status);
    }

    public function test_fresh_group_dispatch_attempt_is_revalidated_under_locks_before_stale_failure(): void
    {
        $run = $this->groupRun();
        $cutoff = now()->subMinutes(15);
        $run->forceFill(['created_at' => now()->subHour()])->save();
        BackupGroupRun::query()->whereKey($run->id)->update([
            'dispatch_token' => 'fresh-attempt',
            'dispatch_attempted_at' => now(),
        ]);

        $transitioned = app(RunBackupGroup::class)->markFailed(
            $run,
            new RuntimeException('stale group candidate'),
            BackupGroupRun::STATUS_QUEUED,
            $cutoff,
        );

        $this->assertFalse($transitioned);
        $this->assertSame(BackupGroupRun::STATUS_QUEUED, $run->refresh()->status);
    }

    /** @param array<string, mixed> $attributes */
    private function backupRun(array $attributes = []): BackupRun
    {
        return BackupRun::create([
            'backup_job_id' => $attributes['backup_job_id'] ?? $this->backupJob()->id,
            'status' => BackupRun::STATUS_QUEUED,
            'trigger' => BackupRun::TRIGGER_SCHEDULED,
            ...$attributes,
        ]);
    }

    private function restoreRun(): RestoreRun
    {
        $job = $this->backupJob();

        return RestoreRun::create([
            'backup_job_id' => $job->id,
            'backup_destination_id' => $job->backup_destination_id,
            'selected_backup_key' => 'backup.tar.gz',
            'source_volume_name' => 'app_data',
            'target_volume_name' => 'app_data_restored',
            'mode' => RestoreRun::MODE_NEW_VOLUME,
            'status' => RestoreRun::STATUS_QUEUED,
        ]);
    }

    /** @param array<string, mixed> $attributes */
    private function groupRun(array $attributes = []): BackupGroupRun
    {
        $group = BackupJobGroup::create([
            'name' => 'Nightly',
            'schedule_type' => BackupJobGroup::SCHEDULE_DAILY,
            'schedule_config' => ['time' => '02:00'],
            'cron_expression' => '0 2 * * *',
            'status' => BackupJobGroup::STATUS_ACTIVE,
        ]);

        return BackupGroupRun::create([
            'backup_job_group_id' => $group->id,
            'status' => BackupGroupRun::STATUS_QUEUED,
            'trigger' => BackupGroupRun::TRIGGER_SCHEDULED,
            ...$attributes,
        ]);
    }

    private function backupJob(): BackupJob
    {
        $destination = BackupDestination::create([
            'name' => 'Local',
            'provider' => BackupDestination::PROVIDER_LOCAL,
            'bucket' => 'local',
            'access_key_id' => '',
            'secret_access_key' => '',
            'settings' => ['archive_path' => '/tmp/vv', 'archive_mount_source' => '/tmp/vv'],
        ]);

        return BackupJob::create([
            'name' => 'Local app backup',
            'volume_name' => 'app_data',
            'backup_destination_id' => $destination->id,
            'schedule_type' => BackupJob::SCHEDULE_DAILY,
            'schedule_config' => ['time' => '02:00'],
            'cron_expression' => '0 2 * * *',
            'status' => BackupJob::STATUS_ACTIVE,
        ]);
    }

    private function queueJob(BackupRun|RestoreRun|BackupGroupRun $run, string $dispatchToken): RunBackupJob|RunRestoreJob|RunBackupGroupJob
    {
        return match (true) {
            $run instanceof BackupRun => new RunBackupJob($run->id, $dispatchToken),
            $run instanceof RestoreRun => new RunRestoreJob($run->id, $dispatchToken),
            $run instanceof BackupGroupRun => new RunBackupGroupJob($run->id, $dispatchToken),
        };
    }
}

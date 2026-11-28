<?php

namespace App\Jobs;

use Illuminate\Queue\DatabaseQueue;
use Illuminate\Queue\Jobs\DatabaseJob;
use Illuminate\Queue\Jobs\DatabaseJobRecord;

class RunDatabaseQueue extends DatabaseQueue
{
    private const RETRY_WINDOW_MARKER = 'volumeVaultRunRetryWindow';

    protected function marshalJob($queue, $job): DatabaseJob
    {
        return new DatabaseRunJob(
            $this->container,
            $this,
            $this->markJobAsReserved($job),
            $this->connectionName,
            $queue,
        );
    }

    public static function retryWindowExpired(mixed $job): bool
    {
        return $job instanceof DatabaseJob
            && ($job->payload()[self::RETRY_WINDOW_MARKER] ?? false) === true
            && $job->retryUntil() <= now()->timestamp;
    }

    protected function markJobAsReserved($job): DatabaseJobRecord
    {
        $payload = json_decode($job->payload, true);
        if (! in_array($payload['data']['commandName'] ?? null, [RunBackupJob::class, RunRestoreJob::class, RunBackupGroupJob::class], true)
            || ! isset($payload['retryUntil'])
            || ($payload[self::RETRY_WINDOW_MARKER] ?? false) === true) {
            return parent::markJobAsReserved($job);
        }

        // For a released legacy payload, the first reservation is unknown.
        // Adopt the last reservation (or release time) once as a fallback.
        $legacyProgressAt = (int) $job->attempts > 0 ? ($job->reserved_at ?? $job->created_at) : null;
        $reservedAt = $job->touch();
        $payload['retryUntil'] = min($reservedAt, (int) ($legacyProgressAt ?? $reservedAt)) + 86400;
        $payload[self::RETRY_WINDOW_MARKER] = true;
        $record = (object) [
            'id' => $job->id,
            'queue' => $job->queue,
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
            'attempts' => $job->increment(),
            'reserved_at' => $job->reserved_at,
            'available_at' => $job->available_at,
            'created_at' => $job->created_at,
        ];

        $this->database->table($this->table)->where('id', $job->id)->update([
            'payload' => $record->payload,
            'reserved_at' => $record->reserved_at,
            'attempts' => $record->attempts,
        ]);

        return new DatabaseJobRecord($record);
    }
}

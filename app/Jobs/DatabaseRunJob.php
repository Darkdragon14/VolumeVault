<?php

namespace App\Jobs;

use Illuminate\Queue\Jobs\DatabaseJob;
use Illuminate\Queue\MaxAttemptsExceededException;

class DatabaseRunJob extends DatabaseJob
{
    private bool $failureRecorded = false;

    public function fire(): void
    {
        if (RunDatabaseQueue::retryWindowExpired($this)) {
            throw MaxAttemptsExceededException::forJob($this);
        }

        parent::fire();
    }

    public function fail($e = null): void
    {
        // Keep the reserved payload visible to recovery until the failure
        // callback has made the run terminal.
        if (! $this->isDeleted() && RunDatabaseQueue::retryWindowExpired($this)) {
            $this->failed($e);
            $this->failureRecorded = true;
        }

        parent::fail($e);
    }

    protected function failed($e): void
    {
        if (! $this->failureRecorded) {
            parent::failed($e);
        }
    }
}

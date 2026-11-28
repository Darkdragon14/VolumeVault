<?php

namespace App\Jobs;

use Illuminate\Database\Connection;
use Illuminate\Queue\Connectors\DatabaseConnector;

class RunDatabaseQueueConnector extends DatabaseConnector
{
    public function connect(array $config): RunDatabaseQueue
    {
        $database = $this->connections->connection($config['connection'] ?? null);
        $default = $this->connections->connection();

        if ($database !== $default && $this->usesSameSqliteFile($database, $default)) {
            if ($database->getTablePrefix() !== $default->getTablePrefix()) {
                throw new \InvalidArgumentException('SQLite queue and application connections using the same file must use the same table prefix.');
            }

            $database = $default;
        }

        return new RunDatabaseQueue(
            $database,
            $config['table'],
            $config['queue'],
            $config['retry_after'] ?? 60,
            $config['after_commit'] ?? null,
        );
    }

    private function usesSameSqliteFile(Connection $database, Connection $default): bool
    {
        if ($database->getDriverName() !== 'sqlite' || $default->getDriverName() !== 'sqlite') {
            return false;
        }

        $file = $this->mainSqliteFile($database);

        return $file !== null && $file === $this->mainSqliteFile($default);
    }

    private function mainSqliteFile(Connection $database): ?string
    {
        foreach ($database->selectFromWriteConnection('PRAGMA database_list') as $entry) {
            if ($entry->name === 'main' && $entry->file !== '') {
                return realpath($entry->file) ?: $entry->file;
            }
        }

        return null;
    }
}

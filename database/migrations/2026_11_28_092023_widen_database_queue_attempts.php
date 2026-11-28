<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $this->widenMySqlAttempts(DB::connection()->getSchemaBuilder(), 'jobs');
        }

        // SQLite already uses INTEGER; PostgreSQL uses at least SMALLINT.
        $this->widenConfiguredQueue();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Older workers can read the wider column. Narrowing it could lose
        // the attempt count of jobs already in the queue.
    }

    private function widenConfiguredQueue(): void
    {
        $config = config('queue.connections.'.config('queue.default'));

        if (($config['driver'] ?? null) !== 'database') {
            return;
        }

        $connection = DB::connection($config['connection'] ?? null);
        if (! in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)
            || ($connection === DB::connection() && $config['table'] === 'jobs')) {
            return;
        }

        $this->widenMySqlAttempts($connection->getSchemaBuilder(), $config['table']);
    }

    private function widenMySqlAttempts(Builder $schema, string $tableName): void
    {
        $column = collect($schema->getColumns($tableName))->firstWhere('name', 'attempts');
        if ($column === null || ! in_array($column['type_name'], ['tinyint', 'smallint', 'mediumint'], true)) {
            return;
        }

        $schema->table($tableName, function (Blueprint $table) use ($column): void {
            $definition = $table->integer('attempts')
                ->unsigned(str_contains($column['type'], 'unsigned'))
                ->nullable($column['nullable'])
                ->change();

            if ($column['default'] !== null) {
                $default = trim((string) $column['default'], "'");
                $definition->default(is_numeric($default) ? (int) $default : DB::raw($column['default']));
            }

            if ($column['comment'] !== null) {
                $definition->comment($column['comment']);
            }
        });
    }
};

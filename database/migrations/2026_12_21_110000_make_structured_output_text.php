<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * structured_output was first created as json, but it holds an encrypted string (cast "encrypted:array"), which PostgreSQL
     * refuses in a json column (MySQL and SQLite never checked it). Installs that already ran the original migration get the
     * column turned into text here; fresh installs create it as text to begin with.
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        $type = collect(Schema::getColumns('ai_agent_suggestions'))->firstWhere('name', 'structured_output')['type_name'] ?? null;

        if ($type === null || ! in_array($type, ['json', 'jsonb'], true)) {
            return;
        }

        match ($driver) {
            'pgsql' => DB::statement('ALTER TABLE ai_agent_suggestions ALTER COLUMN structured_output TYPE text USING structured_output::text'),
            'mysql', 'mariadb' => DB::statement('ALTER TABLE ai_agent_suggestions MODIFY structured_output LONGTEXT NULL'),
            default => null,
        };
    }

    public function down(): void
    {
        // text holds everything json did; nothing to undo
    }
};

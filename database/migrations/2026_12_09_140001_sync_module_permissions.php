<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Existing installations never re-run the seeders, so permissions for modules
 * added later (here: notifications) would be missing. PermissionSeeder is
 * idempotent (findOrCreate), so running it from a migration is safe.
 */
return new class extends Migration
{
    public function up(): void
    {
        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
    }

    public function down(): void
    {
        //
    }
};

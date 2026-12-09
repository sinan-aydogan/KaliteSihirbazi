<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

/**
 * Adds the audit-trail permissions to existing installations. The quality
 * manager may read the system-wide trail; administrators hold every
 * permission anyway. Each record's own history stays readable by whoever
 * may view that record.
 */
return new class extends Migration
{
    public function up(): void
    {
        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();

        Role::findOrCreate('Kalite Yöneticisi')->givePermissionTo('audit-trail.view');

        app()['cache']->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        //
    }
};

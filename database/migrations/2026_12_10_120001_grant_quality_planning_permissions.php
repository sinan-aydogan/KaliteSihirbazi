<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

/**
 * Adds the quality objective and management review permissions and gives
 * them to the quality manager.
 */
return new class extends Migration
{
    public function up(): void
    {
        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();

        $permissions = [];
        foreach (['quality-objective', 'management-review'] as $module) {
            foreach (['view', 'create', 'update', 'delete'] as $action) {
                $permissions[] = "{$module}.{$action}";
            }
        }
        Role::findOrCreate('Kalite Yöneticisi')->givePermissionTo($permissions);

        app()['cache']->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        //
    }
};

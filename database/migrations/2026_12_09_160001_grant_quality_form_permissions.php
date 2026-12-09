<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

/**
 * Adds the quality form / quality point permissions to existing installations
 * and gives the production and quality managers sensible defaults (they design
 * and distribute the forms). Administrators can change these in the role screen.
 */
return new class extends Migration
{
    public function up(): void
    {
        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();

        $permissions = collect(['quality-form', 'quality-point', 'quality-measurement'])
            ->flatMap(fn ($module) => ["{$module}.view", "{$module}.create", "{$module}.update", "{$module}.delete"])
            ->all();

        foreach (['Kalite Yöneticisi', 'Üretim Müdürü'] as $roleName) {
            Role::findOrCreate($roleName)->givePermissionTo($permissions);
        }

        app()['cache']->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        //
    }
};

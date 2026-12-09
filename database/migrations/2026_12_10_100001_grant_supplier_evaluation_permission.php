<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

/**
 * Adds the supplier-evaluation permissions (evaluate, change approval status,
 * request SCARs, manage criteria) and gives them to the quality manager.
 */
return new class extends Migration
{
    public function up(): void
    {
        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();

        Role::findOrCreate('Kalite Yöneticisi')->givePermissionTo([
            'supplier-evaluation.view',
            'supplier-evaluation.create',
            'supplier-evaluation.update',
            'supplier-evaluation.delete',
        ]);

        app()['cache']->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        //
    }
};

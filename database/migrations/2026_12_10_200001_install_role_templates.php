<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Creates the ready-made roles (Çalışan, Birim Yöneticisi, İSG Uzmanı, ...)
 * on existing installations. Roles that already have permissions are kept.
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

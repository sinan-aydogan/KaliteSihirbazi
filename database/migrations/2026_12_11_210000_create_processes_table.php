<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Process cards and the process map (ISO 9001 4.4): inputs, outputs,
 * owner, resources, criteria, risks and interactions of each process.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('process_type', 20);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('purpose');
            $table->text('scope')->nullable();
            $table->text('inputs')->nullable();
            $table->text('activities')->nullable();
            $table->text('outputs')->nullable();
            $table->text('resources')->nullable();
            $table->text('criteria')->nullable();
            $table->json('document_ids')->nullable();
            $table->json('objective_ids')->nullable();
            $table->json('risk_ids')->nullable();
            $table->json('upstream_ids')->nullable();
            $table->json('downstream_ids')->nullable();
            $table->date('review_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['process']);
    }

    public function down(): void
    {
        Schema::dropIfExists('processes');
    }
};

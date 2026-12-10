<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Machine maintenance (ISO 9001 7.1.3, 7.1.4): preventive maintenance plans
 * and maintenance / breakdown records with downtime. Replaces the empty
 * machine_actions scaffold.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('machine_actions');

        Schema::create('maintenance_plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('machine_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('maintenance_type', 20);
            $table->unsignedSmallInteger('interval_value');
            $table->string('interval_unit', 10);
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('instructions')->nullable();
            $table->unsignedSmallInteger('estimated_minutes')->nullable();
            $table->date('last_done_at')->nullable();
            $table->date('next_due_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'next_due_at']);
        });

        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('machine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('maintenance_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('record_type', 20);
            $table->text('description');
            $table->foreignId('reported_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
            $table->unsignedInteger('downtime_minutes')->nullable();
            $table->foreignId('performed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('work_done')->nullable();
            $table->text('failure_cause')->nullable();
            $table->text('spare_parts')->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->string('status', 20)->default('open');
            $table->timestamps();
            $table->index(['machine_id', 'started_at']);
        });

        DB::table('capa_source_types')->updateOrInsert(['key' => 'maintenance'], ['name' => 'Makine Arızası', 'is_protected' => true, 'sort_order' => 26, 'created_at' => now(), 'updated_at' => now()]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['maintenance-plan', 'maintenance-record']);
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
        Schema::dropIfExists('maintenance_plans');
        Schema::create('machine_actions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};

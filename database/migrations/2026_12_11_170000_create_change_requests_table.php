<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Change management (ISO 9001 6.3, 8.5.6; ISO 45001 8.1.3; ISO 14001 8.1):
 * request, impact analysis, approval, implementation and verification.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('change_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('change_type', 30);
            $table->string('scope', 20)->default('quality');
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->text('reason');
            $table->text('description');
            $table->string('priority', 20)->default('normal');
            $table->foreignId('requested_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('impact_quality')->nullable();
            $table->text('impact_ohs')->nullable();
            $table->text('impact_environment')->nullable();
            $table->text('affected_documents')->nullable();
            $table->text('resources')->nullable();
            $table->text('risks')->nullable();
            $table->boolean('customer_approval_required')->default(false);
            $table->boolean('training_required')->default(false);
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('decision', 20)->default('pending');
            $table->text('decision_note')->nullable();
            $table->dateTime('decided_at')->nullable();
            $table->foreignId('implementer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('planned_date')->nullable();
            $table->date('implemented_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->date('verified_at')->nullable();
            $table->string('status', 30)->default('requested');
            $table->timestamps();
            $table->index('status');
        });

        DB::table('capa_source_types')->updateOrInsert(['key' => 'change_request'], ['name' => 'Değişiklik Talebi', 'is_protected' => true, 'sort_order' => 25, 'created_at' => now(), 'updated_at' => now()]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['change-request']);
    }

    public function down(): void
    {
        Schema::dropIfExists('change_requests');
    }
};

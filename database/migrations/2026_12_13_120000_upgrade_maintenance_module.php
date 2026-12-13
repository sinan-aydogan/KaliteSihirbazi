<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Professionalizes machine maintenance: a real spare-part master with stock,
 * plan checklist templates snapshotted onto each record, and a multi-person
 * technician assignment instead of a single "performed by" user.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('unit', 30);
            $table->decimal('stock_quantity', 12, 3)->default(0);
            $table->decimal('critical_stock_level', 12, 3)->nullable();
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('maintenance_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_plan_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('description');
            $table->string('result_type', 15)->default('ok_nok');
            $table->decimal('expected_min', 12, 3)->nullable();
            $table->decimal('expected_max', 12, 3)->nullable();
            $table->string('unit', 30)->nullable();
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });

        Schema::create('maintenance_record_checklist_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('maintenance_checklist_item_id')->nullable()->constrained('maintenance_checklist_items')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('description');
            $table->string('result_type', 15)->default('ok_nok');
            $table->decimal('expected_min', 12, 3)->nullable();
            $table->decimal('expected_max', 12, 3)->nullable();
            $table->string('unit', 30)->nullable();
            $table->string('result', 5)->nullable();
            $table->decimal('measurement_value', 12, 3)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_record_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spare_part_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_record_technicians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->restrictOnDelete();
            $table->string('role', 50)->nullable();
            $table->unsignedSmallInteger('spent_minutes')->nullable();
            $table->timestamps();
        });

        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('performed_by_id');
            $table->renameColumn('cost', 'labor_cost');
            $table->boolean('is_outsourced')->default(false)->after('failure_cause');
            $table->string('external_firm_name')->nullable()->after('is_outsourced');
            $table->timestamp('stock_deducted_at')->nullable()->after('status');
        });

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['spare-part']);
    }

    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropColumn(['is_outsourced', 'external_firm_name', 'stock_deducted_at']);
            $table->renameColumn('labor_cost', 'cost');
            $table->foreignId('performed_by_id')->nullable()->after('reported_by_id')->constrained('users')->nullOnDelete();
        });

        Schema::dropIfExists('maintenance_record_technicians');
        Schema::dropIfExists('maintenance_record_parts');
        Schema::dropIfExists('maintenance_record_checklist_results');
        Schema::dropIfExists('maintenance_checklist_items');
        Schema::dropIfExists('spare_parts');
    }
};

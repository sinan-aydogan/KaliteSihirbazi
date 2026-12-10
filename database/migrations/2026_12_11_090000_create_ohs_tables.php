<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Occupational health and safety (ISO 45001, 6331 sayılı Kanun): incidents
 * and near misses, Fine-Kinney risk assessment, PPE issue, health
 * examinations and emergency drills.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ohs_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type', 30);
            $table->string('title');
            $table->dateTime('occurred_at');
            $table->string('location')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reported_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('description');
            $table->text('immediate_action')->nullable();
            $table->string('severity', 20)->nullable();
            $table->string('body_part')->nullable();
            $table->unsignedInteger('lost_days')->nullable();
            $table->date('sgk_notified_at')->nullable();
            $table->foreignId('investigator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('investigation_due')->nullable();
            $table->text('root_cause')->nullable();
            $table->text('lessons_learned')->nullable();
            $table->string('status', 20)->default('reported');
            $table->date('closed_at')->nullable();
            $table->timestamps();
            $table->index(['type', 'status']);
        });

        Schema::create('ohs_risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('activity');
            $table->string('hazard');
            $table->text('risk');
            $table->string('affected')->nullable();
            $table->text('existing_controls')->nullable();
            $table->decimal('probability', 6, 2);
            $table->decimal('frequency', 6, 2);
            $table->decimal('severity', 6, 2);
            $table->decimal('score', 10, 2);
            $table->string('level', 20);
            $table->text('measures')->nullable();
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->decimal('residual_probability', 6, 2)->nullable();
            $table->decimal('residual_frequency', 6, 2)->nullable();
            $table->decimal('residual_severity', 6, 2)->nullable();
            $table->decimal('residual_score', 10, 2)->nullable();
            $table->string('residual_level', 20)->nullable();
            $table->string('status', 20)->default('open');
            $table->date('review_date')->nullable();
            $table->timestamps();
        });

        Schema::create('ppe_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('ppe_type', 40);
            $table->string('description')->nullable();
            $table->string('size', 20)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->date('issued_at');
            $table->foreignId('issued_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('replacement_months')->nullable();
            $table->date('next_replacement_date')->nullable();
            $table->boolean('acknowledged')->default(false);
            $table->date('returned_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('health_examinations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);
            $table->date('examined_at');
            $table->string('doctor')->nullable();
            $table->string('hazard_class', 20)->nullable();
            $table->string('result', 30);
            $table->text('restrictions')->nullable();
            $table->date('next_exam_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('emergency_drills', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('type', 30);
            $table->date('planned_date');
            $table->date('performed_at')->nullable();
            $table->string('location')->nullable();
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('scenario')->nullable();
            $table->unsignedInteger('participants')->nullable();
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->text('observations')->nullable();
            $table->string('result', 30)->nullable();
            $table->date('next_drill_date')->nullable();
            $table->string('status', 20)->default('planned');
            $table->timestamps();
        });

        foreach ([['ohs_incident', 'İSG Olayı (kaza / ramak kala)'], ['ohs_risk', 'İSG Risk Değerlendirmesi'], ['emergency_drill', 'Acil Durum Tatbikatı']] as $i => [$key, $name]) {
            DB::table('capa_source_types')->updateOrInsert(['key' => $key], ['name' => $name, 'is_protected' => true, 'sort_order' => 21 + $i, 'created_at' => now(), 'updated_at' => now()]);
        }

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['ohs-incident', 'ohs-risk-assessment', 'ppe', 'health-examination', 'emergency-drill']);
    }

    public function down(): void
    {
        foreach (['emergency_drills', 'health_examinations', 'ppe_assignments', 'ohs_risk_assessments', 'ohs_incidents'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

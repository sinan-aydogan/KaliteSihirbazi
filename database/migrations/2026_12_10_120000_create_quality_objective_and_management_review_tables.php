<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Quality objectives with periodic measurements (ISO 9001 6.2, 9.1.3) and
 * management reviews whose inputs are collected from the system (9.3).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_objectives', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            // "manual" or one of the indicators the system computes (see QualityIndicator)
            $table->string('indicator', 60)->default('manual');
            $table->string('unit', 30)->nullable();
            $table->string('direction', 10)->default('higher');
            $table->decimal('baseline', 14, 3)->nullable();
            $table->decimal('target', 14, 3);
            $table->string('frequency', 12)->default('monthly');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('plan')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['status', 'end_date']);
        });

        Schema::create('quality_objective_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_objective_id')->constrained()->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('value', 14, 3);
            $table->boolean('achieved');
            $table->string('source', 10)->default('manual');
            $table->text('note')->nullable();
            $table->foreignId('recorded_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('capa_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['quality_objective_id', 'period_start']);
        });

        Schema::create('management_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->date('review_date');
            $table->date('period_start');
            $table->date('period_end');
            $table->foreignId('chair_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('draft');
            // Snapshot of the 9.3.2 inputs the system collected, frozen when the review is completed
            $table->json('inputs')->nullable();
            $table->timestamp('inputs_collected_at')->nullable();
            // Comments per input section, and the inputs that cannot be computed (context changes, resources)
            $table->json('input_notes')->nullable();
            $table->text('conclusion')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('completed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('management_review_participants', function (Blueprint $table) {
            $table->foreignId('management_review_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['management_review_id', 'user_id']);
        });

        Schema::create('management_review_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('management_review_id')->constrained()->cascadeOnDelete();
            // 9.3.3: improvement opportunity, change to the QMS, resource need
            $table->string('category', 20);
            $table->text('description');
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('open');
            $table->text('result')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('capa_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('management_review_decisions');
        Schema::dropIfExists('management_review_participants');
        Schema::dropIfExists('management_reviews');
        Schema::dropIfExists('quality_objective_measurements');
        Schema::dropIfExists('quality_objectives');
    }
};

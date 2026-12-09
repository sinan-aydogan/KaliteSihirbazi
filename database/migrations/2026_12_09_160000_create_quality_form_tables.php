<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Production quality forms: designable check sheets that are tied to a DMS
 * document, versioned (each published version records the approved document
 * revision it was released under), distributed to quality points, and filled
 * in by operators on the quality point terminal.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_forms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('document_id')->constrained('documents')->restrictOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('current_version_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quality_form_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_form_id')->constrained('quality_forms')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->string('status')->default('draft');
            $table->json('fields');
            $table->json('rules');
            $table->text('change_note')->nullable();
            $table->foreignId('document_version_id')->nullable()->constrained('document_versions')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('retired_at')->nullable();
            $table->timestamps();

            $table->unique(['quality_form_id', 'version']);
        });

        Schema::create('quality_points', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quality_point_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_point_id')->constrained('quality_points')->cascadeOnDelete();
            $table->foreignId('quality_form_id')->constrained('quality_forms')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['quality_point_id', 'quality_form_id']);
        });

        Schema::create('quality_point_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_point_id')->constrained('quality_points')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('can_view_history')->default(false);
            $table->timestamps();

            $table->unique(['quality_point_id', 'user_id']);
        });

        Schema::create('quality_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_point_id')->constrained('quality_points')->restrictOnDelete();
            $table->foreignId('quality_form_id')->constrained('quality_forms')->restrictOnDelete();
            $table->foreignId('quality_form_version_id')->constrained('quality_form_versions')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('values');
            $table->json('evaluations')->nullable();
            $table->json('triggered_rules')->nullable();
            $table->string('status')->default('ok');
            $table->text('note')->nullable();
            $table->timestamp('measured_at');
            $table->timestamps();

            $table->index(['quality_form_id', 'measured_at']);
            $table->index(['quality_point_id', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_measurements');
        Schema::dropIfExists('quality_point_users');
        Schema::dropIfExists('quality_point_forms');
        Schema::dropIfExists('quality_points');
        Schema::dropIfExists('quality_form_versions');
        Schema::dropIfExists('quality_forms');
    }
};

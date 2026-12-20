<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Quality criteria sets: what a document of a type is judged on, and the pass mark
        Schema::create('document_criteria_sets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->foreignId('document_type_id')->nullable()->constrained('document_types')->nullOnDelete();
            $table->unsignedTinyInteger('pass_score')->default(80);
            // bumped whenever the criteria change, so a scorecard says which state it was scored against
            $table->unsignedInteger('version')->default(1);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('document_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_criteria_set_id')->constrained('document_criteria_sets')->cascadeOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('weight')->default(5);
            $table->boolean('is_mandatory')->default(false);
            $table->unsignedTinyInteger('min_score')->default(60);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // What the review agent made of one version (kept as a snapshot: later edits of the criteria do not rewrite history)
        Schema::create('document_scorecards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_version_id')->constrained('document_versions')->cascadeOnDelete();
            $table->foreignId('document_criteria_set_id')->nullable()->constrained('document_criteria_sets')->nullOnDelete();
            $table->unsignedInteger('set_version')->nullable();
            $table->unsignedTinyInteger('pass_score')->nullable();
            $table->json('criteria')->nullable();
            $table->json('scores')->nullable();
            $table->decimal('total_score', 5, 2)->nullable();
            $table->boolean('passed')->nullable();
            $table->json('failed_mandatory')->nullable();
            $table->json('critical_findings')->nullable();
            $table->text('summary')->nullable();
            $table->boolean('text_truncated')->default(false);
            // how much of the previous published text changed (paragraphs added, removed or reworded), null for a first version
            $table->unsignedSmallInteger('change_percent')->nullable();
            $table->json('similar_documents')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('error')->nullable();
            $table->foreignId('ai_agent_id')->nullable()->constrained('ai_agents')->nullOnDelete();
            $table->unsignedBigInteger('ai_agent_suggestion_id')->nullable();
            $table->string('provider', 150)->nullable();
            $table->string('model', 150)->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['document_version_id', 'status']);
        });

        // Rule sets that decide what happens to a version once it is scored
        Schema::create('document_approval_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->foreignId('document_type_id')->nullable()->constrained('document_types')->nullOnDelete();
            $table->foreignId('document_criteria_set_id')->constrained('document_criteria_sets')->cascadeOnDelete();
            // suggest = only show the score to the human reviewer; auto_approve = approve when every rule below holds
            $table->string('mode', 20)->default('suggest');
            $table->unsignedTinyInteger('min_score')->default(90);
            $table->unsignedTinyInteger('return_below')->nullable();
            $table->unsignedTinyInteger('max_critical_findings')->default(0);
            $table->boolean('require_mandatory')->default(true);
            $table->boolean('only_revisions')->default(true);
            $table->unsignedTinyInteger('max_change_percent')->nullable();
            $table->unsignedSmallInteger('min_human_approvals')->default(0);
            $table->unsignedSmallInteger('priority')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('document_versions', function (Blueprint $table) {
            // how an AI took part: ai_origin = who wrote it, ai_decision = what the review agent decided
            $table->string('ai_origin', 20)->nullable()->after('revision_detail');
            $table->string('ai_decision', 30)->nullable()->after('ai_origin');
            $table->json('ai_decision_meta')->nullable()->after('ai_decision');
            // "what changed" in plain words, for the people who have to read the new revision
            $table->text('ai_change_summary')->nullable()->after('ai_decision_meta');
        });
    }

    public function down(): void
    {
        Schema::table('document_versions', function (Blueprint $table) {
            $table->dropColumn(['ai_origin', 'ai_decision', 'ai_decision_meta', 'ai_change_summary']);
        });
        Schema::dropIfExists('document_approval_rules');
        Schema::dropIfExists('document_scorecards');
        Schema::dropIfExists('document_criteria');
        Schema::dropIfExists('document_criteria_sets');
    }
};

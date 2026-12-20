<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agent_eval_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->constrained('ai_agents')->cascadeOnDelete();
            $table->string('title');
            // the input: a sample record of the agent's module, or pasted text
            $table->unsignedBigInteger('record_id')->nullable();
            $table->text('context_text')->nullable();
            $table->text('instruction_note')->nullable();
            // what the answer must / must not contain (lists of phrases), and its longest length
            $table->json('must_include')->nullable();
            $table->json('must_not_include')->nullable();
            $table->unsignedInteger('max_chars')->nullable();
            // what a model judge is asked to look for, when judging is switched on for a run
            $table->text('judge_criteria')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ai_agent_eval_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->constrained('ai_agents')->cascadeOnDelete();
            $table->foreignId('ai_agent_version_id')->nullable()->constrained('ai_agent_versions')->nullOnDelete();
            $table->string('target', 10)->default('live'); // live, draft
            $table->string('draft_hash', 40)->nullable();
            $table->boolean('use_judge')->default(false);
            $table->string('status', 20)->default('queued'); // queued, running, completed, failed
            $table->unsignedInteger('total')->default(0);
            $table->unsignedInteger('passed')->default(0);
            $table->decimal('score', 5, 1)->nullable();
            $table->text('error')->nullable();
            $table->foreignId('started_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_agent_eval_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_eval_run_id')->constrained('ai_agent_eval_runs')->cascadeOnDelete();
            $table->foreignId('ai_agent_eval_case_id')->nullable()->constrained('ai_agent_eval_cases')->nullOnDelete();
            $table->string('case_title');
            $table->boolean('passed')->default(false);
            $table->unsignedSmallInteger('score')->default(0);
            $table->text('response_text')->nullable();
            $table->json('checks')->nullable();
            $table->json('judge')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->unsignedInteger('prompt_tokens')->nullable();
            $table->unsignedInteger('completion_tokens')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_agent_eval_results');
        Schema::dropIfExists('ai_agent_eval_runs');
        Schema::dropIfExists('ai_agent_eval_cases');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agent_suggestions', function (Blueprint $table) {
            $table->id();
            // Kept even if the agent is later deleted: this is an audit record of what was suggested.
            $table->foreignId('ai_agent_id')->nullable()->constrained('ai_agents')->nullOnDelete();
            $table->morphs('suggestable');
            $table->foreignId('requested_by_id')->constrained('users')->cascadeOnDelete();
            // Free-text instruction the user typed in the suggestion modal
            $table->text('instruction_note')->nullable();
            // Form field keys the user asked the suggestion to target, and the ones actually applied
            $table->json('target_fields')->nullable();
            $table->json('applied_fields')->nullable();
            $table->longText('response_text')->nullable();
            // laravel/ai's own agent_conversations.id (string uuid), not a hard FK across packages
            $table->string('conversation_id', 36)->nullable();
            $table->unsignedInteger('prompt_tokens')->nullable();
            $table->unsignedInteger('completion_tokens')->nullable();
            $table->decimal('estimated_cost', 10, 4)->nullable();
            $table->string('feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_agent_suggestions');
    }
};

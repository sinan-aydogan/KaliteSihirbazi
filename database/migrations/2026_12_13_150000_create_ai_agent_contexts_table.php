<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agent_contexts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->constrained('ai_agents')->cascadeOnDelete();
            // memory = learned example / successful suggestion kept for future prompts
            // knowledge = reference material the agent should consult
            $table->string('type');
            $table->string('title');
            $table->longText('content');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['ai_agent_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_agent_contexts');
    }
};

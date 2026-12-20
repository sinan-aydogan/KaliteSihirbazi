<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agent_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->constrained('ai_agents')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            // the sample record used, when one was (pasted text is not kept)
            $table->unsignedBigInteger('record_id')->nullable();
            // what each side was: {key, label, version, model, provider, prompt_tokens, completion_tokens, duration_ms, cost}
            $table->json('side_a');
            $table->json('side_b');
            $table->string('winner', 4); // a, b, tie
            $table->string('reason', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_agent_comparisons');
    }
};

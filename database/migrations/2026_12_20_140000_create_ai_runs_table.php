<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // An AI request that runs in the background (queued, running, finished ...), so a long
        // analysis does not hold the page or a web worker, and the person can follow or cancel it.
        Schema::create('ai_runs', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 40);
            $table->foreignId('ai_agent_id')->nullable()->constrained('ai_agents')->nullOnDelete();
            $table->morphs('subject');
            $table->foreignId('requested_by_id')->constrained('users')->cascadeOnDelete();
            // what the person asked for (instruction note, chosen posting ...): encrypted, may mention people
            $table->text('params')->nullable();
            $table->string('status', 20)->default('queued')->index();
            // the stored answer once finished
            $table->foreignId('ai_agent_suggestion_id')->nullable()->constrained('ai_agent_suggestions')->nullOnDelete();
            // what the person is told when it failed, and the service's own words (system administrators only)
            $table->string('error')->nullable();
            $table->text('error_detail')->nullable();
            $table->timestamp('cancel_requested_at')->nullable();
            $table->timestamp('started_at')->nullable();
            // last sign of life of a running job: a run that stops beating was lost (server restart, crash)
            $table->timestamp('heartbeat_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_runs');
    }
};

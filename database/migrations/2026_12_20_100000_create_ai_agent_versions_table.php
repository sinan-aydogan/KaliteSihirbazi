<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Every state of an agent's behaviour (instructions, model, sampling settings, memory and
        // knowledge entries) is kept, so an output can be traced to the exact agent that wrote it.
        Schema::create('ai_agent_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->constrained('ai_agents')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->longText('system_instructions');
            $table->foreignId('ai_provider_id')->nullable()->constrained('ai_providers')->nullOnDelete();
            $table->string('model')->nullable();
            $table->float('temperature')->nullable();
            $table->float('top_p')->nullable();
            $table->unsignedInteger('max_tokens')->nullable();
            // memory and knowledge-base entries as they were: [{type, title, content, sort_order, is_active}]
            $table->json('contexts')->nullable();
            $table->string('change_note')->nullable();
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->unique(['ai_agent_id', 'version']);
        });

        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->foreignId('ai_agent_version_id')->nullable()->after('ai_agent_id')->constrained('ai_agent_versions')->nullOnDelete();
        });

        // agents that already exist start their history from what they are now
        foreach (DB::table('ai_agents')->get() as $agent) {
            $contexts = DB::table('ai_agent_contexts')->where('ai_agent_id', $agent->id)
                ->orderBy('type')->orderBy('sort_order')->orderBy('id')
                ->get(['type', 'title', 'content', 'sort_order', 'is_active'])
                ->map(fn ($c) => ['type' => $c->type, 'title' => $c->title, 'content' => $c->content, 'sort_order' => (int) $c->sort_order, 'is_active' => (bool) $c->is_active])
                ->all();

            DB::table('ai_agent_versions')->insert([
                'ai_agent_id' => $agent->id, 'version' => 1,
                'system_instructions' => $agent->system_instructions, 'ai_provider_id' => $agent->ai_provider_id,
                'model' => $agent->model, 'temperature' => $agent->temperature, 'top_p' => $agent->top_p ?? null, 'max_tokens' => $agent->max_tokens,
                'contexts' => json_encode($contexts, JSON_UNESCAPED_UNICODE), 'change_note' => 'İlk sürüm', 'created_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ai_agent_version_id');
        });
        Schema::dropIfExists('ai_agent_versions');
    }
};

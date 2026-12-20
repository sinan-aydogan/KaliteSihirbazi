<?php

use App\Services\Ai\DefaultAgentCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            // the fields the agent answers with (see App\Services\Ai\OutputSchema); null = free text as before
            $table->json('output_schema')->nullable();
        });

        Schema::table('ai_agent_versions', function (Blueprint $table) {
            $table->json('output_schema')->nullable();
        });

        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            // the answer as label/type/value entries, kept as it was read (response_text holds the same as readable text).
            // Text, not json: the model casts it "encrypted:array", and PostgreSQL refuses the encrypted string in a json column.
            $table->longText('structured_output')->nullable();
        });

        // a fresh install got the built-in analysis agent with the catalog's instructions, which are written for fields:
        // give it its schema (an install whose agent was edited or already has another schema is left alone; its owner can restore the default)
        $catalog = collect(DefaultAgentCatalog::DEFINITIONS)->firstWhere('code', 'job-application-analysis-assistant');
        $agent = $catalog ? DB::table('ai_agents')->where('code', $catalog['code'])->first() : null;

        if ($agent && $agent->output_schema === null && $agent->system_instructions === $catalog['system_instructions']) {
            DB::table('ai_agents')->where('id', $agent->id)->update(['output_schema' => json_encode($catalog['output_schema'], JSON_UNESCAPED_UNICODE)]);
        }
    }

    public function down(): void
    {
        Schema::table('ai_agent_suggestions', fn (Blueprint $table) => $table->dropColumn('structured_output'));
        Schema::table('ai_agent_versions', fn (Blueprint $table) => $table->dropColumn('output_schema'));
        Schema::table('ai_agents', fn (Blueprint $table) => $table->dropColumn('output_schema'));
    }
};

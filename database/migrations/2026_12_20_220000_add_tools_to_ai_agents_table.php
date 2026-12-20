<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            // keys of the read-only tools the agent may call (App\Services\Ai\Tools\ToolRegistry); null/empty = none
            $table->json('tools')->nullable();
        });

        Schema::table('ai_agent_versions', function (Blueprint $table) {
            $table->json('tools')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ai_agent_versions', fn (Blueprint $table) => $table->dropColumn('tools'));
        Schema::table('ai_agents', fn (Blueprint $table) => $table->dropColumn('tools'));
    }
};

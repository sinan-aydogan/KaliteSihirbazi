<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ordered backup services tried when the agent's own service is unavailable: [{ai_provider_id, model}]
        Schema::table('ai_agents', function (Blueprint $table) {
            $table->json('fallbacks')->nullable()->after('draft');
        });
    }

    public function down(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            $table->dropColumn('fallbacks');
        });
    }
};

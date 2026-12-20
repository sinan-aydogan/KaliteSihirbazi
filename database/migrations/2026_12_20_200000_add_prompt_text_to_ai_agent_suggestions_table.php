<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            // the exact text sent to the model (encrypted); only kept when config('ai.audit.store_prompts') is on, and purged after the retention period
            $table->longText('prompt_text')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->dropColumn('prompt_text');
        });
    }
};

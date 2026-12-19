<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Deleting an AI suggestion/analysis only archives it; erasing it for good is for the system administrator. */
    public function up(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};

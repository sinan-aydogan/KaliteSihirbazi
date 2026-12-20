<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // why an answer was not useful (wrong / incomplete / irrelevant / tone / other): optional
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->string('feedback_reason', 30)->nullable()->after('feedback');
        });
    }

    public function down(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->dropColumn('feedback_reason');
        });
    }
};

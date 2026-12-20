<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The agent's own columns are what runs ("published"). A draft is a proposed new set of
        // instructions and settings that only the test area can run, until someone publishes it.
        Schema::table('ai_agents', function (Blueprint $table) {
            $table->json('draft')->nullable()->after('max_tokens');
        });
    }

    public function down(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            $table->dropColumn('draft');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ai_providers', function (Blueprint $table) {
            // null = auto-detect the shape (existing behavior); set to override it when
            // the real server's API doesn't match what the driver would normally assume
            // (e.g. an "ollama" driver pointed at an LM-Studio-style OpenAI-compatible address).
            $table->string('api_schema')->nullable()->after('driver');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_providers', function (Blueprint $table) {
            $table->dropColumn('api_schema');
        });
    }
};

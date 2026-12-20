<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_providers', function (Blueprint $table) {
            // requests per minute this service takes (null = the default from config/ai.php)
            $table->unsignedInteger('rate_limit_per_minute')->nullable()->after('default_model');
        });
    }

    public function down(): void
    {
        Schema::table('ai_providers', function (Blueprint $table) {
            $table->dropColumn('rate_limit_per_minute');
        });
    }
};

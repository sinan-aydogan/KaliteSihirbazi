<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            // Nucleus sampling: laravel/ai maps this to every gateway's native top_p
            // param (unlike frequency/presence penalty, which only some providers support).
            $table->float('top_p')->nullable()->after('temperature');
        });
    }

    public function down(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            $table->dropColumn('top_p');
        });
    }
};

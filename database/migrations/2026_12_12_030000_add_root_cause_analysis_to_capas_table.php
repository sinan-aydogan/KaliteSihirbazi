<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Structured root cause analysis on a CAPA: 5 Whys and the fishbone (6M) diagram. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('capas', function (Blueprint $table) {
            $table->json('root_cause_analysis')->nullable()->after('root_cause');
        });
    }

    public function down(): void
    {
        Schema::table('capas', function (Blueprint $table) {
            $table->dropColumn('root_cause_analysis');
        });
    }
};

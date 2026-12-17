<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            // The position is picked from the job descriptions; position_applied keeps its name (or the free text for "Diğer")
            $table->foreignId('job_description_id')->nullable()->after('position_applied')
                ->constrained('job_descriptions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('job_description_id');
        });
    }
};

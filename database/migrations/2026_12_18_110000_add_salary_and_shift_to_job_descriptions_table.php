<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_descriptions', function (Blueprint $table) {
            // What the position pays and how it is worked: job postings inherit these and the
            // AI application analysis checks the candidate's notes (e.g. "vardiyalı çalışamam") against them.
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->boolean('is_shift_work')->default(false);
            $table->text('shift_details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('job_descriptions', function (Blueprint $table) {
            $table->dropColumn(['salary_min', 'salary_max', 'is_shift_work', 'shift_details']);
        });
    }
};

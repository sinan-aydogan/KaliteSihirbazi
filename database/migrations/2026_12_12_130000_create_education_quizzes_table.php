<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Multiple-choice exam of a training (ISO 9001 7.2: evidence of competence) and the attempts of its participants. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('education_id')->unique()->constrained('education')->cascadeOnDelete();
            $table->unsignedTinyInteger('pass_score')->default(70);
            $table->unsignedTinyInteger('max_attempts')->nullable();
            $table->boolean('is_open')->default(false);
            $table->json('questions');
            $table->timestamps();
        });

        Schema::create('education_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('education_quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // The questions as they were asked, so later edits do not change the evidence
            $table->json('questions');
            $table->json('answers');
            $table->unsignedTinyInteger('score');
            $table->unsignedTinyInteger('pass_score');
            $table->boolean('passed');
            $table->timestamps();
            $table->index(['education_quiz_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_quiz_attempts');
        Schema::dropIfExists('education_quizzes');
    }
};

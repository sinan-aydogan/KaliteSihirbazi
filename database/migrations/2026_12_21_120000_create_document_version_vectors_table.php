<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Passage embeddings of approved document versions: what the review agent compares a new revision against by meaning. */
    public function up(): void
    {
        Schema::create('document_version_vectors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_version_id')->constrained('document_versions')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->text('content');
            $table->json('embedding');
            // service and model that made the vector: vectors of different models are not comparable
            $table->string('embedding_key', 120);
            $table->timestamps();

            $table->index(['document_version_id', 'embedding_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_version_vectors');
    }
};

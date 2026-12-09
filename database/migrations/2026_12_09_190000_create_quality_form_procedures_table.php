<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Procedures and work instructions (test, sampling, etc.) from document
 * management shown to operators next to a quality form.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_form_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_form_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['quality_form_id', 'document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_form_procedures');
    }
};

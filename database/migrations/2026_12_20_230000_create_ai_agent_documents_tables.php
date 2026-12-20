<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agent_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->constrained('ai_agents')->cascadeOnDelete();
            $table->string('title');
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            // the text read from the file; the file itself is not kept (re-indexing starts from this)
            $table->longText('content')->nullable();
            $table->string('status', 20)->default('pending'); // pending, indexing, ready, failed
            $table->text('error')->nullable();
            $table->unsignedInteger('chunk_count')->default(0);
            // ids of the roles whose members may have this document's passages used for them; null/empty = everyone who may run the agent
            $table->json('allowed_roles')->nullable();
            $table->timestamp('indexed_at')->nullable();
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('ai_agent_document_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_document_id')->constrained('ai_agent_documents')->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->string('heading')->nullable();
            $table->text('content');
            // the vector, when an embedding service was set; embedding_key says which service/model made it
            $table->json('embedding')->nullable();
            $table->string('embedding_key')->nullable();
            $table->timestamps();
        });

        Schema::table('ai_agents', function (Blueprint $table) {
            // how document passages are found: {provider_id, model, top_k}; null = keyword search, 4 passages
            $table->json('rag')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ai_agents', fn (Blueprint $table) => $table->dropColumn('rag'));
        Schema::dropIfExists('ai_agent_document_chunks');
        Schema::dropIfExists('ai_agent_documents');
    }
};

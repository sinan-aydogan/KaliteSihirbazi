<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_providers', function (Blueprint $table) {
            // price per million tokens (in the currency of config('ai.pricing.currency')); null = not priced
            $table->decimal('price_input_per_million', 12, 4)->nullable();
            $table->decimal('price_output_per_million', 12, 4)->nullable();
            // prices of single models that differ from the service's own: [{model, input, output}]
            $table->json('model_prices')->nullable();
        });

        // One row for every request an agent made, answered or not: what the usage dashboard and the quotas count.
        Schema::create('ai_usage_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_agent_id')->nullable()->constrained('ai_agents')->nullOnDelete();
            $table->string('agent_name')->nullable();
            $table->foreignId('ai_provider_id')->nullable()->constrained('ai_providers')->nullOnDelete();
            $table->string('provider_name')->nullable();
            $table->string('model')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('module_key', 60)->nullable();
            $table->string('kind', 20)->default('suggestion');
            $table->string('status', 10)->default('success');
            $table->string('error_reason', 30)->nullable();
            $table->unsignedInteger('prompt_tokens')->nullable();
            $table->unsignedInteger('completion_tokens')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->unsignedSmallInteger('retries')->default(0);
            // computed when the request was made, so a later price change does not rewrite history; null = no price known
            $table->decimal('estimated_cost', 14, 6)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_usage_events');

        Schema::table('ai_providers', function (Blueprint $table) {
            $table->dropColumn(['price_input_per_million', 'price_output_per_million', 'model_prices']);
        });
    }
};

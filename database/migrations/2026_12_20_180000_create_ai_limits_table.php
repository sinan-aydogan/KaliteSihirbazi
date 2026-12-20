<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A monthly ceiling on AI use for the whole system, one service, one agent or one user.
        Schema::create('ai_limits', function (Blueprint $table) {
            $table->id();
            $table->string('scope', 12); // global | provider | agent | user
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->unsignedInteger('max_requests')->nullable();
            $table->unsignedBigInteger('max_tokens')->nullable();
            $table->decimal('max_cost', 14, 4)->nullable();
            $table->unsignedTinyInteger('warn_percent')->default(80);
            // false = only warn at the limit, true = refuse further requests until the month ends
            $table->boolean('block_at_limit')->default(true);
            // a temporary raise by a system administrator: limits count as (100 + boost_percent)% until boost_until
            $table->unsignedSmallInteger('boost_percent')->nullable();
            $table->timestamp('boost_until')->nullable();
            $table->string('note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['scope', 'scope_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_limits');
    }
};

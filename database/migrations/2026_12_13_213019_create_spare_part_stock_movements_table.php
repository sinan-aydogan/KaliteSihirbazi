<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stock movement ledger for spare parts: every quantity change (purchase
 * receipt, maintenance usage) becomes a row instead of only mutating the
 * final stock_quantity number, and "in" movements carry the price paid at
 * that time so the part's cost basis can track real purchases.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->boolean('track_cost')->default(true)->after('unit_cost');
        });

        Schema::create('spare_part_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_part_id')->constrained()->cascadeOnDelete();
            $table->string('type', 15);
            $table->decimal('quantity', 12, 3);
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->decimal('total_cost', 12, 2)->nullable();
            $table->decimal('balance_after', 12, 3);
            $table->foreignId('maintenance_record_part_id')->nullable()->constrained()->nullOnDelete();
            $table->string('note', 500)->nullable();
            $table->foreignId('moved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('moved_at');
            $table->timestamps();
            $table->index(['spare_part_id', 'moved_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_part_stock_movements');
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropColumn('track_cost');
        });
    }
};

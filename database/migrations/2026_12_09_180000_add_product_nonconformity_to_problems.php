<?php

use App\Models\ProblemSourceType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Product nonconformity (ISO 9001 8.7) on top of problems: what was affected
 * (product, lot, quantity), the measurement that revealed it, and the
 * disposition decision (scrap, rework, concession ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('problems', function (Blueprint $table) {
            $table->foreignId('quality_measurement_id')->nullable()->after('customer_complaint_id')
                ->constrained('quality_measurements')->nullOnDelete();
            $table->string('product_name')->nullable()->after('department_id');
            $table->string('lot_number', 100)->nullable()->after('product_name');
            $table->decimal('quantity', 14, 3)->nullable()->after('lot_number');
            $table->string('unit', 20)->nullable()->after('quantity');
            $table->string('disposition')->nullable()->after('unit');
            $table->text('disposition_note')->nullable()->after('disposition');
            $table->foreignId('disposition_by_id')->nullable()->after('disposition_note')->constrained('users')->nullOnDelete();
            $table->timestamp('disposition_at')->nullable()->after('disposition_by_id');
        });

        ProblemSourceType::updateOrCreate(
            ['key' => 'production_control'],
            ['name' => 'Üretim Kontrolü', 'sort_order' => 7, 'is_protected' => true],
        );
    }

    public function down(): void
    {
        Schema::table('problems', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quality_measurement_id');
            $table->dropConstrainedForeignId('disposition_by_id');
            $table->dropColumn(['product_name', 'lot_number', 'quantity', 'unit', 'disposition', 'disposition_note', 'disposition_at']);
        });

        ProblemSourceType::where('key', 'production_control')->delete();
    }
};

<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Lot traceability (ISO 9001 8.5.2): lots, the lots they were made from, and where they were shipped. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_lots', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('lot_number', 100)->unique();
            $table->string('title');
            $table->string('lot_type', 20);
            $table->string('status', 20)->default('quarantine');
            $table->decimal('quantity', 14, 3)->nullable();
            $table->string('unit', 20)->nullable();
            $table->date('lot_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('supplier_lot', 100)->nullable();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('production_lot_inputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_lot_id')->constrained('production_lots')->cascadeOnDelete();
            $table->foreignId('input_lot_id')->constrained('production_lots')->restrictOnDelete();
            $table->decimal('quantity', 14, 3)->nullable();
            $table->timestamps();
            $table->unique(['production_lot_id', 'input_lot_id']);
        });

        Schema::create('production_lot_shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_lot_id')->constrained('production_lots')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->decimal('quantity', 14, 3)->nullable();
            $table->date('shipped_at');
            $table->string('reference', 100)->nullable();
            $table->timestamps();
        });

        Schema::table('quality_measurements', function (Blueprint $table) {
            $table->string('lot_number', 100)->nullable()->index();
        });

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['production-lot']);
    }

    public function down(): void
    {
        Schema::table('quality_measurements', function (Blueprint $table) {
            $table->dropIndex(['lot_number']);
            $table->dropColumn('lot_number');
        });
        Schema::dropIfExists('production_lot_shipments');
        Schema::dropIfExists('production_lot_inputs');
        Schema::dropIfExists('production_lots');
    }
};

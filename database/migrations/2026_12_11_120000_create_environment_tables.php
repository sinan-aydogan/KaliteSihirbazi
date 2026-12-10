<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Environment (ISO 14001): environmental aspects and impacts, waste
 * records and resource consumption.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('environmental_aspects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('activity');
            $table->string('aspect');
            $table->text('impact');
            $table->string('condition', 20)->default('normal');
            $table->foreignId('legal_requirement_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('severity');
            $table->unsignedTinyInteger('probability');
            $table->unsignedTinyInteger('frequency');
            $table->unsignedSmallInteger('score');
            $table->boolean('significant')->default(false);
            $table->text('controls')->nullable();
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('open');
            $table->date('review_date')->nullable();
            $table->timestamps();
        });

        Schema::create('waste_records', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('waste_code', 12);
            $table->string('waste_name');
            $table->string('category', 20);
            $table->boolean('hazardous')->default(false);
            $table->decimal('quantity', 12, 3);
            $table->string('unit', 10);
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->date('stored_at');
            $table->date('disposed_at')->nullable();
            $table->string('disposal_method', 20)->nullable();
            $table->string('contractor')->nullable();
            $table->string('manifest_no')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['hazardous', 'disposed_at']);
        });

        Schema::create('resource_consumptions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->date('period');
            $table->string('resource', 20);
            $table->decimal('quantity', 14, 3);
            $table->string('unit', 10);
            $table->decimal('cost', 14, 2)->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['resource', 'period']);
        });

        DB::table('capa_source_types')->updateOrInsert(['key' => 'environmental_aspect'], ['name' => 'Çevre Boyutu', 'is_protected' => true, 'sort_order' => 24, 'created_at' => now(), 'updated_at' => now()]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['environmental-aspect', 'waste', 'consumption']);
    }

    public function down(): void
    {
        foreach (['resource_consumptions', 'waste_records', 'environmental_aspects'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

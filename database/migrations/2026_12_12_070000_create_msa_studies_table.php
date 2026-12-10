<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Measurement system analysis: gauge repeatability and reproducibility studies. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('msa_studies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->foreignId('measurement_device_id')->nullable()->constrained('measurement_devices')->nullOnDelete();
            $table->string('characteristic')->nullable();
            $table->decimal('tolerance', 14, 6)->nullable();
            $table->unsignedTinyInteger('operator_count')->default(3);
            $table->unsignedTinyInteger('part_count')->default(10);
            $table->unsignedTinyInteger('trial_count')->default(3);
            $table->string('operator_names')->nullable();
            $table->json('measurements')->nullable();
            $table->json('results')->nullable();
            $table->decimal('grr_percent', 7, 2)->nullable();
            $table->string('decision', 20)->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('study_date')->nullable();
            $table->date('next_study_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        DB::table('capa_source_types')->updateOrInsert(['key' => 'msa'], ['name' => 'Ölçüm Sistemi Analizi (MSA)', 'is_protected' => true, 'sort_order' => 29, 'created_at' => now(), 'updated_at' => now()]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['msa-study']);
    }

    public function down(): void
    {
        Schema::dropIfExists('msa_studies');
    }
};

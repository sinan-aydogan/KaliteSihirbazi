<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Legal and other requirements register shared by quality, OHS and
 * environment (ISO 9001 4.2, ISO 45001 6.1.3, ISO 14001 6.1.3): laws,
 * regulations, permits and customer requirements, with their periodic
 * compliance evaluation (ISO 45001 / 14001 9.1.2).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('scope', 20);
            $table->string('type', 20);
            $table->string('reference')->nullable();
            $table->string('issuer')->nullable();
            $table->date('publication_date')->nullable();
            $table->string('url', 500)->nullable();
            $table->text('requirement')->nullable();
            $table->text('applicability')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('valid_until')->nullable();
            $table->string('compliance_status', 20)->default('not_evaluated');
            $table->date('last_evaluated_at')->nullable();
            $table->unsignedSmallInteger('evaluation_interval_months')->default(12);
            $table->date('next_evaluation_date')->nullable();
            $table->text('evaluation_note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['scope', 'compliance_status']);
        });

        DB::table('capa_source_types')->updateOrInsert(
            ['key' => 'legal_requirement'],
            ['name' => 'Yasal Şart Uygunsuzluğu', 'is_protected' => true, 'sort_order' => 20, 'created_at' => now(), 'updated_at' => now()]
        );

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['legal-requirement']);
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_requirements');
    }
};

<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Context of the organization (ISO 9001 / 14001 / 45001 4.1–4.2): internal
 * and external issues (SWOT, PESTLE) and interested parties.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('context_issues', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('origin', 10);
            $table->string('swot', 15);
            $table->string('pestle', 15)->nullable();
            $table->string('scope', 20)->default('integrated');
            $table->text('description')->nullable();
            $table->string('impact', 10)->default('medium');
            $table->text('response')->nullable();
            $table->foreignId('risk_id')->nullable()->constrained('risks')->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('review_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('interested_parties', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('category', 20);
            $table->string('origin', 10);
            $table->string('scope', 20)->default('integrated');
            $table->text('needs');
            $table->boolean('compliance_obligation')->default(false);
            $table->foreignId('legal_requirement_id')->nullable()->constrained()->nullOnDelete();
            $table->string('influence', 10)->default('medium');
            $table->string('interest', 10)->default('medium');
            $table->string('strategy', 20);
            $table->text('monitoring')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('review_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['context-issue', 'interested-party']);
    }

    public function down(): void
    {
        Schema::dropIfExists('interested_parties');
        Schema::dropIfExists('context_issues');
    }
};

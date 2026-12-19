<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title', 150);
            // The position: requirements, working hours/conditions, travel and pay come from its job description
            $table->foreignId('job_description_id')->constrained('job_descriptions');
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedSmallInteger('headcount')->default(1);
            $table->date('opens_at')->nullable();
            $table->date('closes_at')->nullable();
            $table->string('work_location', 150)->nullable();
            $table->text('description')->nullable();
            // Requirements only this posting asks for, on top of the job description's own
            $table->json('extra_requirements')->nullable();
            // Optional pay range for this posting; empty = the job description's range applies
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('job_applications', function (Blueprint $table) {
            // null = applied to the talent pool, not to a particular posting
            $table->foreignId('job_posting_id')->nullable()->after('job_description_id')
                ->constrained('job_postings')->nullOnDelete();
        });

        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            // Non-sensitive context of the run (e.g. which job posting an application was assessed against)
            $table->json('meta')->nullable();
        });

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['job-posting']);
    }

    public function down(): void
    {
        Schema::table('ai_agent_suggestions', function (Blueprint $table) {
            $table->dropColumn('meta');
        });
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('job_posting_id');
        });
        Schema::dropIfExists('job_postings');
    }
};

<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Organizational knowledge (ISO 9001 7.1.6): lessons learned, know-how and
 * good practices, open to every employee.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_articles', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('category', 30);
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('process')->nullable();
            $table->string('source_type', 30)->nullable();
            $table->string('source_ref')->nullable();
            $table->text('summary');
            $table->text('details')->nullable();
            $table->text('recommendation')->nullable();
            $table->string('keywords')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('draft');
            $table->date('published_at')->nullable();
            $table->date('review_date')->nullable();
            $table->timestamps();
            $table->index(['status', 'category']);
        });

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['knowledge']);
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_articles');
    }
};

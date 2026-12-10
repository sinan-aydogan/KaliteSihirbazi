<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** FMEA studies (process / design) and their failure mode rows. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fmeas', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('fmea_type', 10)->default('process');
            $table->foreignId('process_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('team')->nullable();
            $table->string('revision', 20)->nullable();
            $table->date('started_at')->nullable();
            $table->date('review_date')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamps();
        });

        Schema::create('fmea_items', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('fmea_id')->constrained()->cascadeOnDelete();
            $table->string('step');
            $table->text('function')->nullable();
            $table->string('failure_mode');
            $table->text('effect');
            $table->unsignedTinyInteger('severity');
            $table->boolean('special_characteristic')->default(false);
            $table->text('cause');
            $table->text('prevention_controls')->nullable();
            $table->unsignedTinyInteger('occurrence');
            $table->text('detection_controls')->nullable();
            $table->unsignedTinyInteger('detection');
            $table->unsignedSmallInteger('rpn');
            $table->char('action_priority', 1);
            $table->text('recommended_action')->nullable();
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('target_date')->nullable();
            $table->text('action_taken')->nullable();
            $table->date('completed_at')->nullable();
            $table->unsignedTinyInteger('new_severity')->nullable();
            $table->unsignedTinyInteger('new_occurrence')->nullable();
            $table->unsignedTinyInteger('new_detection')->nullable();
            $table->unsignedSmallInteger('new_rpn')->nullable();
            $table->char('new_action_priority', 1)->nullable();
            $table->timestamps();
            $table->index(['fmea_id', 'action_priority']);
        });

        DB::table('capa_source_types')->updateOrInsert(['key' => 'fmea'], ['name' => 'FMEA', 'is_protected' => true, 'sort_order' => 27, 'created_at' => now(), 'updated_at' => now()]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['fmea']);
    }

    public function down(): void
    {
        Schema::dropIfExists('fmea_items');
        Schema::dropIfExists('fmeas');
    }
};

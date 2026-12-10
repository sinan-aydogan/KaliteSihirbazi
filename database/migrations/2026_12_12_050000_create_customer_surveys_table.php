<?php

use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Customer satisfaction survey answers (ISO 9001 9.1.2). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->date('survey_date');
            $table->string('channel', 20)->default('email');
            $table->string('respondent')->nullable();
            foreach (['quality', 'delivery', 'price', 'communication', 'support', 'complaint'] as $criterion) {
                $table->unsignedTinyInteger('score_'.$criterion)->nullable();
            }
            $table->decimal('average', 3, 2)->nullable();
            $table->unsignedTinyInteger('nps')->nullable();
            $table->string('nps_group', 12)->nullable();
            $table->text('comments')->nullable();
            $table->text('improvements')->nullable();
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('survey_date');
        });

        DB::table('capa_source_types')->updateOrInsert(['key' => 'customer_survey'], ['name' => 'Müşteri Memnuniyet Anketi', 'is_protected' => true, 'sort_order' => 28, 'created_at' => now(), 'updated_at' => now()]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules(['customer-survey']);
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_surveys');
    }
};

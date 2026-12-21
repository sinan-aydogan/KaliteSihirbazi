<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Who may open each procedure attached to a quality form: everyone who can use the form (the default, as before), the people
 * the document's own access rules allow, or a list kept for this form (people and roles).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quality_form_procedures', function (Blueprint $table) {
            $table->string('access_mode', 16)->default('form')->after('sort_order');
            $table->json('allowed_user_ids')->nullable()->after('access_mode');
            $table->json('allowed_role_ids')->nullable()->after('allowed_user_ids');
        });
    }

    public function down(): void
    {
        Schema::table('quality_form_procedures', function (Blueprint $table) {
            $table->dropColumn(['access_mode', 'allowed_user_ids', 'allowed_role_ids']);
        });
    }
};

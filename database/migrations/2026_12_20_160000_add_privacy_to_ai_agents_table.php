<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            // personal data (e-mail, phone, kimlik no ...) is hidden in what the agent is sent
            $table->boolean('mask_personal_data')->default(false);
            // which masking rules apply (null = all of PersonalDataMasker::RULES)
            $table->json('mask_rules')->nullable();
            // "local only": nothing this agent handles may ever leave the organization's own services
            $table->boolean('local_only')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('ai_agents', function (Blueprint $table) {
            $table->dropColumn(['mask_personal_data', 'mask_rules', 'local_only']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dispatch tracking (queued / processing / finished, per-delivery start and
 * failure times), the audience a message was addressed to, and saved
 * audience lists ("Herkes, X birimi hariç" ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_messages', function (Blueprint $table) {
            $table->json('audience')->nullable()->after('channels');
            $table->string('dispatch_status')->default('completed')->after('audience');
            $table->timestamp('dispatch_started_at')->nullable()->after('dispatch_status');
            $table->timestamp('dispatch_finished_at')->nullable()->after('dispatch_started_at');
        });

        Schema::table('notification_deliveries', function (Blueprint $table) {
            $table->timestamp('started_at')->nullable()->after('attempts');
            $table->timestamp('failed_at')->nullable()->after('sent_at');
            $table->string('provider_reference')->nullable()->after('failed_at');
        });

        Schema::create('notification_audience_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->json('definition');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_audience_lists');

        Schema::table('notification_deliveries', function (Blueprint $table) {
            $table->dropColumn(['started_at', 'failed_at', 'provider_reference']);
        });

        Schema::table('notification_messages', function (Blueprint $table) {
            $table->dropColumn(['audience', 'dispatch_status', 'dispatch_started_at', 'dispatch_finished_at']);
        });
    }
};

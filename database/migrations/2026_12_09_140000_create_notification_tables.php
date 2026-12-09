<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per notification "intent" (what was said, by whom, asking what)
        Schema::create('notification_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category')->index();
            $table->string('priority')->default('normal');
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('action_url')->nullable();
            // Optional link to the record the notification is about (CAPA, calibration task, ...)
            $table->nullableMorphs('subject');
            // Prevents the same system notification (e.g. a due-date reminder) being sent twice
            $table->string('dedupe_key')->nullable()->unique();
            $table->boolean('requires_acknowledgement')->default(false);
            // Preset answers, e.g. [{"key":"coming","label":"Geliyorum"}, ...]
            $table->json('response_options')->nullable();
            $table->timestamp('response_deadline')->nullable();
            $table->json('channels');
            $table->timestamps();
        });

        // One row per person who received it: the in-app notification itself,
        // plus read / acknowledgement / response evidence
        Schema::create('notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_message_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->string('response_key')->nullable();
            $table->text('response_note')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->unique(['notification_message_id', 'user_id']);
            $table->index(['user_id', 'read_at']);
        });

        // One row per extra channel delivery (e-mail now, SMS/push later)
        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_recipient_id')->constrained()->cascadeOnDelete();
            $table->string('channel');
            $table->string('status')->default('pending');
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['channel', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_deliveries');
        Schema::dropIfExists('notification_recipients');
        Schema::dropIfExists('notification_messages');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Electronic signatures: approvals confirmed with the signer's password. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('electronic_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('signer_name');
            $table->morphs('signable');
            $table->string('meaning', 30);
            $table->text('note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->char('hash', 64);
            $table->timestamp('signed_at');
            $table->timestamps();
        });

        DB::table('settings')->updateOrInsert(['code' => 'document_electronic_signature'], ['module' => 'document', 'type' => 'string', 'value' => 'off', 'created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        Schema::dropIfExists('electronic_signatures');
        DB::table('settings')->where('code', 'document_electronic_signature')->delete();
    }
};

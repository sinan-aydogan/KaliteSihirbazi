<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A document code is built from the department code, the type code and a counter
     * ("PRODUCTION.PROCEDURE.12") or typed by hand (the request allows 255 characters), so ten
     * characters were never enough. PostgreSQL enforces the length; SQLite let it pass unnoticed.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // the unique index stays as it is; only the length changes
            $table->string('code', 255)->change();
        });
    }

    public function down(): void
    {
        // not narrowed again: longer codes may already exist and would be cut or refused
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Retention of superseded revisions (ISO 9001 7.5.3.2): years by document type, from the day a revision went obsolete. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_types', function (Blueprint $table) {
            $table->unsignedSmallInteger('retention_years')->nullable()->after('name');
        });
        Schema::table('document_versions', function (Blueprint $table) {
            $table->timestamp('obsoleted_at')->nullable()->after('published_at');
        });

        DB::table('document_versions')->where('status', 'obsolete')->whereNull('obsoleted_at')->update(['obsoleted_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('document_versions', fn (Blueprint $table) => $table->dropColumn('obsoleted_at'));
        Schema::table('document_types', fn (Blueprint $table) => $table->dropColumn('retention_years'));
    }
};

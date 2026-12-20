<?php

use App\Models\AiAgent;
use App\Services\Ai\DefaultAgentCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Arr;

return new class extends Migration
{
    private const CODES = ['document-author-assistant', 'document-revision-assistant', 'document-review-assistant', 'document-helper-assistant'];

    /** Existing installs never re-run the seeder: provision the document agents here (an edited or deleted one is left alone). */
    public function up(): void
    {
        foreach (DefaultAgentCatalog::DEFINITIONS as $definition) {
            if (in_array($definition['code'], self::CODES, true) && ! AiAgent::withTrashed()->where('code', $definition['code'])->exists()) {
                AiAgent::create(Arr::only($definition, ['code', 'name', 'description', 'module_key', 'system_instructions', 'is_default', 'is_protected']));
            }
        }
    }

    public function down(): void
    {
        AiAgent::whereIn('code', self::CODES)->forceDelete();
    }
};

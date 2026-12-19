<?php

use App\Models\AiAgent;
use App\Services\Ai\DefaultAgentCatalog;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Existing installs never re-run the seeder: provision the new built-in agent here (an edited or deleted one is left alone). */
    public function up(): void
    {
        foreach (DefaultAgentCatalog::DEFINITIONS as $definition) {
            if ($definition['code'] === 'job-application-analysis-assistant' && ! AiAgent::withTrashed()->where('code', $definition['code'])->exists()) {
                AiAgent::create($definition);
            }
        }
    }

    public function down(): void
    {
        AiAgent::where('code', 'job-application-analysis-assistant')->forceDelete();
    }
};

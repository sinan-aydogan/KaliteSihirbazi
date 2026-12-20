<?php

namespace App\Console\Commands;

use App\Models\AiAgentSuggestion;
use Illuminate\Console\Command;

class PurgeAiPrompts extends Command
{
    protected $signature = 'ai:purge-prompts';

    protected $description = 'Wipe stored AI request texts older than the retention period (the answers and audit entries stay)';

    public function handle(): int
    {
        $days = max(1, (int) config('ai.audit.prompt_retention_days'));

        $count = AiAgentSuggestion::withTrashed()
            ->whereNotNull('prompt_text')
            ->where('created_at', '<', now()->subDays($days))
            ->update(['prompt_text' => null]);

        $this->info("{$count} istem metni silindi (saklama süresi: {$days} gün).");

        return self::SUCCESS;
    }
}

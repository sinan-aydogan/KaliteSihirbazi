<?php

namespace App\Console\Commands;

use App\Models\AiProvider;
use App\Services\Ai\OllamaModelManager;
use Illuminate\Console\Command;

/** Runs in a detached process started from the AI services page; progress goes to the cache. */
class PullOllamaModel extends Command
{
    protected $signature = 'ai:pull-model {provider : AI servisinin (ai_providers) id değeri} {model : Ollama model etiketi, ör. llama3.1:8b}';

    protected $description = 'Bir Ollama sunucusuna model indirir';

    public function handle(OllamaModelManager $manager): int
    {
        $provider = AiProvider::find($this->argument('provider'));
        if (! $provider || ! OllamaModelManager::supports($provider)) {
            $this->error('Geçerli bir Ollama servisi bulunamadı.');

            return self::FAILURE;
        }

        $manager->pull($provider, (string) $this->argument('model'));

        return self::SUCCESS;
    }
}

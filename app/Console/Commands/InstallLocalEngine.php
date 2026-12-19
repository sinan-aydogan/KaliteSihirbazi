<?php

namespace App\Console\Commands;

use App\Services\Ai\Local\LlamaEngine;
use Illuminate\Console\Command;

/** Runs in a detached process started from the AI services page; progress goes to the cache. */
class InstallLocalEngine extends Command
{
    protected $signature = 'ai:install-engine';

    protected $description = 'Yerel model motorunu (llama.cpp llama-server) indirip kurar';

    public function handle(LlamaEngine $engine): int
    {
        // a fatal error (memory, killed) ends the process without any catch block: report it instead of leaving "pulling" forever
        register_shutdown_function(function () use ($engine): void {
            try {
                $engine->failInstallIfUnfinished('Kurulum beklenmedik şekilde durdu: '.(error_get_last()['message'] ?? 'bilinmeyen hata'));
            } catch (\Throwable) {
            }
        });

        $engine->install();

        $state = $engine->installState();
        $this->line($state['status'] === 'done' ? 'Motor kuruldu.' : (string) $state['message']);

        return $state['status'] === 'done' ? self::SUCCESS : self::FAILURE;
    }
}

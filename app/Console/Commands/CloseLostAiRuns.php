<?php

namespace App\Console\Commands;

use App\Models\AiRun;
use Illuminate\Console\Command;

class CloseLostAiRuns extends Command
{
    protected $signature = 'ai:close-lost-runs {--all : Close every running run now (used at start-up, when no worker can be running)}';

    protected $description = 'Close background AI runs that stopped (server restart, killed worker) so they do not stay "running" forever';

    public function handle(): int
    {
        $closed = AiRun::closeLost($this->option('all'));
        $this->info($closed.' kayıp AI çalışması kapatıldı.');

        return self::SUCCESS;
    }
}

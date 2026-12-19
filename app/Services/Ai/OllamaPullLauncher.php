<?php

namespace App\Services\Ai;

use App\Models\AiProvider;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Starts "ai:pull-model" as its own process, outliving the web request that
 * asked for it: a model download takes minutes and must not depend on a
 * queue worker being up (the dev setup runs the queue as "sync"). Linux only.
 */
class OllamaPullLauncher
{
    public function start(AiProvider $provider, string $model): void
    {
        $php = (new PhpExecutableFinder)->find(false) ?: 'php';
        $setsid = (new ExecutableFinder)->find('setsid');

        $command = sprintf(
            '%s nohup %s %s ai:pull-model %d %s > /dev/null 2>&1 &',
            $setsid ? escapeshellarg($setsid) : '',
            escapeshellarg($php),
            escapeshellarg(base_path('artisan')),
            $provider->id,
            escapeshellarg($model),
        );

        Process::fromShellCommandline($command, base_path())->run();
    }
}

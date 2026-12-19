<?php

namespace App\Services\Ai\Local;

use Symfony\Component\Process\PhpExecutableFinder;

/**
 * Starts an artisan command as its own process, outliving the web request that
 * asked for it: a model download takes minutes and must not depend on a queue
 * worker being up (the dev setup runs the queue as "sync").
 */
class LocalProcessLauncher
{
    public function pullModel(string $spec): void
    {
        $this->run('ai:pull-model', [$spec]);
    }

    public function installEngine(): void
    {
        $this->run('ai:install-engine', []);
    }

    /** @param  list<string>  $arguments */
    private function run(string $command, array $arguments): void
    {
        $php = (new PhpExecutableFinder)->find(false) ?: 'php';

        (new DetachedProcess)->start([$php, base_path('artisan'), $command, ...$arguments], null, base_path());
    }
}

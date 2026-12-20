<?php

namespace App\Jobs;

use App\Models\AiAgentEvalRun;
use App\Services\Ai\Evaluation\EvaluationRunner;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/** Takes an agent through its evaluation scenarios in the background (see EvaluationRunner). */
class RunAgentEvaluation implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 3600;

    public function __construct(public readonly int $runId) {}

    public function handle(EvaluationRunner $runner): void
    {
        $run = AiAgentEvalRun::find($this->runId);

        if ($run?->isActive()) {
            $runner->execute($run);
        }
    }

    public function failed(Throwable $e): void
    {
        report($e);

        AiAgentEvalRun::whereKey($this->runId)->whereIn('status', [AiAgentEvalRun::QUEUED, AiAgentEvalRun::RUNNING])
            ->update(['status' => AiAgentEvalRun::FAILED, 'error' => 'Değerlendirme beklenmedik bir nedenle durdu.', 'finished_at' => now()]);
    }

    /** Runs right after the answer when there is no worker (queue "sync"), else on the worker. */
    public static function start(int $runId): void
    {
        if (config('queue.default') === 'sync') {
            static::dispatchAfterResponse($runId);
        } else {
            static::dispatch($runId);
        }
    }
}

<?php

namespace App\Jobs;

use App\Models\AiRun;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Services\Ai\JobApplicationAnalysisRunner;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/** Writes a queued candidate analysis in the background (see JobApplicationAnalysisRunner). */
class RunJobApplicationAnalysis implements ShouldQueue
{
    use Queueable;

    /** A costly, slow request: it is never repeated on its own. The person starts it again if it failed. */
    public int $tries = 1;

    public int $timeout = 1800;

    public function __construct(public readonly int $runId) {}

    public function handle(JobApplicationAnalysisRunner $runner): void
    {
        $run = AiRun::find($this->runId);

        if ($run) {
            $runner->execute($run);
        }
    }

    /** The worker itself failed (timeout, crash in our code): the run must not stay "running". */
    public function failed(Throwable $e): void
    {
        $run = AiRun::find($this->runId);

        if ($run?->isActive()) {
            report($e);
            app(JobApplicationAnalysisRunner::class)->fail(
                $run,
                JobApplication::find($run->subject_id),
                'Analiz beklenmedik bir nedenle durdu. Yeniden başlatın.',
                $e->getMessage(),
            );
        }
    }
}

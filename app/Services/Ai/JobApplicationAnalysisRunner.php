<?php

namespace App\Services\Ai;

use App\Enums\Notification\NotificationCategory;
use App\Models\AiAgent;
use App\Models\AiRun;
use App\Models\AuditLog;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Services\HumanResources\JobApplication\JobApplicationAiContext;
use App\Services\Notification\NotificationService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Laravel\Ai\Exceptions\AiException;
use RuntimeException;

/**
 * Runs a candidate analysis that was queued (see AiRun): the same analysis as the one on the page,
 * written by a worker while the person does something else. The person is told when it is done,
 * can cancel it meanwhile, and the run is kept in the application's audit trail like any other.
 */
class JobApplicationAnalysisRunner
{
    public const KIND = 'job_application_analysis';

    /** How often (seconds) a running analysis shows a sign of life and looks for a cancel request. */
    private const BEAT_SECONDS = 2;

    public function __construct(
        private readonly AiSuggestionService $service,
        private readonly JobApplicationAiContext $context,
        private readonly NotificationService $notifications,
    ) {}

    public function execute(AiRun $run): void
    {
        // cancelled while waiting in the queue: nothing to do
        if ($run->fresh()?->status !== AiRun::QUEUED) {
            return;
        }

        $run->update(['status' => AiRun::RUNNING, 'started_at' => now(), 'heartbeat_at' => now()]);

        // asked to stop in the moment between the queue and now
        if ($run->cancelRequested()) {
            $run->update(['status' => AiRun::CANCELLED, 'finished_at' => now()]);

            return;
        }

        $application = JobApplication::find($run->subject_id);
        $user = $run->requestedBy;
        $params = $run->params ?? [];

        try {
            $agent = AiAgent::activeFor('job_application')?->load('provider');

            if (! $application || ! $user || ! $agent || ! $agent->provider) {
                throw new RuntimeException('Analiz çalıştırılamadı: başvuru veya ajan bulunamadı.');
            }

            // the acknowledgement given when the run was requested still has to cover the agent's service now
            if (! $agent->provider->runsLocally() && empty($params['acknowledge_remote'])) {
                throw new RuntimeException('Ajanın servisi bu arada yerel olmayan bir servis oldu; aday verisinin kurum dışına çıkacağı onaylanmadığı için analiz yapılmadı.');
            }

            $posting = ($params['job_posting_id'] ?? null) ? JobPosting::find($params['job_posting_id']) : null;
            $context = $this->context->build($application, $posting);
            $meta = ['job_posting_id' => $posting?->id, 'job_posting_code' => $posting?->code, 'job_posting_title' => $posting?->title, 'cv_used' => $context['cv_used'], 'conflicts' => count($context['conflicts']), 'background' => true];

            $run->update(['ai_agent_id' => $agent->id]);
            $lastBeat = microtime(true);
            $suggestion = null;

            // a built-in engine can be busy for a long time with someone else's request: wait for our turn
            $this->service->waitForEngine(AiSuggestionService::BACKGROUND_ENGINE_WAIT, function () use ($run) {
                $run->heartbeat();

                if ($run->cancelRequested()) {
                    throw new RunCancelledException;
                }
            });

            foreach ($this->service->stream($agent, $application, $user, $context['text'], $params['instruction_note'] ?? null, [], $meta) as $event) {
                if (microtime(true) - $lastBeat >= self::BEAT_SECONDS) {
                    $lastBeat = microtime(true);
                    $run->heartbeat();

                    if ($run->cancelRequested()) {
                        throw new RunCancelledException;
                    }
                }

                if ($event['type'] === 'done') {
                    $suggestion = $event['suggestion'];
                }
            }

            AuditLog::record($application, 'ai_analysis', null, [
                'agent' => $agent->name,
                'provider' => $suggestion->meta['provider'] ?? $agent->provider->name,
                'local' => $agent->provider->runsLocally(),
                'cv_used' => $context['cv_used'],
                'job_posting' => $posting?->code,
                'background' => true,
            ]);

            $run->update(['status' => AiRun::SUCCEEDED, 'ai_agent_suggestion_id' => $suggestion->id, 'finished_at' => now()]);
            $this->tell($run, $application, ok: true);
        } catch (RunCancelledException) {
            // nothing is stored: an analysis is only saved once it is complete
            $run->update(['status' => AiRun::CANCELLED, 'finished_at' => now()]);
        } catch (RuntimeException|AiException|RequestException|ConnectionException $e) {
            // the person reads a plain sentence; the service's own words are kept for system administrators
            $this->fail($run, $application, AiErrorMessage::friendly($e), AiErrorMessage::detail($e));
        }
    }

    /** Ends a run that went wrong (also used by the job when the worker itself fails). */
    public function fail(AiRun $run, ?JobApplication $application, string $message, ?string $detail = null): void
    {
        $run->fail($message, $detail);
        $this->tell($run, $application, ok: false);
    }

    /** The in-app notice to the person who asked. It carries the application code, never the candidate's name. */
    private function tell(AiRun $run, ?JobApplication $application, bool $ok): void
    {
        $user = $run->requestedBy;

        if (! $user || ! $application) {
            return;
        }

        $this->notifications->send([
            'title' => $ok ? 'AI analizi tamamlandı' : 'AI analizi tamamlanamadı',
            'body' => $ok ? "{$application->code} numaralı başvurunun analizi hazır." : "{$application->code} numaralı başvurunun analizi yapılamadı: {$run->error}",
            'category' => NotificationCategory::System,
            'action_url' => route('job-application.show', $application->id, false),
            'subject' => $application,
        ], [$user]);
    }
}

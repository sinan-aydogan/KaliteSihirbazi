<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Http\Controllers\Controller;
use App\Http\Responses\AiEventStream;
use App\Jobs\RunJobApplicationAnalysis;
use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiRun;
use App\Models\AuditLog;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Services\Ai\AiErrorMessage;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\JobApplicationAnalysisRunner;
use App\Services\Ai\PrivacyViolationException;
use App\Services\HumanResources\JobApplication\JobApplicationAiContext;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Ai\Exceptions\AiException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Pre-evaluation of a candidate by the "İş Başvurusu Analiz Ajanı". Personal
 * data (KVKK): only the module's own agent is used (never the general one,
 * which may sit on a cloud provider), a provider that is not self-hosted
 * needs an explicit acknowledgement, and every run is recorded in the
 * application's audit trail.
 */
class JobApplicationAiAnalysisController extends Controller
{
    public const MODULE_KEY = 'job_application';

    public function __construct(private readonly AiSuggestionService $service, private readonly JobApplicationAiContext $context) {}

    public function store(Request $request, JobApplication $jobApplication): JsonResponse
    {
        $prepared = $this->prepare($request, $jobApplication);
        if ($prepared instanceof JsonResponse) {
            return $prepared;
        }

        try {
            $suggestion = $this->service->suggest(
                $prepared['agent'], $jobApplication, $request->user(), $prepared['context']['text'], $prepared['note'], [], $prepared['meta'],
            );
        } catch (RuntimeException|AiException|RequestException|ConnectionException $e) {
            // a service's error becomes a plain sentence; its own words only for system administrators
            return response()->json(['message' => AiErrorMessage::forCurrentUser($e)], 422);
        }

        return response()->json($this->finish($jobApplication, $prepared, $suggestion));
    }

    /**
     * Queue the analysis to be written in the background: the answer comes at once, the page follows the
     * run (status) and the person is notified when it is done. Nothing is held open meanwhile.
     */
    public function queue(Request $request, JobApplication $jobApplication): JsonResponse
    {
        $prepared = $this->prepare($request, $jobApplication);
        if ($prepared instanceof JsonResponse) {
            return $prepared;
        }

        AiRun::closeLost();

        // one analysis at a time per application: a second click must not pile up work on the engine
        $active = AiRun::active()->where('kind', JobApplicationAnalysisRunner::KIND)->where('subject_type', $jobApplication->getMorphClass())->where('subject_id', $jobApplication->id)->first();
        if ($active) {
            return response()->json(['message' => 'Bu başvuru için bir analiz zaten sürüyor.', 'run' => $this->runPayload($active, $request)], 409);
        }

        $run = AiRun::create([
            'kind' => JobApplicationAnalysisRunner::KIND,
            'ai_agent_id' => $prepared['agent']->id,
            'subject_type' => $jobApplication->getMorphClass(),
            'subject_id' => $jobApplication->id,
            'requested_by_id' => $request->user()->id,
            'params' => [
                'instruction_note' => $prepared['note'],
                'job_posting_id' => $prepared['posting']?->id,
                'acknowledge_remote' => ! $prepared['local'],
            ],
            'status' => AiRun::QUEUED,
        ]);

        // without a worker (queue "sync") it runs right after the answer is sent; with one, the worker takes it
        if (config('queue.default') === 'sync') {
            RunJobApplicationAnalysis::dispatchAfterResponse($run->id);
        } else {
            RunJobApplicationAnalysis::dispatch($run->id);
        }

        return response()->json(['run' => $this->runPayload($run->fresh(), $request)], 202);
    }

    /** Where a queued analysis stands (the page asks every few seconds). */
    public function run(Request $request, JobApplication $jobApplication, AiRun $aiRun): JsonResponse
    {
        $this->ownRun($request, $jobApplication, $aiRun);
        AiRun::closeLost();

        return response()->json(['run' => $this->runPayload($aiRun->fresh(), $request)]);
    }

    /** The run now going on for this application, if any (so a reloaded page keeps following it). */
    public function activeRun(Request $request, JobApplication $jobApplication): JsonResponse
    {
        AiRun::closeLost();

        $run = AiRun::active()->where('kind', JobApplicationAnalysisRunner::KIND)
            ->where('subject_type', $jobApplication->getMorphClass())->where('subject_id', $jobApplication->id)
            ->where('requested_by_id', $request->user()->id)
            ->latest('id')->first();

        return response()->json(['run' => $run ? $this->runPayload($run, $request) : null]);
    }

    public function cancel(Request $request, JobApplication $jobApplication, AiRun $aiRun): JsonResponse
    {
        $this->ownRun($request, $jobApplication, $aiRun);

        if (! $aiRun->isActive()) {
            return response()->json(['run' => $this->runPayload($aiRun, $request)]);
        }

        if ($aiRun->status === AiRun::QUEUED) {
            // not started: it ends here, the worker will find it closed
            $aiRun->update(['status' => AiRun::CANCELLED, 'cancel_requested_at' => now(), 'finished_at' => now()]);
        } else {
            // running: the worker stops at its next sign of life
            $aiRun->update(['cancel_requested_at' => now()]);
        }

        return response()->json(['run' => $this->runPayload($aiRun->fresh(), $request)]);
    }

    /** The run must belong to this application, and be the requester's (or a system administrator's). */
    private function ownRun(Request $request, JobApplication $application, AiRun $run): void
    {
        abort_unless(
            $run->kind === JobApplicationAnalysisRunner::KIND
                && $run->subject_type === $application->getMorphClass()
                && $run->subject_id === $application->id
                && ($run->requested_by_id === $request->user()->id || $request->user()->isSystemAdministrator()),
            404,
        );
    }

    /**
     * What the page is told about a run. The service's own error text goes to system administrators only.
     *
     * @return array<string, mixed>
     */
    private function runPayload(AiRun $run, Request $request): array
    {
        return [
            'id' => $run->id,
            'status' => $run->status,
            'cancelling' => $run->status === AiRun::RUNNING && $run->cancel_requested_at !== null,
            'error' => $run->error,
            'error_detail' => $request->user()->isSystemAdministrator() ? $run->error_detail : null,
            'analysis_id' => $run->ai_agent_suggestion_id,
            'created_at' => $run->created_at?->toIso8601String(),
            'started_at' => $run->started_at?->toIso8601String(),
        ];
    }

    /** The same analysis, sent to the browser while the model is still writing it (server-sent events). */
    public function stream(Request $request, JobApplication $jobApplication): JsonResponse|StreamedResponse
    {
        // anything that can be refused is refused here, as a plain JSON error, before the stream opens
        $prepared = $this->prepare($request, $jobApplication);
        if ($prepared instanceof JsonResponse) {
            return $prepared;
        }

        $user = $request->user();

        return AiEventStream::make(function (Closure $emit) use ($prepared, $jobApplication, $user) {
            // starting the built-in engine can take a while: tell the browser we are on it
            $emit('status', ['state' => 'preparing']);

            foreach ($this->service->stream($prepared['agent'], $jobApplication, $user, $prepared['context']['text'], $prepared['note'], [], $prepared['meta']) as $event) {
                match ($event['type']) {
                    'delta' => $emit('delta', ['text' => $event['text']]),
                    'fallback' => $emit('status', ['state' => 'fallback', 'from' => $event['from'], 'reason' => $event['reason']]),
                    default => $emit('done', $this->finish($jobApplication, $prepared, $event['suggestion'])),
                };
            }
        });
    }

    /**
     * Everything an analysis request has to settle before the model is called.
     *
     * @return JsonResponse|array{agent: AiAgent, local: bool, posting: ?JobPosting, context: array<string, mixed>, note: ?string, meta: array<string, mixed>}
     */
    private function prepare(Request $request, JobApplication $jobApplication): JsonResponse|array
    {
        $validated = $request->validate([
            'instruction_note' => 'nullable|string|max:2000',
            'acknowledge_remote' => 'nullable|boolean',
            // Omitted: the application's own posting. Empty: pool screening, position only. An id: assess against that posting.
            'job_posting_id' => 'nullable|integer|exists:job_postings,id',
        ]);

        $agent = AiAgent::activeFor(self::MODULE_KEY)?->load('provider');

        if (! $agent) {
            return response()->json(['message' => 'İş Başvurusu Analiz Ajanı tanımlı değil. Ayarlar > AI Ajanları > "Varsayılanları Geri Yükle" ile ekleyin.'], 422);
        }

        if (! $agent->provider) {
            return response()->json(['message' => 'Bu ajana bir AI servisi atanmamış.'], 422);
        }

        if (! $agent->isRunnableBy($request->user())) {
            return response()->json(['message' => 'Bu AI ajanını çalıştırma yetkiniz yok. Sistem yöneticinizle görüşün.'], 403);
        }

        try {
            $this->service->guardPrivacy($agent);
        } catch (PrivacyViolationException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $local = $agent->provider->runsLocally();
        if (! $local && ! $request->boolean('acknowledge_remote')) {
            return response()->json([
                'message' => 'Bu ajan yerel olmayan bir AI servisi kullanıyor. Aday verisinin kurum dışına çıkacağını onaylamadan analiz yapılamaz.',
                'requires_acknowledgement' => true,
            ], 422);
        }

        $posting = $this->postingFor($request, $jobApplication, $validated);
        if ($posting === false) {
            return response()->json(['message' => 'Seçilen ilan yayında değil.'], 422);
        }

        $context = $this->context->build($jobApplication, $posting);

        return [
            'agent' => $agent,
            'local' => $local,
            'posting' => $posting,
            'context' => $context,
            'note' => $validated['instruction_note'] ?? null,
            'meta' => ['job_posting_id' => $posting?->id, 'job_posting_code' => $posting?->code, 'job_posting_title' => $posting?->title, 'cv_used' => $context['cv_used'], 'conflicts' => count($context['conflicts'])],
        ];
    }

    /**
     * Audit the run and build the answer sent back to the page.
     *
     * @param  array{agent: AiAgent, local: bool, posting: ?JobPosting, context: array<string, mixed>}  $prepared
     * @return array<string, mixed>
     */
    private function finish(JobApplication $jobApplication, array $prepared, AiAgentSuggestion $suggestion): array
    {
        $agent = $prepared['agent'];
        $posting = $prepared['posting'];
        $context = $prepared['context'];

        AuditLog::record($jobApplication, 'ai_analysis', null, [
            'agent' => $agent->name,
            // the service that actually answered (a backup when the agent's own was down)
            'provider' => $suggestion->meta['provider'] ?? $agent->provider->name,
            'local' => $prepared['local'],
            'cv_used' => $context['cv_used'],
            'job_posting' => $posting?->code,
        ]);

        return [
            'id' => $suggestion->id,
            'response_text' => $suggestion->response_text,
            'structured' => $suggestion->structured_output,
            'sources' => $suggestion->sourcesInfo(),
            'cv_used' => $context['cv_used'],
            'cv_present' => $context['cv_present'],
            'cv_name_match' => $context['cv_name_match'],
            'cv_truncated' => $context['cv_truncated'],
            'job_posting' => $posting ? ['code' => $posting->code, 'title' => $posting->title] : null,
            'conflicts' => $context['conflicts'],
            'fallback' => $suggestion->fallbackInfo(),
        ];
    }

    /**
     * The posting to assess against: null = none (pool screening), false = not allowed.
     *
     * @param  array<string, mixed>  $validated
     */
    private function postingFor(Request $request, JobApplication $application, array $validated): JobPosting|false|null
    {
        $id = $request->has('job_posting_id') ? ($validated['job_posting_id'] ?? null) : $application->job_posting_id;
        if (! $id) {
            return null;
        }

        $posting = JobPosting::find($id);

        // An open posting, or the one the candidate applied to even if it has been closed since
        return $posting && ($posting->isOpen() || $posting->id === $application->job_posting_id) ? $posting : false;
    }

    /** Archive an analysis: it leaves the list but stays in the database until a system administrator erases it. */
    public function destroy(JobApplication $jobApplication, int $analysis): RedirectResponse
    {
        $suggestion = $this->analysisOf($jobApplication, $analysis, trashed: false);
        $suggestion->delete();

        AuditLog::record($jobApplication, 'ai_analysis_deleted', null, ['analysis' => $suggestion->id, 'date' => $suggestion->created_at?->toDateTimeString()]);
        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.aiAnalysisDeleted')]);

        return redirect()->back();
    }

    public function restore(Request $request, JobApplication $jobApplication, int $analysis): RedirectResponse
    {
        abort_unless($request->user()?->isSystemAdministrator(), 403);

        $suggestion = $this->analysisOf($jobApplication, $analysis, trashed: true);
        $suggestion->restore();

        AuditLog::record($jobApplication, 'ai_analysis_restored', null, ['analysis' => $suggestion->id]);
        session()->flash('message', ['type' => 'info', 'content' => __('messages.jobApplication.aiAnalysisRestored')]);

        return redirect()->back();
    }

    /** Erase an archived analysis for good: system administrator only. */
    public function purge(Request $request, JobApplication $jobApplication, int $analysis): RedirectResponse
    {
        abort_unless($request->user()?->isSystemAdministrator(), 403);

        $suggestion = $this->analysisOf($jobApplication, $analysis, trashed: true);
        $suggestion->forceDelete();

        AuditLog::record($jobApplication, 'ai_analysis_purged', null, ['analysis' => $analysis]);
        session()->flash('message', ['type' => 'danger', 'content' => __('messages.jobApplication.aiAnalysisPurged')]);

        return redirect()->back();
    }

    /** The analysis must belong to this application (a record id from another application is a 404), and be archived or not as the action needs. */
    private function analysisOf(JobApplication $application, int $id, bool $trashed): AiAgentSuggestion
    {
        $query = AiAgentSuggestion::withTrashed()
            ->where('suggestable_type', $application->getMorphClass())
            ->where('suggestable_id', $application->id);

        $suggestion = $query->findOrFail($id);
        abort_if($suggestion->trashed() !== $trashed, 404);

        return $suggestion;
    }
}

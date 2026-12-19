<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AuditLog;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Services\Ai\AiSuggestionService;
use App\Services\HumanResources\JobApplication\JobApplicationAiContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Ai\Exceptions\AiException;
use RuntimeException;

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

        try {
            $suggestion = $this->service->suggest(
                $agent, $jobApplication, $request->user(), $context['text'], $validated['instruction_note'] ?? null, [],
                ['job_posting_id' => $posting?->id, 'job_posting_code' => $posting?->code, 'job_posting_title' => $posting?->title, 'cv_used' => $context['cv_used'], 'conflicts' => count($context['conflicts'])],
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (AiException $e) {
            return response()->json(['message' => "AI servisinden yanıt alınamadı: {$e->getMessage()}"], 422);
        }

        AuditLog::record($jobApplication, 'ai_analysis', null, [
            'agent' => $agent->name,
            'provider' => $agent->provider->name,
            'local' => $local,
            'cv_used' => $context['cv_used'],
            'job_posting' => $posting?->code,
        ]);

        return response()->json([
            'id' => $suggestion->id,
            'response_text' => $suggestion->response_text,
            'cv_used' => $context['cv_used'],
            'cv_present' => $context['cv_present'],
            'cv_truncated' => $context['cv_truncated'],
            'job_posting' => $posting ? ['code' => $posting->code, 'title' => $posting->title] : null,
            'conflicts' => $context['conflicts'],
        ]);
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

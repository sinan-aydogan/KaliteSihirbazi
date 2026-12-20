<?php

namespace App\Http\Controllers;

use App\Jobs\RunAgentEvaluation;
use App\Models\AiAgent;
use App\Models\AiAgentEvalCase;
use App\Models\AiAgentEvalRun;
use App\Services\Ai\Evaluation\EvaluationRunner;
use App\Services\Ai\Evaluation\ExampleScenarios;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

/** An agent's evaluation scenarios and the runs that score the agent (or its draft) against them. */
class AiAgentEvaluationController extends Controller
{
    /** What the agent page needs: the scenarios, the latest runs (the trend) and how the current draft did. @return array<string, mixed> */
    public static function dataFor(AiAgent $agent): array
    {
        AiAgentEvalRun::closeLost();

        $runs = $agent->evalRuns()->with(['version:id,version', 'startedBy:id,name'])->limit(20)->get()->map(fn (AiAgentEvalRun $run) => [
            'id' => $run->id,
            'target' => $run->target,
            'version' => $run->version?->version,
            'status' => $run->status,
            'use_judge' => $run->use_judge,
            'total' => $run->total,
            'passed' => $run->passed,
            'score' => $run->score,
            'error' => $run->error,
            'started_by' => $run->startedBy?->name,
            'created_at' => $run->created_at?->toIso8601String(),
        ])->all();

        $hash = EvaluationRunner::draftHash($agent->draft);
        $draftRun = $hash ? $agent->evalRuns()->where('target', 'draft')->where('draft_hash', $hash)->where('status', AiAgentEvalRun::COMPLETED)->first() : null;

        return [
            'evalCases' => $agent->evalCases()->orderBy('id')->get(),
            'evalRuns' => $runs,
            // null: no draft, or the draft as it is now was never evaluated
            'draftEval' => $draftRun ? ['id' => $draftRun->id, 'score' => $draftRun->score, 'passed' => $draftRun->passed, 'total' => $draftRun->total] : null,
        ];
    }

    public function storeCase(Request $request, AiAgent $aiAgent): RedirectResponse
    {
        $aiAgent->evalCases()->create($this->validated($request));

        return redirect()->back();
    }

    /** Adds the ready-made example scenarios for this agent's kind of work (those already added are not added twice). */
    public function addExamples(AiAgent $aiAgent): RedirectResponse
    {
        $existing = $aiAgent->evalCases()->pluck('title')->all();

        foreach (ExampleScenarios::for($aiAgent) as $example) {
            if (! in_array($example['title'], $existing, true)) {
                $aiAgent->evalCases()->create($example);
            }
        }

        return redirect()->back();
    }

    public function updateCase(Request $request, AiAgentEvalCase $aiAgentEvalCase): RedirectResponse
    {
        $aiAgentEvalCase->update($this->validated($request));

        return redirect()->back();
    }

    public function destroyCase(AiAgentEvalCase $aiAgentEvalCase): RedirectResponse
    {
        $aiAgentEvalCase->delete();

        return redirect()->back();
    }

    public function start(Request $request, AiAgent $aiAgent): RedirectResponse
    {
        $data = $request->validate(['target' => 'required|in:live,draft', 'use_judge' => 'boolean', 'acknowledge_remote' => 'boolean']);

        if (! $aiAgent->provider) {
            throw ValidationException::withMessages(['target' => 'Bu ajana bir AI servisi atanmamış.']);
        }

        // scenario texts of an agent that handles personal data must not leave for an outside service unacknowledged
        if ($aiAgent->handlesPersonalData() && ! $aiAgent->provider->runsLocally() && ! $request->boolean('acknowledge_remote')) {
            throw ValidationException::withMessages(['target' => 'Bu ajan yerel olmayan bir AI servisi kullanıyor. Senaryo metinlerinin kurum dışına çıkacağını onaylamadan değerlendirme çalıştırılamaz.']);
        }

        if ($data['target'] === 'draft' && ! $aiAgent->draft) {
            throw ValidationException::withMessages(['target' => 'Değerlendirilecek bir taslak yok.']);
        }

        if (! $aiAgent->evalCases()->where('is_active', true)->exists()) {
            throw ValidationException::withMessages(['target' => 'Önce en az bir etkin senaryo ekleyin.']);
        }

        AiAgentEvalRun::closeLost();

        if ($aiAgent->evalRuns()->whereIn('status', [AiAgentEvalRun::QUEUED, AiAgentEvalRun::RUNNING])->exists()) {
            throw ValidationException::withMessages(['target' => 'Bu ajan için bir değerlendirme zaten sürüyor.']);
        }

        $run = $aiAgent->evalRuns()->create([
            'target' => $data['target'],
            'draft_hash' => $data['target'] === 'draft' ? EvaluationRunner::draftHash($aiAgent->draft) : null,
            'ai_agent_version_id' => $aiAgent->currentVersion()->id,
            'use_judge' => (bool) ($data['use_judge'] ?? false),
            'status' => AiAgentEvalRun::QUEUED,
            'started_by_id' => $request->user()->id,
        ]);

        RunAgentEvaluation::start($run->id);

        session()->flash('message', ['type' => 'info', 'content' => __('messages.aiAgent.evaluationStarted')]);

        return redirect()->back();
    }

    /** One run's results (the answers are encrypted at rest and only read here, for those who may update agents). */
    public function show(AiAgentEvalRun $aiAgentEvalRun): JsonResponse
    {
        return response()->json([
            'run' => $aiAgentEvalRun->only(['id', 'target', 'status', 'total', 'passed', 'score', 'error']),
            'results' => $aiAgentEvalRun->results->map(fn ($r) => $r->only(['id', 'case_title', 'passed', 'score', 'response_text', 'checks', 'judge', 'duration_ms', 'prompt_tokens', 'completion_tokens', 'error'])),
        ]);
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'record_id' => 'nullable|integer',
            'context_text' => 'nullable|string|max:12000',
            'instruction_note' => 'nullable|string|max:2000',
            'must_include' => 'nullable|array|max:20',
            'must_include.*' => 'nullable|string|max:255',
            'must_not_include' => 'nullable|array|max:20',
            'must_not_include.*' => 'nullable|string|max:255',
            'max_chars' => 'nullable|integer|min:1|max:100000',
            'judge_criteria' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ]);

        if (blank($data['record_id'] ?? null) && blank($data['context_text'] ?? null)) {
            throw ValidationException::withMessages(['context_text' => 'Bir örnek kayıt seçin ya da girdi metni yazın.']);
        }

        foreach (['must_include', 'must_not_include'] as $key) {
            $data[$key] = array_values(array_filter(array_map(fn ($phrase) => trim((string) $phrase), Arr::wrap($data[$key] ?? [])), fn ($phrase) => $phrase !== '')) ?: null;
        }

        return $data;
    }
}

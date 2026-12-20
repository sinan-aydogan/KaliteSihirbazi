<?php

namespace App\Services\Ai\Evaluation;

use App\Http\Controllers\AiAgentPlaygroundController;
use App\Models\AiAgent;
use App\Models\AiAgentEvalCase;
use App\Models\AiAgentEvalResult;
use App\Models\AiAgentEvalRun;
use App\Models\User;
use App\Services\Ai\AiErrorMessage;
use App\Services\Ai\AiSuggestionService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Throwable;

/**
 * Takes an agent (live, or its draft) through its active scenarios one by one, scores each answer and keeps the
 * results. Nothing is saved on any record and no suggestion is written; the runs show up in the usage figures as test runs.
 */
class EvaluationRunner
{
    public function __construct(private readonly AiSuggestionService $service, private readonly CaseScorer $scorer) {}

    /** The hash that tells whether a draft is the one that was evaluated. @param  array<string, mixed>|null  $draft */
    public static function draftHash(?array $draft): ?string
    {
        return $draft === null ? null : sha1(json_encode(Arr::only($draft, AiAgent::DRAFT_FIELDS)));
    }

    public function execute(AiAgentEvalRun $run): void
    {
        $agent = $run->agent;
        $run->update(['status' => AiAgentEvalRun::RUNNING]);
        $cases = $agent->evalCases()->where('is_active', true)->orderBy('id')->get();
        $draft = $run->target === 'draft' ? Arr::only((array) $agent->draft, AiAgent::DRAFT_FIELDS) : null;

        $previous = Auth::user();
        Auth::setUser($run->startedBy ?? new User);
        // scenarios may wait a long time for a busy built-in engine
        $this->service->waitForEngine(AiSuggestionService::BACKGROUND_ENGINE_WAIT, fn () => $run->touch());

        try {
            foreach ($cases as $case) {
                $this->runCase($run, $agent, $case, $draft);
                $run->touch();
            }

            $results = $run->results()->get();
            $run->update([
                'status' => AiAgentEvalRun::COMPLETED,
                'total' => $results->count(),
                'passed' => $results->where('passed', true)->count(),
                'score' => $results->isEmpty() ? null : round($results->avg('score'), 1),
                'finished_at' => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
            $run->update(['status' => AiAgentEvalRun::FAILED, 'error' => AiErrorMessage::forCurrentUser($e), 'finished_at' => now()]);
        } finally {
            $this->service->waitForEngine(AiSuggestionService::INTERACTIVE_ENGINE_WAIT);
            $previous ? Auth::setUser($previous) : Auth::forgetGuards();
        }
    }

    /** @param  array<string, mixed>|null  $draft */
    private function runCase(AiAgentEvalRun $run, AiAgent $agent, AiAgentEvalCase $case, ?array $draft): void
    {
        $context = AiAgentPlaygroundController::contextFor($agent, ['record_id' => $case->record_id, 'context_text' => $case->context_text]);

        if ($context === null) {
            $this->store($run, $case, ['passed' => false, 'score' => 0, 'error' => 'Senaryonun girdisi yok ya da seçilen örnek kayıt silinmiş.']);

            return;
        }

        $started = microtime(true);

        try {
            $done = null;
            foreach ($this->service->playground($agent, $context, $case->instruction_note, $draft) as $event) {
                if ($event['type'] === 'done') {
                    $done = $event;
                }
            }

            $answer = (string) ($done['response_text'] ?? '');
            $rules = $this->scorer->rules($case, $answer);
            $judge = $run->use_judge && filled($case->judge_criteria) ? $this->judge($agent, $context, $answer, (string) $case->judge_criteria) : null;
            $result = $this->scorer->result($rules, $judge);

            $this->store($run, $case, $result + [
                'response_text' => $answer,
                'checks' => $rules['checks'],
                'judge' => $judge,
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
                'prompt_tokens' => $done['prompt_tokens'] ?? null,
                'completion_tokens' => $done['completion_tokens'] ?? null,
            ]);
        } catch (Throwable $e) {
            // one scenario's failure (service down for a moment, bad answer) fails that scenario, not the run
            $this->store($run, $case, ['passed' => false, 'score' => 0, 'error' => AiErrorMessage::forCurrentUser($e), 'duration_ms' => (int) round((microtime(true) - $started) * 1000)]);
        }
    }

    /** @return array{score: int, reason: string}|null null when the judge's answer cannot be read (then only the rules count) */
    private function judge(AiAgent $agent, string $input, string $answer, string $criteria): ?array
    {
        try {
            $reply = $this->service->ask(
                $agent,
                'Sen titiz bir kalite değerlendiricisisin. Bir yapay zekâ yanıtını verilen ölçütlere göre 0 ile 100 arasında puanla (100 = ölçütlerin hepsini tam karşılıyor). Yalnızca şu JSON nesnesini yaz, başka hiçbir şey yazma: {"score": <0-100 tam sayı>, "reason": "<tek cümlelik gerekçe>"}',
                "GİRDİ:\n".mb_substr($input, 0, 4000)."\n\nÖLÇÜTLER:\n{$criteria}\n\nDEĞERLENDİRİLECEK YANIT:\n".mb_substr($answer, 0, 6000),
            )['text'];
        } catch (Throwable) {
            return null;
        }

        if (! preg_match('/\{.*\}/s', $reply, $match) || ! is_array($data = json_decode($match[0], true)) || ! is_numeric($data['score'] ?? null)) {
            return null;
        }

        return ['score' => max(0, min(100, (int) round((float) $data['score']))), 'reason' => mb_substr((string) ($data['reason'] ?? ''), 0, 500)];
    }

    /** @param  array<string, mixed>  $values */
    private function store(AiAgentEvalRun $run, AiAgentEvalCase $case, array $values): void
    {
        AiAgentEvalResult::create($values + [
            'ai_agent_eval_run_id' => $run->id,
            'ai_agent_eval_case_id' => $case->id,
            'case_title' => $case->title,
        ]);
    }
}

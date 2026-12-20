<?php

namespace App\Http\Controllers;

use App\Http\Responses\AiEventStream;
use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\Capa;
use App\Models\Problem;
use App\Services\Ai\AiErrorMessage;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\SuggestionContext;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Laravel\Ai\Exceptions\AiException;
use RuntimeException;

class AiAgentSuggestionController extends Controller
{
    public function __construct(private readonly AiSuggestionService $service) {}

    public function forCapa(Request $request, Capa $capa)
    {
        return $this->handle($request, $capa, 'capa');
    }

    public function forProblem(Request $request, Problem $problem)
    {
        return $this->handle($request, $problem, 'problem');
    }

    public function feedback(Request $request, AiAgentSuggestion $aiAgentSuggestion)
    {
        $validated = $request->validate([
            'feedback' => 'required|in:useful,not_useful',
            // only a "not useful" answer has a reason, and giving one is optional
            'reason' => ['nullable', Rule::in(AiAgentSuggestion::FEEDBACK_REASONS)],
        ]);

        $aiAgentSuggestion->update([
            'feedback' => $validated['feedback'],
            'feedback_reason' => $validated['feedback'] === 'not_useful' ? ($validated['reason'] ?? null) : null,
        ]);

        return response()->json(['feedback' => $aiAgentSuggestion->feedback, 'reason' => $aiAgentSuggestion->feedback_reason]);
    }

    /**
     * The user put the suggestion (maybe after editing it) into a form field. Recorded on the
     * suggestion so the agent's history shows what was actually used, and whether it was changed.
     */
    public function apply(Request $request, AiAgentSuggestion $aiAgentSuggestion)
    {
        abort_unless(
            $aiAgentSuggestion->requested_by_id === $request->user()->id || $request->user()->hasRole('Sistem Yöneticisi'),
            403,
        );

        $validated = $request->validate([
            'field' => ['required', 'string', Rule::in(AiAgentSuggestion::applicableFieldsFor($aiAgentSuggestion->suggestable_type))],
            'edited' => 'required|boolean',
        ]);

        $aiAgentSuggestion->markApplied($validated['field'], $validated['edited'], $request->user());

        return response()->json(['applied_fields' => $aiAgentSuggestion->applied_fields]);
    }

    public function streamForCapa(Request $request, Capa $capa)
    {
        return $this->handle($request, $capa, 'capa', stream: true);
    }

    public function streamForProblem(Request $request, Problem $problem)
    {
        return $this->handle($request, $problem, 'problem', stream: true);
    }

    private function handle(Request $request, Model $suggestable, string $moduleKey, bool $stream = false)
    {
        $validated = $request->validate([
            'instruction_note' => 'nullable|string|max:2000',
            'target_fields' => 'nullable|array',
            'target_fields.*' => 'string',
        ]);

        $agent = AiAgent::resolveFor($moduleKey);

        if (! $agent) {
            return response()->json(['message' => 'Tanımlı bir AI ajanı yok.'], 422);
        }

        if (! $agent->isRunnableBy($request->user())) {
            return response()->json(['message' => 'Bu AI ajanını çalıştırma yetkiniz yok. Sistem yöneticinizle görüşün.'], 403);
        }

        $arguments = [
            $agent,
            $suggestable,
            $request->user(),
            SuggestionContext::for($suggestable),
            $validated['instruction_note'] ?? null,
            $validated['target_fields'] ?? [],
        ];

        if ($stream) {
            // refused before the stream opens, like the plain endpoint refuses
            if (! $agent->provider) {
                return response()->json(['message' => 'Bu ajana bir AI servisi atanmamış.'], 422);
            }

            return AiEventStream::make(function (Closure $emit) use ($arguments) {
                $emit('status', ['state' => 'preparing']);

                foreach ($this->service->stream(...$arguments) as $event) {
                    match ($event['type']) {
                        'delta' => $emit('delta', ['text' => $event['text']]),
                        'fallback' => $emit('status', ['state' => 'fallback', 'from' => $event['from'], 'reason' => $event['reason']]),
                        default => $emit('done', [
                            'id' => $event['suggestion']->id,
                            'response_text' => $event['suggestion']->response_text,
                            'structured' => $event['suggestion']->structured_output,
                            'notice' => $event['suggestion']->toolsNotice(),
                            'sources' => $event['suggestion']->sourcesInfo(),
                            'fallback' => $event['suggestion']->fallbackInfo(),
                        ]),
                    };
                }
            });
        }

        try {
            $suggestion = $this->service->suggest(...$arguments);
        } catch (RuntimeException|AiException|RequestException|ConnectionException $e) {
            // a service's error becomes a plain sentence; its own words only for system administrators
            return response()->json(['message' => AiErrorMessage::forCurrentUser($e)], 422);
        }

        return response()->json([
            'id' => $suggestion->id,
            'response_text' => $suggestion->response_text,
            'structured' => $suggestion->structured_output,
            'notice' => $suggestion->toolsNotice(),
            'sources' => $suggestion->sourcesInfo(),
            'fallback' => $suggestion->fallbackInfo(),
        ]);
    }

    /**
     * The module's own agent if it has one active; otherwise the general
     * (module_key-less) agent, so a module nobody has configured an agent for
     * yet still gets a suggestion instead of just failing.
     */
}

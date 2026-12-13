<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\Capa;
use App\Models\Problem;
use App\Services\Ai\AiSuggestionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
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
        ]);

        $aiAgentSuggestion->update($validated);

        return response()->json(['feedback' => $aiAgentSuggestion->feedback]);
    }

    private function handle(Request $request, Model $suggestable, string $moduleKey)
    {
        $validated = $request->validate([
            'instruction_note' => 'nullable|string|max:2000',
            'target_fields' => 'nullable|array',
            'target_fields.*' => 'string',
        ]);

        $agent = AiAgent::where('module_key', $moduleKey)
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->first();

        if (! $agent) {
            return response()->json(['message' => 'Bu modül için aktif bir AI ajanı tanımlı değil.'], 422);
        }

        try {
            $suggestion = $this->service->suggest(
                $agent,
                $suggestable,
                $request->user(),
                $this->contextFor($suggestable),
                $validated['instruction_note'] ?? null,
                $validated['target_fields'] ?? [],
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'id' => $suggestion->id,
            'response_text' => $suggestion->response_text,
        ]);
    }

    private function contextFor(Model $suggestable): string
    {
        return match (true) {
            $suggestable instanceof Capa => "Başlık: {$suggestable->title}\nAçıklama: {$suggestable->description}\nMevcut Kök Neden: {$suggestable->root_cause}",
            $suggestable instanceof Problem => "Başlık: {$suggestable->title}\nAçıklama: {$suggestable->description}",
            default => '',
        };
    }
}

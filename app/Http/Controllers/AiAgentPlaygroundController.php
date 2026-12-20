<?php

namespace App\Http\Controllers;

use App\Http\Responses\AiEventStream;
use App\Models\AiAgent;
use App\Models\Capa;
use App\Models\Problem;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\PromptMasker;
use App\Services\Ai\SuggestionContext;
use Closure;
use Illuminate\Http\Request;

/**
 * The agent test area: runs an agent on a sample record (or pasted text) and shows what was sent and
 * what came back. Nothing is saved (no suggestion row, no change to the record), so trying things out
 * never shows up in a module's suggestion history.
 */
class AiAgentPlaygroundController extends Controller
{
    public function __construct(
        private readonly AiSuggestionService $service,
        private readonly PromptMasker $masker,
    ) {}

    /** Sample records the test area offers for an agent's module (none for modules that hold personal data). */
    public static function recordsFor(AiAgent $agent): array
    {
        return match ($agent->module_key) {
            'capa' => Capa::latest('id')->limit(20)->get(['id', 'code', 'title'])
                ->map(fn (Capa $capa) => ['id' => $capa->id, 'label' => trim("{$capa->code} {$capa->title}")])->all(),
            'problem' => Problem::latest('id')->limit(20)->get(['id', 'code', 'title'])
                ->map(fn (Problem $problem) => ['id' => $problem->id, 'label' => trim("{$problem->code} {$problem->title}")])->all(),
            default => [],
        };
    }

    public function run(Request $request, AiAgent $aiAgent)
    {
        $validated = $request->validate([
            'record_id' => 'nullable|integer',
            'context_text' => 'nullable|string|max:12000',
            'instruction_note' => 'nullable|string|max:2000',
            // a draft (instructions and settings) to try instead of the live ones, saved or not
            'draft' => 'nullable|array',
            'draft.system_instructions' => 'required_with:draft|string|max:20000',
            'draft.model' => 'nullable|string|max:255',
            'draft.temperature' => 'nullable|numeric|min:0|max:2',
            'draft.top_p' => 'nullable|numeric|min:0|max:1',
            'draft.max_tokens' => 'nullable|integer|min:1',
            'acknowledge_remote' => 'nullable|boolean',
        ]);

        if (! $aiAgent->provider) {
            return response()->json(['message' => 'Bu ajana bir AI servisi atanmamış.'], 422);
        }

        // text that may hold personal data must not leave for an outside service unacknowledged
        if ($aiAgent->handlesPersonalData() && ! $aiAgent->provider->runsLocally() && ! $request->boolean('acknowledge_remote')) {
            return response()->json([
                'message' => 'Bu ajan yerel olmayan bir AI servisi kullanıyor. Metnin kurum dışına çıkacağını onaylamadan test edilemez.',
                'requires_acknowledgement' => true,
            ], 422);
        }

        $context = self::contextFor($aiAgent, $validated);
        if ($context === null) {
            return response()->json(['message' => 'Test için bir örnek kayıt seçin veya bir metin yazın.'], 422);
        }

        return AiEventStream::make(function (Closure $emit) use ($aiAgent, $context, $validated) {
            $emit('status', ['state' => 'preparing']);

            foreach ($this->service->playground($aiAgent, $context, $validated['instruction_note'] ?? null, $validated['draft'] ?? null) as $event) {
                match ($event['type']) {
                    // shown masked: the screen is not the place for names, numbers and addresses
                    'prompt' => $emit('status', [
                        'state' => 'prompt',
                        'prompt' => ['system' => $this->masker->mask($event['system']), 'user' => $this->masker->mask($event['user'])],
                    ]),
                    'delta' => $emit('delta', ['text' => $event['text']]),
                    'fallback' => $emit('status', ['state' => 'fallback', 'from' => $event['from'], 'reason' => $event['reason']]),
                    default => $emit('done', collect($event)->except('type')->all()),
                };
            }
        });
    }

    /** The record's context, or the pasted text; null when neither was given. */
    public static function contextFor(AiAgent $agent, array $validated): ?string
    {
        if (! empty($validated['record_id'])) {
            $record = match ($agent->module_key) {
                'capa' => Capa::find($validated['record_id']),
                'problem' => Problem::find($validated['record_id']),
                default => null,
            };

            return $record ? SuggestionContext::for($record) : null;
        }

        return filled($validated['context_text'] ?? null) ? $validated['context_text'] : null;
    }
}

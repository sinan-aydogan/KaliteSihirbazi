<?php

namespace App\Services\Ai;

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Laravel\Ai\Ai;
use RuntimeException;

class AiSuggestionService
{
    /**
     * Run the agent against the given record's context and log the result as an AiAgentSuggestion.
     *
     * @param  array<int, string>  $targetFields  Form field keys the user asked the suggestion to target
     * @param  array<string, mixed>|null  $meta  non-sensitive context of the run, kept with the suggestion
     */
    public function suggest(
        AiAgent $agent,
        Model $suggestable,
        User $user,
        string $contextText,
        ?string $instructionNote,
        array $targetFields,
        ?array $meta = null,
    ): AiAgentSuggestion {
        $provider = $agent->provider;

        if (! $provider) {
            throw new RuntimeException('Bu ajana bir AI servisi atanmamış.');
        }

        $providerName = "ai-provider-{$provider->id}";
        $baseUrl = $provider->base_url;
        $effectiveDriver = $provider->driver;

        if (filled($baseUrl) && in_array($provider->driver, ['ollama', 'openai-compatible'], true)) {
            $baseUrl = LocalAiModelQueryService::forDriver($provider->driver, $baseUrl, $provider->api_schema);
            // api_schema overrides which API the request is actually built for (native Ollama
            // vs. OpenAI-compatible chat completions), not just the URL's "/v1" shape — a manual
            // escape hatch for when the server running there doesn't match the driver's own guess.
            $effectiveDriver = $provider->api_schema ?? $provider->driver;
        }

        Ai::build([
            'name' => $providerName,
            'driver' => $effectiveDriver,
            'key' => $provider->api_key,
            'url' => $baseUrl,
            ...($provider->extra_config ?? []),
        ]);

        $prompt = $contextText;
        if (filled($instructionNote)) {
            $prompt .= "\n\nKullanıcının ek talimatı: {$instructionNote}";
        }

        try {
            $response = (new DynamicAgent($agent->system_instructions, [], [], $agent->temperature, $agent->max_tokens, $agent->top_p))
                ->prompt($prompt, [], $providerName, $agent->model ?: $provider->default_model, 180);
        } finally {
            Ai::flushState();
        }

        return AiAgentSuggestion::create([
            'ai_agent_id' => $agent->id,
            'suggestable_type' => $suggestable->getMorphClass(),
            'suggestable_id' => $suggestable->getKey(),
            'requested_by_id' => $user->id,
            'instruction_note' => $instructionNote,
            'target_fields' => $targetFields,
            'meta' => $meta,
            'response_text' => $response->text,
            'conversation_id' => $response->conversationId,
            'prompt_tokens' => $response->usage->inputTokens,
            'completion_tokens' => $response->usage->outputTokens,
        ]);
    }
}

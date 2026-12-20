<?php

namespace App\Services\Ai;

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AiUsageEvent;
use Laravel\Ai\Exceptions\FailoverableException;
use Laravel\Ai\Exceptions\InsufficientCreditsException;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;
use Throwable;

/** Writes the usage record of every request (see AiUsageEvent). A failure to write it never breaks the request itself. */
class AiUsageLog
{
    public function __construct(private readonly AiPricing $pricing) {}

    public function success(string $kind, AiAgent $agent, AiProvider $provider, ?string $model, ?int $userId, ?int $promptTokens, ?int $completionTokens, ?int $durationMs, int $retries = 0): void
    {
        $this->write([
            'kind' => $kind, 'status' => 'success', 'prompt_tokens' => $promptTokens, 'completion_tokens' => $completionTokens,
            'duration_ms' => $durationMs, 'retries' => $retries,
            'estimated_cost' => $this->pricing->cost($provider, $model, $promptTokens, $completionTokens),
        ], $agent, $provider, $model, $userId);

        // a limit may just have been passed: the administrators are told once
        try {
            app(AiQuota::class)->afterUse($agent, $userId ?? auth()->id(), $provider);
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function failure(string $kind, AiAgent $agent, ?int $userId, Throwable $e): void
    {
        $this->write(['kind' => $kind, 'status' => 'error', 'error_reason' => $this->reason($e)], $agent, $agent->provider, $agent->model ?: $agent->provider?->default_model, $userId);
    }

    public function reason(Throwable $e): string
    {
        return match (true) {
            $e instanceof PrivacyViolationException => 'privacy',
            $e instanceof QuotaExceededException => 'quota',
            $e instanceof AgentAccessException => 'forbidden',
            $e instanceof ProviderConnectionException => 'connection',
            $e instanceof RateLimitedException => 'rate_limited',
            $e instanceof ProviderOverloadedException => 'overloaded',
            $e instanceof InsufficientCreditsException => 'credits',
            $e instanceof FailoverableException => 'unavailable',
            default => 'other',
        };
    }

    private function write(array $data, AiAgent $agent, ?AiProvider $provider, ?string $model, ?int $userId): void
    {
        try {
            AiUsageEvent::create($data + [
                'ai_agent_id' => $agent->id, 'agent_name' => $agent->name, 'module_key' => $agent->module_key,
                'ai_provider_id' => $provider?->id, 'provider_name' => $provider?->name, 'model' => $model,
                'user_id' => $userId ?? auth()->id(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}

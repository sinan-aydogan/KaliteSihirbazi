<?php

namespace App\Services\Ai\Tools;

use App\Models\AiProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Whether a model can call tools. Only a local Ollama server can say so (it lists the model's capabilities);
 * for every other service the answer is "unknown" and the run is tried, a refusal of the tools being handled when it comes.
 */
class ToolSupport
{
    /** @return bool|null true/false when the service said so, null when it cannot be told */
    public function check(AiProvider $provider, ?string $model): ?bool
    {
        if ($provider->driver !== 'ollama' || ! filled($provider->base_url) || ! filled($model)) {
            return null;
        }

        return Cache::remember("ai-tool-support:{$provider->id}:{$model}", 600, function () use ($provider, $model) {
            try {
                $response = Http::timeout(5)->post(preg_replace('#/v1/?$#', '', rtrim($provider->base_url, '/')).'/api/show', ['model' => $model]);
            } catch (Throwable) {
                return null;
            }

            $capabilities = $response->successful() ? $response->json('capabilities') : null;

            return is_array($capabilities) ? in_array('tools', $capabilities, true) : null;
        });
    }

    /** Whether a failure is the service saying it cannot do tools (so the run can go on without them). */
    public static function isRefusal(Throwable $e): bool
    {
        return (bool) preg_match('/\btools?\b.*(not support|unsupported|does not|cannot|invalid)|(not support|unsupported).*\btools?\b/i', $e->getMessage());
    }
}

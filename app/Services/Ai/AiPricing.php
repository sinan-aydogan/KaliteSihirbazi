<?php

namespace App\Services\Ai;

use App\Models\AiProvider;

/**
 * What a request cost, from the price table kept on each service (per million tokens): the model's own
 * price when one is set, else the service's. The built-in engine runs on this server and costs nothing.
 * No price known = null (unknown), which is not the same as free.
 */
class AiPricing
{
    public static function currency(): string
    {
        return (string) config('ai.pricing.currency', 'USD');
    }

    public function cost(AiProvider $provider, ?string $model, ?int $promptTokens, ?int $completionTokens): ?float
    {
        if ($provider->usesLocalEngine()) {
            return 0.0;
        }

        [$input, $output] = $this->pricesFor($provider, $model);

        if ($input === null && $output === null) {
            return null;
        }

        return round((($promptTokens ?? 0) * ($input ?? 0) + ($completionTokens ?? 0) * ($output ?? 0)) / 1_000_000, 6);
    }

    /** @return array{0: ?float, 1: ?float} price per million input / output tokens */
    public function pricesFor(AiProvider $provider, ?string $model): array
    {
        foreach ($provider->model_prices ?? [] as $entry) {
            if ($model !== null && strcasecmp((string) ($entry['model'] ?? ''), $model) === 0) {
                return [$this->number($entry['input'] ?? null), $this->number($entry['output'] ?? null)];
            }
        }

        return [$this->number($provider->price_input_per_million), $this->number($provider->price_output_per_million)];
    }

    private function number(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }
}

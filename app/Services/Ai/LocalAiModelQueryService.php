<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Lists the models a locally-hosted AI server currently has loaded, so the
 * "query models" button can offer a pick list instead of a free-text model
 * name. Ollama and LM Studio (the two most common local servers) are both
 * supported here, behind the same "local driver" form fields.
 *
 * The selected driver only picks which shape to try first: a host can be
 * entered with or without a trailing "/v1", and a user who knows the address
 * but not which of the two servers it is can still get a model list, since
 * both shapes are tried either way.
 */
class LocalAiModelQueryService
{
    /**
     * Normalizes a locally-hosted server's base URL to the shape its own
     * driver's gateway actually sends requests to (laravel/ai's OllamaGateway
     * posts to "api/..." with no "/v1"; its OpenAiCompatibleGateway posts to
     * "/v1/..."), regardless of which kind of server the address was typed
     * for — so a saved provider still works when the real suggestion/chat
     * call is made, not just when querying its model list (see models() below).
     *
     * $apiSchema overrides the shape to use regardless of $driver, for a provider
     * whose real server doesn't match what its driver would normally assume
     * (e.g. driver=ollama but the server only understands the OpenAI-compatible
     * shape, or vice versa).
     */
    public static function forDriver(string $driver, string $baseUrl, ?string $apiSchema = null): string
    {
        $schema = $apiSchema ?? $driver;

        return $schema === 'openai-compatible' ? self::withV1($baseUrl) : self::withoutV1($baseUrl);
    }

    /** @return list<string> */
    public function models(string $driver, string $baseUrl, ?string $apiKey, ?string $apiSchema = null): array
    {
        return $this->detect($driver, $baseUrl, $apiKey, $apiSchema)['models'];
    }

    /**
     * The models plus the API the host actually answered on ("ollama" or "openai-compatible").
     * That can differ from the chosen driver (LM Studio entered as "Ollama"): chat requests
     * must then be built for the detected API, or the server rejects them.
     *
     * @return array{schema: string, models: list<string>}
     */
    public function detect(string $driver, string $baseUrl, ?string $apiKey, ?string $apiSchema = null): array
    {
        $withoutV1 = self::withoutV1($baseUrl);
        $withV1 = self::withV1($baseUrl);

        // An explicit schema means "stop guessing": try only the shape the user picked.
        if ($apiSchema !== null) {
            return $apiSchema === 'openai-compatible'
                ? ['schema' => 'openai-compatible', 'models' => $this->openAiCompatibleModels($withV1, $apiKey)]
                : ['schema' => 'ollama', 'models' => $this->ollamaModels($withoutV1)];
        }

        $attempts = $driver === 'openai-compatible'
            ? ['openai-compatible' => fn () => $this->openAiCompatibleModels($withV1, $apiKey), 'ollama' => fn () => $this->ollamaModels($withoutV1)]
            : ['ollama' => fn () => $this->ollamaModels($withoutV1), 'openai-compatible' => fn () => $this->openAiCompatibleModels($withV1, $apiKey)];

        foreach ($attempts as $schema => $attempt) {
            try {
                return ['schema' => $schema, 'models' => $attempt()];
            } catch (RuntimeException) {
                // try the other shape: the server might be the other kind, or the address might need (or not need) "/v1"
            }
        }

        throw new RuntimeException('Sunucudan model listesi alınamadı. Adresi, sunucunun (Ollama veya LM Studio) çalıştığını ve en az bir model yüklü olduğunu kontrol edin.');
    }

    private static function withoutV1(string $baseUrl): string
    {
        $baseUrl = rtrim($baseUrl, '/');

        return preg_replace('#/v1$#', '', $baseUrl) ?? $baseUrl;
    }

    private static function withV1(string $baseUrl): string
    {
        $baseUrl = rtrim($baseUrl, '/');

        return str_ends_with($baseUrl, '/v1') ? $baseUrl : "{$baseUrl}/v1";
    }

    /** @return list<string> */
    private function ollamaModels(string $baseUrl): array
    {
        $response = $this->get("{$baseUrl}/api/tags");
        $models = $this->pluckNames($response->json('models'), ['name', 'model']);

        if ($models === []) {
            throw new RuntimeException('Sunucudan model listesi alınamadı. Ollama çalışıyor mu ve hiç model indirilmiş mi?');
        }

        return $models;
    }

    /** @return list<string> */
    private function openAiCompatibleModels(string $baseUrl, ?string $apiKey): array
    {
        $response = $this->get("{$baseUrl}/models", $apiKey);
        $models = $this->pluckNames($response->json('data'), ['id']);

        if ($models === []) {
            throw new RuntimeException('Sunucudan model listesi alınamadı. Sunucu (ör. LM Studio) çalışıyor mu ve hiç model yüklü mü?');
        }

        return $models;
    }

    /**
     * @param  mixed  $rows  the decoded JSON list of model entries, each expected to be an object
     * @param  list<string>  $nameKeys  keys tried in order to find each entry's model name
     * @return list<string>
     */
    private function pluckNames(mixed $rows, array $nameKeys): array
    {
        $names = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            foreach ($nameKeys as $key) {
                if (is_string($row[$key] ?? null) && $row[$key] !== '') {
                    $names[] = $row[$key];
                    break;
                }
            }
        }

        return $names;
    }

    private function get(string $url, ?string $apiKey = null): Response
    {
        try {
            $response = Http::timeout(5)
                ->when($apiKey, fn ($http) => $http->withToken($apiKey))
                ->get($url);
        } catch (Throwable) {
            throw new RuntimeException("Sunucuya bağlanılamadı: {$url}. Adresi ve sunucunun çalıştığını kontrol edin.");
        }

        if ($response->failed()) {
            throw new RuntimeException("Sunucu hata döndürdü ({$response->status()}): {$url}");
        }

        return $response;
    }
}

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
 */
class LocalAiModelQueryService
{
    /** @return list<string> */
    public function models(string $driver, string $baseUrl, ?string $apiKey): array
    {
        $baseUrl = rtrim($baseUrl, '/');

        return match ($driver) {
            'ollama' => $this->ollamaModels($baseUrl),
            'openai-compatible' => $this->openAiCompatibleModels($baseUrl, $apiKey),
            default => throw new RuntimeException('Bu sağlayıcı için model sorgulama desteklenmiyor.'),
        };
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

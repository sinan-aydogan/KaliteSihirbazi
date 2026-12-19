<?php

namespace App\Services\Ai;

use App\Models\AiProvider;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Psr\Http\Message\StreamInterface;
use RuntimeException;
use Throwable;

/**
 * Lists, downloads and removes models on the Ollama server an AiProvider
 * points at, through Ollama's own HTTP API (/api/tags, /api/pull, /api/delete).
 *
 * A download takes minutes, so it never runs inside a web request: pull()
 * is called by the "ai:pull-model" command in a detached process, which
 * writes its progress to the cache for the settings page to poll.
 */
class OllamaModelManager
{
    /** A "pulling" state not refreshed for this long means its process died. */
    private const STALE_AFTER_SECONDS = 120;

    private const STATE_TTL_SECONDS = 86400;

    public static function supports(AiProvider $provider): bool
    {
        return $provider->driver === 'ollama' && $provider->api_schema !== 'openai-compatible' && filled($provider->base_url);
    }

    /** @return list<array{name: string, size: int, parameters: ?string, quantization: ?string}> */
    public function installed(AiProvider $provider): array
    {
        $response = $this->request($provider, 10)->get('api/tags');
        if ($response->failed()) {
            throw new RuntimeException("Ollama sunucusu hata döndürdü ({$response->status()}).");
        }

        $models = [];
        foreach ((array) $response->json('models') as $model) {
            if (is_array($model) && is_string($model['name'] ?? null)) {
                $models[] = [
                    'name' => $model['name'],
                    'size' => (int) ($model['size'] ?? 0),
                    'parameters' => $model['details']['parameter_size'] ?? null,
                    'quantization' => $model['details']['quantization_level'] ?? null,
                ];
            }
        }
        usort($models, fn (array $a, array $b) => strcmp($a['name'], $b['name']));

        return $models;
    }

    public function delete(AiProvider $provider, string $model): void
    {
        $response = $this->request($provider, 30)->send('DELETE', 'api/delete', ['json' => ['model' => $model]]);
        if ($response->failed()) {
            throw new RuntimeException($response->json('error') ?? "Model silinemedi ({$response->status()}).");
        }
    }

    /**
     * Downloads $model, keeping the progress in the cache. Blocks until the
     * download ends; the final state is "done" or "failed" (with a message).
     */
    public function pull(AiProvider $provider, string $model): void
    {
        $this->remember($provider, $model);
        $this->putState($provider, $model, ['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'Başlatılıyor']);

        try {
            $response = $this->request($provider, 0)->withOptions(['stream' => true])->post('api/pull', ['model' => $model, 'stream' => true]);
            if ($response->failed()) {
                throw new RuntimeException($response->json('error') ?? "Ollama sunucusu hata döndürdü ({$response->status()}).");
            }

            $this->consume($provider, $model, $response->toPsrResponse()->getBody());
        } catch (Throwable $e) {
            $this->putState($provider, $model, ['status' => 'failed', 'message' => $e instanceof RuntimeException ? $e->getMessage() : 'Ollama sunucusuna bağlanılamadı.']);
        }
    }

    /**
     * Current download state of every model recently requested on this provider.
     *
     * @return array<string, array{status: string, completed: int, total: int, message: ?string}>
     */
    public function states(AiProvider $provider): array
    {
        $states = [];
        foreach ((array) Cache::get($this->indexKey($provider), []) as $model) {
            $state = Cache::get($this->stateKey($provider, $model));
            if (! is_array($state)) {
                continue;
            }
            if ($state['status'] === 'pulling' && now()->timestamp - ($state['updated_at'] ?? 0) > self::STALE_AFTER_SECONDS) {
                $state = ['status' => 'failed', 'message' => 'İndirme işlemi yanıt vermiyor; yeniden deneyin.'];
            }
            $states[$model] = ['status' => $state['status'], 'completed' => (int) ($state['completed'] ?? 0), 'total' => (int) ($state['total'] ?? 0), 'message' => $state['message'] ?? null];
        }

        return $states;
    }

    public function isPulling(AiProvider $provider, string $model): bool
    {
        return ($this->states($provider)[$model]['status'] ?? null) === 'pulling';
    }

    /** Marks the download as queued, so a second click is refused before the process has started. */
    public function markQueued(AiProvider $provider, string $model): void
    {
        $this->remember($provider, $model);
        $this->putState($provider, $model, ['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'Sırada']);
    }

    private function consume(AiProvider $provider, string $model, StreamInterface $body): void
    {
        $layers = [];
        $buffer = '';
        $lastWrite = 0.0;

        while (! $body->eof()) {
            $buffer .= $body->read(8192);
            while (($newline = strpos($buffer, "\n")) !== false) {
                $line = trim(substr($buffer, 0, $newline));
                $buffer = substr($buffer, $newline + 1);
                if ($line === '') {
                    continue;
                }
                $event = json_decode($line, true);
                if (! is_array($event)) {
                    continue;
                }
                if (isset($event['error'])) {
                    throw new RuntimeException((string) $event['error']);
                }
                if (isset($event['digest'], $event['total'])) {
                    $layers[$event['digest']] = ['total' => (int) $event['total'], 'completed' => (int) ($event['completed'] ?? 0)];
                }
                if (($event['status'] ?? null) === 'success') {
                    $total = array_sum(array_column($layers, 'total'));
                    $this->putState($provider, $model, ['status' => 'done', 'completed' => $total, 'total' => $total, 'message' => null]);

                    return;
                }
                if (microtime(true) - $lastWrite >= 1.0) {
                    $lastWrite = microtime(true);
                    $this->putState($provider, $model, [
                        'status' => 'pulling',
                        'completed' => array_sum(array_column($layers, 'completed')),
                        'total' => array_sum(array_column($layers, 'total')),
                        'message' => (string) ($event['status'] ?? ''),
                    ]);
                }
            }
        }

        throw new RuntimeException('İndirme tamamlanmadan bağlantı kesildi.');
    }

    private function request(AiProvider $provider, int $timeout): PendingRequest
    {
        if (! self::supports($provider)) {
            throw new RuntimeException('Bu servis bir Ollama sunucusu değil.');
        }

        $baseUrl = LocalAiModelQueryService::forDriver('ollama', (string) $provider->base_url).'/';

        return Http::baseUrl($baseUrl)->timeout($timeout)->connectTimeout(5)
            ->when(filled($provider->api_key), fn (PendingRequest $http) => $http->withToken((string) $provider->api_key));
    }

    /** @param  array<string, mixed>  $state */
    private function putState(AiProvider $provider, string $model, array $state): void
    {
        Cache::put($this->stateKey($provider, $model), [...$state, 'updated_at' => now()->timestamp], self::STATE_TTL_SECONDS);
    }

    private function remember(AiProvider $provider, string $model): void
    {
        $models = array_values(array_unique([...(array) Cache::get($this->indexKey($provider), []), $model]));
        Cache::put($this->indexKey($provider), $models, self::STATE_TTL_SECONDS);
    }

    private function indexKey(AiProvider $provider): string
    {
        return "ollama-pulls:{$provider->id}";
    }

    private function stateKey(AiProvider $provider, string $model): string
    {
        return "ollama-pull:{$provider->id}:".sha1($model);
    }
}

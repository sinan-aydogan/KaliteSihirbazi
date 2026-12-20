<?php

namespace App\Services\Ai;

use App\Models\AiProvider;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelStore;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * "Bağlantıyı test et": is an AI service reachable, does it accept our credentials, and does it
 * have the model an agent will ask for? Each of the three is reported on its own so the message
 * can say what to fix. The last result is remembered for a while (config ai.health.cache_ttl) so
 * lists and agent cards can show a status light without calling every service on every page view.
 *
 * Status: ok (green), warn (amber: works but slow, or the model is not in the service's list),
 * down (red: unreachable, refused, or nothing to run), unknown (grey: never tested, or a
 * service type this check does not know how to talk to).
 */
class ProviderHealthCheck
{
    public const OK = 'ok';

    public const WARN = 'warn';

    public const DOWN = 'down';

    public const UNKNOWN = 'unknown';

    /**
     * Hosted services that can list their models: URL of that list, and how to present the key.
     * The key is only ever sent to the service it belongs to.
     *
     * @var array<string, array{url: string, auth: string}>
     */
    private const HOSTED = [
        'openai' => ['url' => 'https://api.openai.com/v1/models', 'auth' => 'bearer'],
        'anthropic' => ['url' => 'https://api.anthropic.com/v1/models', 'auth' => 'anthropic'],
        'gemini' => ['url' => 'https://generativelanguage.googleapis.com/v1beta/models', 'auth' => 'google'],
        'groq' => ['url' => 'https://api.groq.com/openai/v1/models', 'auth' => 'bearer'],
        'mistral' => ['url' => 'https://api.mistral.ai/v1/models', 'auth' => 'bearer'],
        'deepseek' => ['url' => 'https://api.deepseek.com/models', 'auth' => 'bearer'],
        'xai' => ['url' => 'https://api.x.ai/v1/models', 'auth' => 'bearer'],
    ];

    public function __construct(private readonly LlamaEngine $engine, private readonly LocalModelStore $models) {}

    /** Runs the check now and remembers the result. */
    public function check(AiProvider $provider): array
    {
        try {
            $result = match (true) {
                $provider->usesLocalEngine() => $this->checkLocalEngine($provider),
                in_array($provider->driver, ['ollama', 'openai-compatible'], true) => $this->checkSelfHosted($provider),
                isset(self::HOSTED[$provider->driver]) => $this->checkHosted($provider),
                default => $this->result(self::UNKNOWN, null, 'Bu servis türü için otomatik kontrol yok.', []),
            };
        } catch (Throwable $e) {
            report($e);
            $result = $this->result(self::DOWN, null, 'Kontrol sırasında beklenmeyen bir hata oluştu.', []);
        }

        Cache::put(self::cacheKey($provider), $result, (int) config('ai.health.cache_ttl'));

        return $result;
    }

    /** The last remembered result, or null when the service was not tested lately. */
    public function cached(AiProvider $provider): ?array
    {
        return Cache::get(self::cacheKey($provider));
    }

    public function forget(AiProvider $provider): void
    {
        Cache::forget(self::cacheKey($provider));
    }

    private static function cacheKey(AiProvider $provider): string
    {
        return "ai-provider-health:{$provider->id}";
    }

    /** The built-in engine: nothing to reach over the network, so look at what it needs to run. */
    private function checkLocalEngine(AiProvider $provider): array
    {
        $engine = $this->engine->status();
        $installed = $this->models->ids();
        $wanted = $provider->default_model;

        $checks = [
            $this->step('engine', $engine['installed'], $engine['installed']
                ? ($engine['running'] ? "Motor çalışıyor ({$engine['model']})." : 'Motor kurulu; ilk istekte otomatik başlar.')
                : ($engine['supported'] ? 'Motor kurulu değil: "Yerel Modelleri Yönet" bölümünden kurun.' : 'Bu platformda motor otomatik kurulamıyor; LOCAL_AI_BINARY ile yolunu verin.')),
        ];

        $modelOk = $installed !== [] && (blank($wanted) || in_array($wanted, $installed, true));
        $checks[] = $this->step('model', $modelOk, match (true) {
            $installed === [] => 'İndirilmiş model yok.',
            blank($wanted) => count($installed).' model indirilmiş.',
            $modelOk => "Model hazır: {$wanted}",
            default => "Model indirilmemiş: {$wanted}",
        });

        $ok = $engine['installed'] && $modelOk;

        return $this->result($ok ? self::OK : self::DOWN, null, $ok ? 'Yerel servis çalıştırılmaya hazır.' : collect($checks)->firstWhere('ok', false)['message'], $checks);
    }

    /** Ollama, LM Studio and other servers on a machine the organization runs. */
    private function checkSelfHosted(AiProvider $provider): array
    {
        $base = rtrim((string) $provider->base_url, '/');
        if ($base === '') {
            return $this->result(self::DOWN, null, 'Sunucu adresi girilmemiş.', [$this->step('connection', false, 'Sunucu adresi girilmemiş.')]);
        }

        $withoutV1 = preg_replace('#/v1$#', '', $base) ?? $base;
        $withV1 = str_ends_with($base, '/v1') ? $base : "{$base}/v1";
        $schema = $provider->api_schema ?? $provider->driver;

        $ollama = ['url' => "{$withoutV1}/api/tags", 'names' => fn (Response $r) => $this->names($r->json('models'), ['name', 'model'])];
        $openAi = ['url' => "{$withV1}/models", 'names' => fn (Response $r) => $this->names($r->json('data'), ['id'])];

        // an explicit API shape stops the guessing; otherwise the other shape is the fallback (LM Studio entered as "Ollama")
        $attempts = $provider->api_schema !== null
            ? [$schema === 'openai-compatible' ? $openAi : $ollama]
            : ($schema === 'openai-compatible' ? [$openAi, $ollama] : [$ollama, $openAi]);

        $last = null;
        foreach ($attempts as $attempt) {
            $last = $this->listModels($attempt['url'], $attempt['names'], fn (PendingRequest $http) => filled($provider->api_key) ? $http->withToken($provider->api_key) : $http);
            // only "no such address" is worth trying the other shape for; refused / down / auth stay as they are
            if ($last['http'] !== 404) {
                break;
            }
        }

        return $this->assess($provider, $last, strict: true);
    }

    /** OpenAI, Anthropic, Gemini ...: reachable with this key, and is the model in the list? */
    private function checkHosted(AiProvider $provider): array
    {
        if (blank($provider->api_key)) {
            return $this->result(self::DOWN, null, 'API anahtarı girilmemiş.', [
                $this->step('connection', null, 'Anahtar olmadan denenmedi.'),
                $this->step('auth', false, 'API anahtarı girilmemiş.'),
            ]);
        }

        $spec = self::HOSTED[$provider->driver];
        $apply = fn (PendingRequest $http) => match ($spec['auth']) {
            'anthropic' => $http->withHeaders(['x-api-key' => $provider->api_key, 'anthropic-version' => '2023-06-01']),
            'google' => $http->withHeaders(['x-goog-api-key' => $provider->api_key]),
            default => $http->withToken($provider->api_key),
        };

        $names = fn (Response $r) => $this->names($r->json('data') ?? $r->json('models'), ['id', 'name']);

        return $this->assess($provider, $this->listModels($spec['url'], $names, $apply), strict: false);
    }

    /**
     * @param  callable(Response): list<string>  $names
     * @param  callable(PendingRequest): PendingRequest  $prepare
     * @return array{reached: bool, http: ?int, ms: ?int, models: list<string>, error: ?string}
     */
    private function listModels(string $url, callable $names, callable $prepare): array
    {
        $started = microtime(true);

        try {
            $response = $prepare(Http::timeout((int) config('ai.health.timeout'))->connectTimeout(3)->acceptJson())->get($url);
        } catch (ConnectionException $e) {
            return ['reached' => false, 'http' => null, 'ms' => null, 'models' => [], 'error' => 'Sunucuya bağlanılamadı veya yanıt vermedi (zaman aşımı).'];
        }

        $ms = (int) round((microtime(true) - $started) * 1000);
        $models = $response->successful() ? array_map(fn (string $name) => preg_replace('#^models/#', '', $name), $names($response)) : [];

        return ['reached' => true, 'http' => $response->status(), 'ms' => $ms, 'models' => $models, 'error' => null];
    }

    /**
     * Turns what a model-list request showed into the three checks and one status.
     *
     * @param  array{reached: bool, http: ?int, ms: ?int, models: list<string>, error: ?string}  $probe
     * @param  bool  $strict  a self-hosted server lists exactly what it can run; a hosted list may be partial
     */
    private function assess(AiProvider $provider, array $probe, bool $strict): array
    {
        if (! $probe['reached']) {
            return $this->result(self::DOWN, null, $probe['error'], [
                $this->step('connection', false, $probe['error']),
                $this->step('auth', null, 'Bağlantı kurulamadığı için denenmedi.'),
                $this->step('model', null, 'Bağlantı kurulamadığı için denenmedi.'),
            ]);
        }

        $ms = $probe['ms'];
        $connection = $this->step('connection', true, "Sunucu yanıt verdi ({$ms} ms).");

        if (in_array($probe['http'], [401, 403], true)) {
            return $this->result(self::DOWN, $ms, 'Kimlik doğrulaması reddedildi: API anahtarını kontrol edin.', [
                $connection,
                $this->step('auth', false, 'Kimlik doğrulaması reddedildi: API anahtarını kontrol edin.'),
                $this->step('model', null, 'Kimlik doğrulanamadığı için denenmedi.'),
            ]);
        }

        if ($probe['http'] >= 400) {
            $message = $probe['http'] === 404
                ? 'Sunucu bu adreste model listesini vermiyor: adresi ve API türünü kontrol edin.'
                : "Sunucu hata döndürdü ({$probe['http']}).";

            return $this->result(self::DOWN, $ms, $message, [$connection, $this->step('auth', null, 'Doğrulanamadı.'), $this->step('model', false, $message)]);
        }

        $checks = [$connection, $this->step('auth', true, 'Kimlik doğrulaması kabul edildi.')];

        $wanted = $provider->default_model;
        $models = $probe['models'];
        $found = filled($wanted) && collect($models)->contains(fn (string $name) => $name === $wanted || $name === "{$wanted}:latest" || str_starts_with($name, "{$wanted}:"));

        $noModels = $strict && $models === [];

        if ($noModels) {
            $checks[] = $this->step('model', false, 'Sunucuda yüklü model yok.');
        } elseif (blank($wanted)) {
            $checks[] = $this->step('model', null, 'Servis için varsayılan model tanımlı değil (ajanlar kendi modelini seçebilir).');
        } elseif ($found) {
            $checks[] = $this->step('model', true, "Model bulundu: {$wanted}");
        } else {
            $checks[] = $this->step('model', $strict ? false : null, $strict
                ? "Model sunucuda yüklü değil: {$wanted}"
                : "Model servisin listesinde görünmüyor: {$wanted} (liste eksik olabilir).");
        }

        $modelProblem = $noModels || collect($checks)->contains(fn (array $c) => $c['key'] === 'model' && $c['ok'] !== true && filled($wanted));
        $slow = $ms > (int) config('ai.health.slow_ms');

        $status = ($slow || $modelProblem) ? self::WARN : self::OK;
        $summary = match (true) {
            $noModels => 'Sunucu çalışıyor ama yüklü model yok.',
            $modelProblem => collect($checks)->firstWhere('key', 'model')['message'],
            $slow => "Servis çalışıyor ama yavaş yanıt veriyor ({$ms} ms).",
            default => "Servis hazır ({$ms} ms).",
        };

        return $this->result($status, $ms, $summary, $checks);
    }

    /**
     * @param  list<string>  $keys
     * @return list<string>
     */
    private function names(mixed $rows, array $keys): array
    {
        $names = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            foreach ($keys as $key) {
                if (is_array($row) && is_string($row[$key] ?? null) && $row[$key] !== '') {
                    $names[] = $row[$key];
                    break;
                }
            }
        }

        return $names;
    }

    private function step(string $key, ?bool $ok, string $message): array
    {
        return ['key' => $key, 'ok' => $ok, 'message' => $message];
    }

    private function result(string $status, ?int $latencyMs, string $message, array $checks): array
    {
        return [
            'status' => $status,
            'latency_ms' => $latencyMs,
            'message' => $message,
            'checks' => $checks,
            'checked_at' => now()->toIso8601String(),
        ];
    }
}

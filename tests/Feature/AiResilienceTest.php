<?php

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\Capa;
use App\Models\User;
use App\Services\Ai\AiErrorMessage;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\ServiceUnavailableException;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Ai\Exceptions\InsufficientCreditsException;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;
use Spatie\Permission\Models\Role;

function resilientAgent(?int $limit = null): AiAgent
{
    $provider = AiProvider::create(['name' => 'Servis', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1:8b', 'rate_limit_per_minute' => $limit]);

    return AiAgent::create([
        'code' => 'resilient', 'name' => 'Dayanıklı Ajan', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
}

beforeEach(function () {
    AiAgent::withTrashed()->forceDelete();
    config(['ai.resilience.retry_base_ms' => 0, 'ai.resilience.retries' => 2, 'ai.resilience.rate_limit_per_minute' => 0]);
    $this->user = User::factory()->create();
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->user->id, 'responsible_id' => $this->user->id, 'due_date' => now()->addWeek(),
    ]);
});

/** Answers with the given statuses in turn, then with the last one for the rest. */
function sequence(array $statuses, string $answer = 'Öneri metni'): void
{
    Http::swap(new Factory);
    $seq = Http::sequence();
    foreach ($statuses as $status) {
        $status === 200
            ? $seq->push(['message' => ['content' => $answer], 'model' => 'llama3.1:8b'], 200)
            : $seq->push('hata', $status);
    }
    Http::fake(['localhost:11434/api/chat' => $seq]);
}

test('a temporary failure is tried again on the same service and the answer is stored with the number of tries', function () {
    $agent = resilientAgent();
    sequence([503, 429, 200]);

    $suggestion = app(AiSuggestionService::class)->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);

    expect($suggestion->response_text)->toBe('Öneri metni')
        ->and($suggestion->meta['retries'])->toBe(2);
    Http::assertSentCount(3);
});

test('the number of tries is limited by the setting', function () {
    $agent = resilientAgent();
    config(['ai.resilience.retries' => 1]);
    sequence([503, 503, 200]);

    expect(fn () => app(AiSuggestionService::class)->suggest($agent, $this->capa, $this->user, 'bağlam', null, []))
        ->toThrow(ProviderOverloadedException::class);
    Http::assertSentCount(2);
    expect(AiAgentSuggestion::count())->toBe(0);
});

test('a failure that will not pass by itself is not repeated', function () {
    $agent = resilientAgent();
    sequence([402, 200]);

    expect(fn () => app(AiSuggestionService::class)->suggest($agent, $this->capa, $this->user, 'bağlam', null, []))
        ->toThrow(InsufficientCreditsException::class);
    Http::assertSentCount(1);
});

test('after the tries are used up the backup service takes over', function () {
    $agent = resilientAgent();
    $backup = AiProvider::create(['name' => 'Yedek', 'driver' => 'ollama', 'base_url' => 'http://localhost:11435', 'default_model' => 'qwen']);
    $agent->update(['fallbacks' => [['ai_provider_id' => $backup->id, 'model' => 'qwen']]]);

    Http::swap(new Factory);
    Http::fake([
        'localhost:11434/*' => Http::response('yoğun', 503),
        'localhost:11435/*' => Http::response(['message' => ['content' => 'Yedekten'], 'model' => 'qwen'], 200),
    ]);

    $suggestion = app(AiSuggestionService::class)->suggest($agent->fresh(), $this->capa, $this->user, 'bağlam', null, []);

    expect($suggestion->response_text)->toBe('Yedekten')->and($suggestion->meta['failovers'][0]['reason'])->toBe('overloaded');
    Http::assertSentCount(4); // 3 on the first service (1 + 2 tries), 1 on the backup
});

test('the streamed answer is also tried again while nothing has been written', function () {
    $agent = resilientAgent();
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::sequence()
        ->push('yoğun', 503)
        ->push(json_encode(['message' => ['content' => 'Akış'], 'done' => false])."\n".json_encode(['done' => true, 'model' => 'llama3.1:8b'])."\n", 200)]);

    $events = iterator_to_array(app(AiSuggestionService::class)->stream($agent, $this->capa, $this->user, 'bağlam', null, []), false);
    $done = collect($events)->firstWhere('type', 'done');

    expect($done['suggestion']->response_text)->toBe('Akış')->and($done['suggestion']->meta['retries'])->toBe(1);
});

test('a service over its per minute limit makes the request wait and then count as unavailable', function () {
    $agent = resilientAgent(limit: 1);
    RateLimiter::clear("ai-rate:{$agent->ai_provider_id}");
    sequence([200]);
    $service = app(AiSuggestionService::class);

    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);

    $service->waitForEngine(1);
    expect(fn () => $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []))
        ->toThrow(ServiceUnavailableException::class, 'dakikalık istek sınırı');
    // only the first request reached the service
    Http::assertSentCount(1);
});

test('the default limit applies to a service without its own, and a request that waits shows it is alive', function () {
    $agent = resilientAgent();
    config(['ai.resilience.rate_limit_per_minute' => 1]);
    RateLimiter::clear("ai-rate:{$agent->ai_provider_id}");
    sequence([200]);
    $service = app(AiSuggestionService::class);
    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);

    $beats = 0;
    $service->waitForEngine(1, function () use (&$beats) {
        $beats++;
    });
    try {
        $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);
    } catch (ServiceUnavailableException) {
    }

    expect($beats)->toBeGreaterThan(0);
});

test('people get a plain sentence for a service error, never its own text', function () {
    $raw = 'connect ECONNREFUSED 10.0.0.7:11434 key=sk-secret';
    $response = new Illuminate\Http\Client\Response(new Response(500));

    foreach ([
        new ProviderConnectionException($raw),
        new RateLimitedException($raw),
        new ProviderOverloadedException($raw),
        new InsufficientCreditsException($raw),
        new ConnectionException($raw),
        new RequestException($response),
        new ServiceUnavailableException($raw),
    ] as $e) {
        expect(AiErrorMessage::friendly($e))->not->toContain('10.0.0.7')->not->toContain('sk-secret')->not->toBeEmpty()
            ->and(AiErrorMessage::detail($e))->not->toBeNull();
    }

    // our own sentences pass through as written
    expect(AiErrorMessage::friendly(new RuntimeException('Bu ajana bir AI servisi atanmamış.')))->toBe('Bu ajana bir AI servisi atanmamış.')
        ->and(AiErrorMessage::detail(new RuntimeException('Bu ajana bir AI servisi atanmamış.')))->toBeNull()
        ->and(AiErrorMessage::friendly(new ServiceUnavailableException('Yerel motor meşgul.', safe: true)))->toBe('Yerel motor meşgul.');
});

test('a failing service shows ordinary users the plain sentence and system administrators the service words too', function () {
    $agent = resilientAgent();
    config(['ai.resilience.retries' => 0]);
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response('model sunucu-ic-ayrinti', 503)]);
    $url = route('capa.ai-suggestion', $this->capa);
    $this->actingAs($this->user);

    $plain = $this->postJson($url)->assertStatus(422)->json('message');
    expect($plain)->toContain('çok yoğun')->not->toContain('sunucu-ic-ayrinti');

    $admin = User::factory()->create();
    $admin->assignRole(Role::firstOrCreate(['name' => 'Sistem Yöneticisi', 'guard_name' => 'web']));
    $this->actingAs($admin)->postJson($url)->assertStatus(422)->assertJsonPath('message', fn ($m) => str_contains($m, 'çok yoğun') && str_contains($m, 'Ayrıntı'));
});

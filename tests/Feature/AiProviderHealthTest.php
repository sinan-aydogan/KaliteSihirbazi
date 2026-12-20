<?php

use App\Models\AiProvider;
use App\Models\User;
use App\Services\Ai\ProviderHealthCheck;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true, 'ai.health.slow_ms' => 60000]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->employee = User::factory()->create();
    $this->employee->assignRole(RoleTemplates::defaultEmployeeRole());
});

function healthOf(AiProvider $provider): array
{
    return test()->actingAs(test()->admin)->postJson(route('ai-provider.health', $provider))->assertOk()->json();
}

function checkOf(array $health, string $key): array
{
    return collect($health['checks'])->firstWhere('key', $key);
}

test('an Ollama server that is up with the wanted model is ok, with its latency', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => [['name' => 'llama3.1:8b'], ['name' => 'qwen2.5:7b']]])]);
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1:8b']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('ok')
        ->and($health['latency_ms'])->toBeInt()
        ->and(checkOf($health, 'connection')['ok'])->toBeTrue()
        ->and(checkOf($health, 'auth')['ok'])->toBeTrue()
        ->and(checkOf($health, 'model')['ok'])->toBeTrue()
        ->and($health['checked_at'])->not->toBeEmpty();
});

test('a model the server does not have is a warning that names the model', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => [['name' => 'qwen2.5:7b']]])]);
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1:8b']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('warn')
        ->and($health['message'])->toContain('llama3.1:8b')
        ->and(checkOf($health, 'connection')['ok'])->toBeTrue()
        ->and(checkOf($health, 'model')['ok'])->toBeFalse();
});

test('a model given without its tag matches the tagged one', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => [['name' => 'llama3.1:latest']]])]);
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1']);

    expect(healthOf($provider)['status'])->toBe('ok');
});

test('a server with no model at all is a warning', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => []])]);
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('warn')->and($health['message'])->toContain('yüklü model yok');
});

test('a server that cannot be reached is down, and the other checks say they were not tried', function () {
    Http::fake(fn () => throw new ConnectionException('refused'));
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1:8b']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('down')
        ->and($health['latency_ms'])->toBeNull()
        ->and(checkOf($health, 'connection')['ok'])->toBeFalse()
        ->and(checkOf($health, 'auth')['ok'])->toBeNull()
        ->and(checkOf($health, 'model')['ok'])->toBeNull();
});

test('a refused key is reported as an authentication problem, not as a dead server', function () {
    Http::fake(['api.example.com/v1/models' => Http::response(['error' => 'bad key'], 401)]);
    $provider = AiProvider::create(['name' => 'Uzak', 'driver' => 'openai-compatible', 'base_url' => 'https://api.example.com/v1', 'api_key' => 'sk-wrong', 'default_model' => 'm']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('down')
        ->and(checkOf($health, 'connection')['ok'])->toBeTrue()
        ->and(checkOf($health, 'auth')['ok'])->toBeFalse()
        ->and($health['message'])->toContain('API anahtarını');
    Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer sk-wrong'));
});

test('LM Studio entered as an Ollama service is still recognised', function () {
    Http::fake([
        'localhost:1234/api/tags' => Http::response('Unexpected endpoint', 404),
        'localhost:1234/v1/models' => Http::response(['data' => [['id' => 'llama-3.2-3b']]]),
    ]);
    $provider = AiProvider::create(['name' => 'LM Studio', 'driver' => 'ollama', 'base_url' => 'http://localhost:1234', 'default_model' => 'llama-3.2-3b']);

    expect(healthOf($provider)['status'])->toBe('ok');
});

test('an explicit API shape is not second-guessed', function () {
    Http::fake([
        'localhost:1234/api/tags' => Http::response('nope', 404),
        'localhost:1234/v1/models' => Http::response(['data' => [['id' => 'm']]]),
    ]);
    $provider = AiProvider::create(['name' => 'X', 'driver' => 'ollama', 'api_schema' => 'ollama', 'base_url' => 'http://localhost:1234']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('down')->and($health['message'])->toContain('model listesini vermiyor');
    Http::assertNotSent(fn ($request) => str_contains($request->url(), '/v1/models'));
});

test('a slow answer turns the light amber even though everything works', function () {
    config(['ai.health.slow_ms' => -1]);
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => [['name' => 'm']]])]);
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('warn')->and($health['message'])->toContain('yavaş');
});

test('a hosted service is checked with its own key, and a model missing from a partial list is only a note', function () {
    Http::fake(['api.openai.com/v1/models' => Http::response(['data' => [['id' => 'gpt-5-mini']]])]);
    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test', 'default_model' => 'gpt-5']);

    $health = healthOf($provider);

    // gpt-5 is not in this (short) list, which a hosted service may well truncate: warn, never "down"
    expect($health['status'])->toBe('warn')
        ->and(checkOf($health, 'auth')['ok'])->toBeTrue()
        ->and(checkOf($health, 'model')['ok'])->toBeNull();
    Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer sk-test'));
});

test('a hosted service without a key is down and nothing is sent', function () {
    Http::fake();
    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'default_model' => 'gpt-5']);

    $health = healthOf($provider);

    expect($health['status'])->toBe('down')->and($health['message'])->toContain('API anahtarı');
    Http::assertNothingSent();
});

test('Anthropic and Gemini get their keys in the headers those services expect', function () {
    Http::fake([
        'api.anthropic.com/v1/models' => Http::response(['data' => [['id' => 'claude-sonnet-5-5']]]),
        'generativelanguage.googleapis.com/*' => Http::response(['models' => [['name' => 'models/gemini-2.5-flash']]]),
    ]);
    $anthropic = AiProvider::create(['name' => 'A', 'driver' => 'anthropic', 'api_key' => 'ak', 'default_model' => 'claude-sonnet-5-5']);
    $gemini = AiProvider::create(['name' => 'G', 'driver' => 'gemini', 'api_key' => 'gk', 'default_model' => 'gemini-2.5-flash']);

    expect(healthOf($anthropic)['status'])->toBe('ok')->and(healthOf($gemini)['status'])->toBe('ok');
    Http::assertSent(fn ($request) => str_contains($request->url(), 'anthropic') && $request->hasHeader('x-api-key', 'ak') && $request->hasHeader('anthropic-version'));
    Http::assertSent(fn ($request) => str_contains($request->url(), 'googleapis') && $request->hasHeader('x-goog-api-key', 'gk') && ! str_contains($request->url(), 'gk'));
});

test('a service type the check cannot talk to is reported as unknown, not as a failure', function () {
    Http::fake();
    $provider = AiProvider::create(['name' => 'Cohere', 'driver' => 'cohere', 'api_key' => 'k']);

    expect(healthOf($provider)['status'])->toBe('unknown');
    Http::assertNothingSent();
});

test('the built-in service is down until the engine and a model are there', function () {
    $root = sys_get_temp_dir().'/ks-health-'.bin2hex(random_bytes(4));
    config(['ai.local.models_path' => $root.'/models', 'ai.local.engine_path' => $root.'/engine', 'ai.local.binary' => null]);
    Http::fake();
    $provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'local', 'default_model' => 'Qwen3-8B-Q4_K_M']);

    $notInstalled = healthOf($provider);
    expect($notInstalled['status'])->toBe('down')
        ->and(checkOf($notInstalled, 'engine')['ok'])->toBeFalse()
        ->and($notInstalled['latency_ms'])->toBeNull();

    // an engine binary and the wanted model on disk: ready (no network involved)
    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    is_dir($root.'/models') || mkdir($root.'/models', 0775, true);
    file_put_contents($root.'/models/Qwen3-8B-Q4_K_M.gguf', 'GGUF'.str_repeat('x', 20));

    $ready = healthOf($provider);
    expect($ready['status'])->toBe('ok')->and(checkOf($ready, 'model')['message'])->toContain('Qwen3-8B-Q4_K_M');

    // a different model wanted than the one downloaded
    $provider->update(['default_model' => 'Llama-3.2-3B-Instruct-Q4_K_M']);
    $missing = healthOf($provider->fresh());
    expect($missing['status'])->toBe('down')->and($missing['message'])->toContain('Llama-3.2-3B-Instruct-Q4_K_M');

    Http::assertNothingSent();
    File::deleteDirectory($root);
});

test('the last result is remembered for the lists, and editing the service forgets it', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => [['name' => 'm']]])]);
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm']);

    $this->actingAs($this->admin)->get(route('ai-provider.index'))
        ->assertInertia(fn ($page) => $page->where("health.{$provider->id}", null));

    healthOf($provider);

    $this->actingAs($this->admin)->get(route('ai-provider.index'))
        ->assertInertia(fn ($page) => $page->where("health.{$provider->id}.status", 'ok'));
    $this->actingAs($this->admin)->get(route('ai-agent.index'))
        ->assertInertia(fn ($page) => $page->where('aiProviders', fn ($providers) => collect($providers)->firstWhere('id', $provider->id)['health']['status'] === 'ok'));

    $this->actingAs($this->admin)->put(route('ai-provider.update', $provider), [
        'name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'baska', 'is_active' => true,
    ])->assertSessionHasNoErrors();

    expect(app(ProviderHealthCheck::class)->cached($provider->fresh()))->toBeNull();
});

test('only someone who may edit AI services can run the test', function () {
    Http::fake();
    $provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);

    $this->actingAs($this->employee)->postJson(route('ai-provider.health', $provider))->assertForbidden();
    Http::assertNothingSent();
});

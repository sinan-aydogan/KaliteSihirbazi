<?php

use App\Models\AiProvider;
use App\Models\User;
use App\Services\Ai\OllamaModelCatalog;
use App\Services\Ai\OllamaModelManager;
use App\Services\Ai\OllamaPullLauncher;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->employee = User::factory()->create();
    $this->employee->assignRole(RoleTemplates::defaultEmployeeRole());

    $this->provider = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);

    // Never start a real process from a test: record what would have been launched
    $this->launched = [];
    $launcher = new class($this) extends OllamaPullLauncher
    {
        public function __construct(private $test) {}

        public function start(AiProvider $provider, string $model): void
        {
            $this->test->launched[] = [$provider->id, $model];
        }
    };
    app()->instance(OllamaPullLauncher::class, $launcher);
});

test('only an AI service admin can manage local models', function () {
    $this->actingAs($this->employee)->getJson(route('ai-provider.ollama.index', $this->provider))->assertForbidden();
    $this->actingAs($this->employee)->postJson(route('ai-provider.ollama.pull', $this->provider), ['model' => 'llama3.1:8b'])->assertForbidden();
});

test('only Ollama services have a model manager', function () {
    $lmStudio = AiProvider::create(['name' => 'LM Studio', 'driver' => 'openai-compatible', 'base_url' => 'http://localhost:1234/v1']);
    $cloud = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk']);
    $overridden = AiProvider::create(['name' => 'Ollama etiketli LM Studio', 'driver' => 'ollama', 'api_schema' => 'openai-compatible', 'base_url' => 'http://localhost:1234']);

    foreach ([$lmStudio, $cloud, $overridden] as $provider) {
        $this->actingAs($this->admin)->getJson(route('ai-provider.ollama.index', $provider))->assertNotFound();
    }
});

test('the manager lists installed models next to the recommended 3B, 7B and 8B catalog', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(['models' => [
        ['name' => 'llama3.1:8b', 'size' => 4920000000, 'details' => ['parameter_size' => '8.0B', 'quantization_level' => 'Q4_K_M']],
    ]])]);

    $response = $this->actingAs($this->admin)->getJson(route('ai-provider.ollama.index', $this->provider))->assertOk();

    $response->assertJsonPath('installed.0.name', 'llama3.1:8b')
        ->assertJsonPath('installed.0.parameters', '8.0B')
        ->assertJsonPath('is_local', true)
        ->assertJsonPath('error', null);
    expect(collect($response->json('catalog'))->pluck('parameters')->unique()->sort()->values()->all())->toBe(['3B', '7B', '8B']);
});

test('an unreachable Ollama server is reported, not thrown', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response('', 500)]);

    $this->actingAs($this->admin)->getJson(route('ai-provider.ollama.index', $this->provider))
        ->assertOk()->assertJsonPath('installed', null)->assertJsonPath('error', fn ($e) => str_contains($e, 'hata döndürdü'));
});

test('starting an install launches a detached download once and refuses a second click', function () {
    $response = $this->actingAs($this->admin)->postJson(route('ai-provider.ollama.pull', $this->provider), ['model' => 'qwen2.5:7b'])->assertStatus(202);
    // the model name has dots, so it cannot go through a dotted JSON path
    expect($response->json('states')['qwen2.5:7b']['status'])->toBe('pulling');
    expect($this->launched)->toBe([[$this->provider->id, 'qwen2.5:7b']]);

    $this->actingAs($this->admin)->postJson(route('ai-provider.ollama.pull', $this->provider), ['model' => 'qwen2.5:7b'])->assertStatus(409);
    expect($this->launched)->toHaveCount(1);
});

test('model names are validated before anything is sent to Ollama', function () {
    foreach (['', 'a b', '../etc/passwd', 'x;rm -rf /', "x\nDELETE"] as $bad) {
        $this->actingAs($this->admin)->postJson(route('ai-provider.ollama.pull', $this->provider), ['model' => $bad])->assertStatus(422);
    }
    expect($this->launched)->toBe([])
        ->and(OllamaModelCatalog::isValidName('hf.co/user/model:Q4_K_M'))->toBeTrue()
        ->and(OllamaModelCatalog::isValidName('llama3.1:8b'))->toBeTrue();
});

test('a download streams progress into the cache and ends as done', function () {
    $ndjson = implode("\n", [
        json_encode(['status' => 'pulling manifest']),
        json_encode(['status' => 'pulling aaa', 'digest' => 'sha256:aaa', 'total' => 1000, 'completed' => 400]),
        json_encode(['status' => 'pulling aaa', 'digest' => 'sha256:aaa', 'total' => 1000, 'completed' => 1000]),
        json_encode(['status' => 'success']),
    ])."\n";
    Http::fake(['localhost:11434/api/pull' => Http::response($ndjson, 200)]);

    app(OllamaModelManager::class)->pull($this->provider, 'llama3.2:3b');

    expect(app(OllamaModelManager::class)->states($this->provider)['llama3.2:3b'])
        ->status->toBe('done')->total->toBe(1000)->completed->toBe(1000);
    Http::assertSent(fn ($request) => $request->url() === 'http://localhost:11434/api/pull' && $request['model'] === 'llama3.2:3b');
});

test('a failed download keeps Ollama\'s own error message', function () {
    Http::fake(['localhost:11434/api/pull' => Http::response(json_encode(['error' => 'pull model manifest: file does not exist'])."\n", 200)]);

    app(OllamaModelManager::class)->pull($this->provider, 'yok-boyle-model');

    expect(app(OllamaModelManager::class)->states($this->provider)['yok-boyle-model'])
        ->status->toBe('failed')->message->toContain('file does not exist');
});

test('a download whose process died is reported as failed instead of running forever', function () {
    app(OllamaModelManager::class)->markQueued($this->provider, 'llama3.2:3b');
    $this->travel(5)->minutes();

    expect(app(OllamaModelManager::class)->states($this->provider)['llama3.2:3b']['status'])->toBe('failed');
});

test('removing a model deletes it on the server and clears it as the default', function () {
    Http::fake(['localhost:11434/api/delete' => Http::response('', 200)]);
    $this->provider->update(['default_model' => 'llama3.1:8b']);

    $this->actingAs($this->admin)->deleteJson(route('ai-provider.ollama.destroy', $this->provider), ['model' => 'llama3.1:8b'])->assertOk();

    expect($this->provider->fresh()->default_model)->toBeNull();
    Http::assertSent(fn ($request) => $request->method() === 'DELETE' && $request['model'] === 'llama3.1:8b');
});

test('an installed model can be made the service default', function () {
    $this->actingAs($this->admin)->postJson(route('ai-provider.ollama.default-model', $this->provider), ['model' => 'qwen2.5:7b'])
        ->assertOk()->assertJsonPath('default_model', 'qwen2.5:7b');

    expect($this->provider->fresh()->default_model)->toBe('qwen2.5:7b');
});

test('the pull command downloads through the manager', function () {
    Http::fake(['localhost:11434/api/pull' => Http::response(json_encode(['status' => 'success'])."\n", 200)]);

    $this->artisan('ai:pull-model', ['provider' => $this->provider->id, 'model' => 'llama3.2:3b'])->assertSuccessful();
    $this->artisan('ai:pull-model', ['provider' => 9999, 'model' => 'llama3.2:3b'])->assertFailed();

    expect(app(OllamaModelManager::class)->states($this->provider)['llama3.2:3b']['status'])->toBe('done');
});

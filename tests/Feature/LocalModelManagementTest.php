<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\User;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelCatalog;
use App\Services\Ai\Local\LocalModelDownloader;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\Local\LocalProcessLauncher;
use App\Services\Ai\Rag\Embedder;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** A model file as the downloader stores it: GGUF magic bytes followed by some content. */
function ggufBytes(int $extra = 20): string
{
    return 'GGUF'.str_repeat('x', $extra);
}

function removeTree(string $directory): void
{
    foreach (glob($directory.'/{,.}*', GLOB_BRACE) ?: [] as $entry) {
        if (in_array(basename($entry), ['.', '..'], true)) {
            continue;
        }
        is_dir($entry) ? removeTree($entry) : @unlink($entry);
    }
    @rmdir($directory);
}

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);

    $this->root = sys_get_temp_dir().'/ks-local-ai-'.bin2hex(random_bytes(4));
    config([
        'ai.local.models_path' => $this->root.'/models',
        'ai.local.engine_path' => $this->root.'/engine',
        'ai.local.binary' => null,
        'ai.local.port' => random_int(20000, 40000),
        'ai.local.embedding_port' => random_int(40001, 60000),
    ]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->employee = User::factory()->create();
    $this->employee->assignRole(RoleTemplates::defaultEmployeeRole());

    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'local']);

    // Never start a real process from a test: record what would have been launched
    $this->launched = [];
    $launcher = new class($this) extends LocalProcessLauncher
    {
        public function __construct(private $test) {}

        public function pullModel(string $spec): void
        {
            $this->test->launched[] = ['pull', $spec];
        }

        public function installEngine(): void
        {
            $this->test->launched[] = ['engine'];
        }
    };
    app()->instance(LocalProcessLauncher::class, $launcher);
});

afterEach(function () {
    app(LlamaEngine::class)->stop();
    removeTree($this->root);
});

test('only an AI service admin can manage local models', function () {
    $this->actingAs($this->employee)->getJson(route('ai-provider.local-models.index', $this->provider))->assertForbidden();
    $this->actingAs($this->employee)->postJson(route('ai-provider.local-models.pull', $this->provider), ['model' => 'Qwen3-8B-Q4_K_M'])->assertForbidden();
    $this->actingAs($this->employee)->postJson(route('ai-provider.local-models.engine.install', $this->provider))->assertForbidden();
});

test('only the built-in local service has a model manager', function () {
    $lmStudio = AiProvider::create(['name' => 'LM Studio', 'driver' => 'openai-compatible', 'base_url' => 'http://localhost:1234/v1']);
    $cloud = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk']);
    $ollama = AiProvider::create(['name' => 'Harici Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);

    foreach ([$lmStudio, $cloud, $ollama] as $provider) {
        $this->actingAs($this->admin)->getJson(route('ai-provider.local-models.index', $provider))->assertNotFound();
    }
});

test('the manager lists installed models, the engine state and the recommended 3B, 7B and 8B catalog', function () {
    file_put_contents(app(LocalModelStore::class)->path('Qwen2.5-7B-Instruct-Q4_K_M'), ggufBytes());

    $response = $this->actingAs($this->admin)->getJson(route('ai-provider.local-models.index', $this->provider))->assertOk();

    $response->assertJsonPath('installed.0.id', 'Qwen2.5-7B-Instruct-Q4_K_M')
        ->assertJsonPath('engine.installed', false)
        ->assertJsonCount(count(LocalModelCatalog::MODELS), 'catalog');
    expect(collect($response->json('catalog'))->pluck('parameters')->unique()->sort()->values()->all())->toBe(['3B', '7B', '8B']);
});

test('starting an install launches a detached download once and refuses a second click', function () {
    $response = $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.pull', $this->provider), ['model' => 'Qwen2.5-7B-Instruct-Q4_K_M'])->assertStatus(202);

    expect($response->json('states')['Qwen2.5-7B-Instruct-Q4_K_M']['status'])->toBe('pulling')
        ->and($this->launched)->toBe([['pull', 'Qwen2.5-7B-Instruct-Q4_K_M']]);

    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.pull', $this->provider), ['model' => 'Qwen2.5-7B-Instruct-Q4_K_M'])->assertStatus(409);
    expect($this->launched)->toHaveCount(1);
});

test('model names are validated before anything is started', function () {
    foreach (['', 'bir iki', 'x;rm -rf /', '../../etc/passwd', 'sadece-ad', 'a/b/c', 'http://evil.example/model.gguf'] as $bad) {
        $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.pull', $this->provider), ['model' => $bad])->assertStatus(422);
    }
    expect($this->launched)->toBe([])
        ->and(LocalModelCatalog::isValidId('../x'))->toBeFalse()
        ->and(LocalModelCatalog::isValidId('Qwen3-8B-Q4_K_M'))->toBeTrue()
        ->and(LocalModelCatalog::parseRepoSpec('https://huggingface.co/bartowski/Foo-GGUF:Q8_0'))->toBe(['repo' => 'bartowski/Foo-GGUF', 'quant' => 'Q8_0'])
        ->and(LocalModelCatalog::parseRepoSpec('bartowski/Foo-GGUF'))->toBe(['repo' => 'bartowski/Foo-GGUF', 'quant' => 'Q4_K_M']);
});

test('a catalog model is downloaded from Hugging Face into the model folder', function () {
    $body = ggufBytes(2000);
    Http::fake(['huggingface.co/*' => Http::response($body, 200, ['Content-Length' => strlen($body)])]);

    app(LocalModelDownloader::class)->pull('Qwen2.5-7B-Instruct-Q4_K_M');

    $state = app(LocalModelDownloader::class)->states()['Qwen2.5-7B-Instruct-Q4_K_M'];
    expect($state)->status->toBe('done')->total->toBe(strlen($body))
        ->and(file_get_contents(app(LocalModelStore::class)->path('Qwen2.5-7B-Instruct-Q4_K_M')))->toBe($body)
        ->and(file_exists(app(LocalModelStore::class)->partialPath('Qwen2.5-7B-Instruct-Q4_K_M')))->toBeFalse();
    Http::assertSent(fn ($request) => $request->url() === 'https://huggingface.co/bartowski/Qwen2.5-7B-Instruct-GGUF/resolve/main/Qwen2.5-7B-Instruct-Q4_K_M.gguf');
});

test('an interrupted download resumes where it stopped', function () {
    $full = ggufBytes(96);
    $store = app(LocalModelStore::class);
    file_put_contents($store->partialPath('Qwen2.5-7B-Instruct-Q4_K_M'), substr($full, 0, 40));
    Http::fake(['huggingface.co/*' => Http::response(substr($full, 40), 206, ['Content-Range' => 'bytes 40-99/'.strlen($full), 'Content-Length' => strlen($full) - 40])]);

    app(LocalModelDownloader::class)->pull('Qwen2.5-7B-Instruct-Q4_K_M');

    expect(file_get_contents($store->path('Qwen2.5-7B-Instruct-Q4_K_M')))->toBe($full);
    Http::assertSent(fn ($request) => $request->hasHeader('Range', 'bytes=40-'));
});

test('a download that ends early keeps the partial file for a later resume and says so', function () {
    Http::fake(['huggingface.co/*' => Http::response(ggufBytes(10), 200, ['Content-Length' => 5000])]);

    app(LocalModelDownloader::class)->pull('Qwen2.5-7B-Instruct-Q4_K_M');

    $state = app(LocalModelDownloader::class)->states()['Qwen2.5-7B-Instruct-Q4_K_M'];
    expect($state)->status->toBe('failed')->message->toContain('kaldığı yerden devam')
        ->and(file_exists(app(LocalModelStore::class)->path('Qwen2.5-7B-Instruct-Q4_K_M')))->toBeFalse()
        ->and(file_exists(app(LocalModelStore::class)->partialPath('Qwen2.5-7B-Instruct-Q4_K_M')))->toBeTrue();
});

test('a file that is not a GGUF model is rejected and removed', function () {
    Http::fake(['huggingface.co/*' => Http::response('<html>giriş yapın</html>', 200, ['Content-Length' => 24])]);

    app(LocalModelDownloader::class)->pull('Qwen2.5-7B-Instruct-Q4_K_M');

    expect(app(LocalModelDownloader::class)->states()['Qwen2.5-7B-Instruct-Q4_K_M'])->status->toBe('failed')->message->toContain('GGUF')
        ->and(app(LocalModelStore::class)->installed())->toBe([]);
});

test('Hugging Face errors are explained', function (int $status, string $text) {
    Http::fake(['huggingface.co/*' => Http::response('', $status)]);

    app(LocalModelDownloader::class)->pull('Qwen2.5-7B-Instruct-Q4_K_M');

    expect(app(LocalModelDownloader::class)->states()['Qwen2.5-7B-Instruct-Q4_K_M'])->status->toBe('failed')->message->toContain($text);
})->with([
    'gated' => [403, 'erişime kapalı'],
    'missing' => [404, 'bulunamadı'],
    'server' => [500, 'hata döndürdü'],
]);

test('any Hugging Face GGUF repository can be installed by name and quantization', function () {
    $body = ggufBytes(300);
    Http::fake([
        'huggingface.co/api/models/acme/Tiny-GGUF' => Http::response(['siblings' => [
            ['rfilename' => 'README.md'],
            ['rfilename' => 'Tiny-Q8_0.gguf'],
            ['rfilename' => 'Tiny-Q4_K_M.gguf'],
        ]]),
        'huggingface.co/acme/Tiny-GGUF/resolve/main/Tiny-Q4_K_M.gguf' => Http::response($body, 200, ['Content-Length' => strlen($body)]),
    ]);

    app(LocalModelDownloader::class)->pull('acme/Tiny-GGUF');

    expect(app(LocalModelDownloader::class)->states()['acme/Tiny-GGUF'])->status->toBe('done')
        ->and(app(LocalModelStore::class)->ids())->toBe(['Tiny-Q4_K_M']);
});

test('a repository without the wanted single-file quantization is explained', function () {
    Http::fake(['huggingface.co/api/models/*' => Http::response(['siblings' => [
        ['rfilename' => 'Big-Q4_K_M-00001-of-00002.gguf'], ['rfilename' => 'Big-Q4_K_M-00002-of-00002.gguf'], ['rfilename' => 'Big-Q2_K.gguf'],
    ]])]);

    app(LocalModelDownloader::class)->pull('acme/Big-GGUF');
    app(LocalModelDownloader::class)->pull('acme/Big-GGUF:Q6_K');

    expect(app(LocalModelDownloader::class)->states()['acme/Big-GGUF'])->message->toContain('parçaya bölünmüş')
        ->and(app(LocalModelDownloader::class)->states()['acme/Big-GGUF:Q6_K'])->message->toContain('Q6_K');
});

test('a missing repository is reported', function () {
    Http::fake(['huggingface.co/api/models/*' => Http::response('', 404)]);

    app(LocalModelDownloader::class)->pull('acme/Yok-GGUF');

    expect(app(LocalModelDownloader::class)->states()['acme/Yok-GGUF'])->status->toBe('failed')->message->toContain('bulunamadı');
});

test('a download whose process died is reported as failed instead of running forever', function () {
    app(LocalModelDownloader::class)->markQueued('Qwen3-8B-Q4_K_M');
    $this->travel(5)->minutes();

    expect(app(LocalModelDownloader::class)->states()['Qwen3-8B-Q4_K_M']['status'])->toBe('failed');
});

test('removing a model deletes the file and clears it as the default', function () {
    $store = app(LocalModelStore::class);
    file_put_contents($store->path('Qwen3-8B-Q4_K_M'), ggufBytes());
    $this->provider->update(['default_model' => 'Qwen3-8B-Q4_K_M']);

    $this->actingAs($this->admin)->deleteJson(route('ai-provider.local-models.destroy', $this->provider), ['model' => 'Qwen3-8B-Q4_K_M'])->assertOk();

    expect($store->has('Qwen3-8B-Q4_K_M'))->toBeFalse()->and($this->provider->fresh()->default_model)->toBeNull();
    $this->actingAs($this->admin)->deleteJson(route('ai-provider.local-models.destroy', $this->provider), ['model' => '../../etc/passwd'])->assertStatus(422);
});

test('an installed model can be made the service default, an absent one cannot', function () {
    file_put_contents(app(LocalModelStore::class)->path('Qwen3-8B-Q4_K_M'), ggufBytes());

    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.default-model', $this->provider), ['model' => 'Qwen3-8B-Q4_K_M'])
        ->assertOk()->assertJsonPath('default_model', 'Qwen3-8B-Q4_K_M');
    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.default-model', $this->provider), ['model' => 'Yok-Q4_K_M'])->assertStatus(422);
});

test('the pull command downloads through the downloader', function () {
    $body = ggufBytes(100);
    Http::fake(['huggingface.co/*' => Http::response($body, 200, ['Content-Length' => strlen($body)])]);

    $this->artisan('ai:pull-model', ['model' => 'Qwen3-8B-Q4_K_M'])->assertSuccessful();
    $this->artisan('ai:pull-model', ['model' => 'x;y'])->assertFailed();

    expect(app(LocalModelDownloader::class)->states()['Qwen3-8B-Q4_K_M']['status'])->toBe('done');
});

test('the engine is installed from the official llama.cpp release for this machine', function () {
    $engine = app(LlamaEngine::class);
    $suffix = $engine->platformAsset();
    if ($suffix === null) {
        $this->markTestSkipped('No ready-made llama.cpp package for this platform.');
    }

    // a release archive as llama.cpp publishes them: a folder holding llama-server
    $source = $this->root.'/build';
    mkdir($source.'/llama-b1', 0777, true);
    file_put_contents($source.'/llama-b1/llama-server', "#!/bin/sh\nexit 0\n");
    $tar = new PharData($this->root.'/llama-b1-bin-'.$suffix.'.tar');
    $tar->buildFromDirectory($source);
    $tar->compress(Phar::GZ);
    $archive = file_get_contents($this->root.'/llama-b1-bin-'.$suffix.'.tar.gz');

    Http::fake([
        'api.github.com/*' => Http::response([['tag_name' => 'b1', 'assets' => [
            ['name' => 'llama-b1-bin-win-cpu-x64.zip', 'browser_download_url' => 'https://example.test/win.zip'],
            ['name' => "llama-b1-bin-{$suffix}.tar.gz", 'browser_download_url' => 'https://github.com/ggml-org/llama.cpp/releases/download/b1/llama-b1-bin-'.$suffix.'.tar.gz'],
        ]]]),
        'github.com/*' => Http::response($archive, 200, ['Content-Length' => strlen($archive)]),
    ]);
    expect($engine->binary())->toBeNull();

    $engine->install();

    expect($engine->installState()['message'])->toBeNull()
        ->and($engine->installState())->status->toBe('done')
        ->and($engine->binary())->toEndWith('/llama-server')->and(is_executable($engine->binary()))->toBeTrue()
        ->and($engine->status()['installed'])->toBeTrue();
});

test('an engine install that finds no package reports it', function () {
    Http::fake(['api.github.com/*' => Http::response([['tag_name' => 'b1', 'assets' => []]])]);
    if (app(LlamaEngine::class)->platformAsset() === null) {
        $this->markTestSkipped('No ready-made llama.cpp package for this platform.');
    }

    app(LlamaEngine::class)->install();

    expect(app(LlamaEngine::class)->installState())->status->toBe('failed')->message->toContain('paketi bulunamadı');
});

test('starting an engine install launches it once', function () {
    if (app(LlamaEngine::class)->platformAsset() === null) {
        $this->markTestSkipped('No ready-made llama.cpp package for this platform.');
    }

    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.engine.install', $this->provider))->assertStatus(202);
    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.engine.install', $this->provider))->assertStatus(409);

    expect($this->launched)->toBe([['engine']]);
});

test('the engine refuses to start without the program or without the model, and says what to do', function () {
    expect(fn () => app(LlamaEngine::class)->ensureRunning('Qwen3-8B-Q4_K_M'))->toThrow(RuntimeException::class, 'motoru kurulu değil');

    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    expect(fn () => app(LlamaEngine::class)->ensureRunning('Qwen3-8B-Q4_K_M'))->toThrow(RuntimeException::class, 'indirilmemiş');
});

test('the engine starts on demand, switches models and stops, as a real process', function () {
    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    $store = app(LocalModelStore::class);
    file_put_contents($store->path('Model-A'), ggufBytes());
    file_put_contents($store->path('Model-B'), ggufBytes());
    $engine = app(LlamaEngine::class);

    $url = $engine->ensureRunning('Model-A');
    expect($url)->toBe('http://127.0.0.1:'.config('ai.local.port').'/v1')
        ->and($engine->status())->running->toBeTrue()->model->toBe('Model-A');

    $chat = fn () => Http::post("{$url}/chat/completions", ['model' => 'x', 'messages' => [['role' => 'user', 'content' => 'merhaba']]])->json('choices.0.message.content');
    expect($chat())->toContain('Model-A');

    // the same model again reuses the running process
    $pid = json_decode(file_get_contents($this->root.'/engine/server.json'), true)['pid'];
    $engine->ensureRunning('Model-A');
    expect(json_decode(file_get_contents($this->root.'/engine/server.json'), true)['pid'])->toBe($pid);

    // another model restarts the engine for it
    $engine->ensureRunning('Model-B');
    expect($engine->status()['model'])->toBe('Model-B')->and($chat())->toContain('Model-B');

    $engine->stop();
    expect($engine->status()['running'])->toBeFalse();
});

test('a candidate analysis through the built-in local service runs on the engine, with the model chosen on the agent', function () {
    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    $store = app(LocalModelStore::class);
    file_put_contents($store->path('Model-A'), ggufBytes());
    file_put_contents($store->path('Model-B'), ggufBytes());
    $this->provider->update(['default_model' => 'Model-A']);
    AiAgent::withTrashed()->forceDelete();
    AiAgent::create([
        'code' => 'job-application-analysis-assistant', 'name' => 'İş Başvurusu Analiz Ajanı', 'module_key' => 'job_application',
        'system_instructions' => 'talimat', 'ai_provider_id' => $this->provider->id, 'model' => 'Model-B', 'is_active' => true,
    ]);

    $this->actingAs($this->admin)->postJson(route('job-application.ai-analysis', JobApplication::factory()->create()))
        ->assertOk()->assertJsonPath('response_text', 'Sahte motor (Model-B) yanıtı.');

    expect(app(LlamaEngine::class)->status()['model'])->toBe('Model-B');
});

test('with several models and none chosen the analysis asks which one, with one it just uses it', function () {
    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    $store = app(LocalModelStore::class);
    AiAgent::withTrashed()->forceDelete();
    $agent = AiAgent::create([
        'code' => 'job-application-analysis-assistant', 'name' => 'İş Başvurusu Analiz Ajanı', 'module_key' => 'job_application',
        'system_instructions' => 'talimat', 'ai_provider_id' => $this->provider->id, 'is_active' => true,
    ]);
    $application = JobApplication::factory()->create();

    // no model downloaded at all
    $this->actingAs($this->admin)->postJson(route('job-application.ai-analysis', $application))->assertStatus(422)
        ->assertJsonPath('message', fn (string $m) => str_contains($m, 'indirilmiş model yok'));

    file_put_contents($store->path('Model-A'), ggufBytes());
    $this->actingAs($this->admin)->postJson(route('job-application.ai-analysis', $application))->assertOk()
        ->assertJsonPath('response_text', 'Sahte motor (Model-A) yanıtı.');

    file_put_contents($store->path('Model-B'), ggufBytes());
    $this->actingAs($this->admin)->postJson(route('job-application.ai-analysis', $application))->assertStatus(422)
        ->assertJsonPath('message', fn (string $m) => str_contains($m, 'birden çok model'));
});

test('the built-in local service needs no address: it is created without one and always counts as local', function () {
    $this->actingAs($this->admin)->post(route('ai-provider.store'), [
        'name' => 'Yerel Modeller', 'driver' => 'local', 'base_url' => 'https://baska.example.com', 'api_key' => 'x', 'api_schema' => 'openai-compatible',
    ])->assertSessionHasNoErrors();

    $provider = AiProvider::where('name', 'Yerel Modeller')->firstOrFail();
    expect($provider->base_url)->toBeNull()->and($provider->api_schema)->toBeNull()->and($provider->api_key)->toBeNull()
        ->and($provider->endpoint())->toBe('http://127.0.0.1:'.config('ai.local.port').'/v1')
        ->and($provider->runsLocally())->toBeTrue();

    // an external "Ollama" service still has to say where it is
    $this->actingAs($this->admin)->post(route('ai-provider.store'), ['name' => 'Harici', 'driver' => 'ollama'])->assertSessionHasErrors('base_url');
});

test('querying models for the built-in local service lists the downloaded ones and needs no address', function () {
    file_put_contents(app(LocalModelStore::class)->path('Qwen3-8B-Q4_K_M'), ggufBytes());

    $this->actingAs($this->admin)->postJson(route('ai-provider.query-models'), ['driver' => 'local'])
        ->assertOk()->assertJson(['models' => ['Qwen3-8B-Q4_K_M']]);
});

test('the agent form gets the downloaded models of the local service', function () {
    file_put_contents(app(LocalModelStore::class)->path('Qwen3-8B-Q4_K_M'), ggufBytes());
    $external = AiProvider::create(['name' => 'Harici', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);

    $this->actingAs($this->admin)->get(route('ai-agent.index'))
        ->assertInertia(fn ($page) => $page->where('aiProviders', fn ($providers) => collect($providers)->firstWhere('id', $this->provider->id)['local_models'] === ['Qwen3-8B-Q4_K_M']
            && collect($providers)->firstWhere('id', $external->id)['local_models'] === null));
});

test('the embedding model runs in its own engine instance next to the chat model and turns texts into vectors', function () {
    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    $store = app(LocalModelStore::class);
    file_put_contents($store->path('Model-A'), ggufBytes());
    file_put_contents($store->path('bge-m3-Q4_K_M'), ggufBytes());
    $engine = app(LlamaEngine::class);

    $engine->ensureRunning('Model-A');
    $vectors = app(Embedder::class)->embed(new AiProvider(['name' => 'Dahili', 'driver' => 'local']), 'bge-m3-Q4_K_M', ['kalibrasyon', 'ab']);

    expect($vectors)->toBe([[11.0, 1.0, 0.0], [2.0, 1.0, 0.0]])
        ->and($engine->status())->running->toBeTrue()->model->toBe('Model-A')
        ->embedding_running->toBeTrue()->embedding_model->toBe('bge-m3-Q4_K_M');
    expect($engine->baseUrl(LlamaEngine::EMBEDDING))->toBe('http://127.0.0.1:'.config('ai.local.embedding_port').'/v1');

    // the chat model is not unloaded by it
    expect(app(Embedder::class)->builtInReady())->toBeTrue();

    $engine->stop(LlamaEngine::EMBEDDING);
    expect($engine->status())->embedding_running->toBeFalse()->running->toBeTrue();

    $engine->stop();
});

test('the manager lists the embedding model apart and removing it unloads it', function () {
    config(['ai.local.binary' => base_path('tests/Fixtures/llama/fake-llama-server')]);
    $store = app(LocalModelStore::class);
    file_put_contents($store->path('bge-m3-Q4_K_M'), ggufBytes());
    app(LlamaEngine::class)->ensureEmbeddingRunning('bge-m3-Q4_K_M');

    $this->actingAs($this->admin)->getJson(route('ai-provider.local-models.index', $this->provider))
        ->assertOk()->assertJsonPath('embedding_catalog.0.id', 'bge-m3-Q4_K_M')->assertJsonPath('installed.0.id', 'bge-m3-Q4_K_M')
        ->assertJsonPath('engine.embedding_model', 'bge-m3-Q4_K_M');

    $this->actingAs($this->admin)->deleteJson(route('ai-provider.local-models.destroy', $this->provider), ['model' => 'bge-m3-Q4_K_M'])->assertOk();

    expect(app(LlamaEngine::class)->status()['embedding_running'])->toBeFalse()->and($store->has('bge-m3-Q4_K_M'))->toBeFalse();
});

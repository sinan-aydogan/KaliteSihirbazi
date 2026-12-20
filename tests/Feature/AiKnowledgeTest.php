<?php

use App\Models\AiAgent;
use App\Models\AiAgentDocument;
use App\Models\AiAgentDocumentChunk;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\Rag\Chunker;
use App\Services\Ai\Rag\DocumentTextExtractor;
use App\Services\Ai\Rag\Embedder;
use App\Services\Ai\Rag\KnowledgeIndexer;
use App\Services\Ai\Rag\KnowledgeSearch;
use Database\Seeders\AiAgentSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->staffRole = Role::firstOrCreate(['name' => 'Saha Personeli', 'guard_name' => 'web']);
    $this->staffRole->givePermissionTo(['capa.view', 'capa.update']);
    $this->staff = User::factory()->create();
    $this->staff->assignRole($this->staffRole);
    $this->qualityRole = Role::firstOrCreate(['name' => 'Kalite Uzmanı', 'guard_name' => 'web']);
    $this->qualityRole->givePermissionTo(['capa.view', 'capa.update']);
    $this->quality = User::factory()->create();
    $this->quality->assignRole($this->qualityRole);

    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);
    $this->agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $this->provider->id, 'is_active' => true,
    ]);
    $this->capa = Capa::create([
        'title' => 'Kalibrasyon hatası', 'type' => 'corrective', 'description' => 'Terazi kalibrasyonu geçmiş.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
    Http::swap(new Factory);
});

const PROCEDURE = "# Kalibrasyon Prosedürü\n\nÖlçüm cihazları yılda bir kez kalibre edilir. Kalibrasyon süresi geçen cihaz kullanımdan çekilir ve etiketlenir.\n\n# Tedarikçi Değerlendirme\n\nTedarikçiler her yıl puanlanır. Puanı altmışın altında kalan tedarikçi için düzeltici faaliyet açılır.\n\n# Depolama\n\nGıda maddeleri sıfır ile dört derece arasında saklanır.";

function document(AiAgent $agent, string $content = PROCEDURE, array $attributes = []): AiAgentDocument
{
    $document = $agent->documents()->create([
        'title' => 'Prosedür', 'file_name' => 'prosedur.md', 'size' => strlen($content), 'content' => $content, 'status' => AiAgentDocument::PENDING,
    ] + $attributes);
    app(KnowledgeIndexer::class)->index($document);

    return $document->fresh();
}

test('a text document is read, a docx keeps its headings and an unreadable file is refused', function () {
    $extractor = app(DocumentTextExtractor::class);

    $txt = UploadedFile::fake()->createWithContent('a.txt', "Merhaba\r\n\r\n\r\n\r\nDünya");
    expect($extractor->extract($txt))->toBe("Merhaba\n\nDünya");

    // a text file in a legacy Turkish encoding is converted
    $latin = UploadedFile::fake()->createWithContent('b.txt', mb_convert_encoding('Çiğ süt', 'Windows-1254', 'UTF-8'));
    expect($extractor->extract($latin))->toBe('Çiğ süt');

    $docx = tempnam(sys_get_temp_dir(), 'dx').'.docx';
    $zip = new ZipArchive;
    $zip->open($docx, ZipArchive::CREATE);
    $zip->addFromString('word/document.xml', '<w:document><w:body><w:p><w:pPr><w:pStyle w:val="Heading1"/></w:pPr><w:r><w:t>Başlık</w:t></w:r></w:p><w:p><w:r><w:t>Gövde metni.</w:t></w:r></w:p></w:body></w:document>');
    $zip->close();
    $text = $extractor->extract(new UploadedFile($docx, 'c.docx', null, null, true));
    expect($text)->toContain('# Başlık')->toContain('Gövde metni.');

    $this->actingAs($this->admin)->post(route('ai-agent-document.store', $this->agent), ['file' => UploadedFile::fake()->createWithContent('bos.txt', '   ')])
        ->assertSessionHasErrors('file');
    $this->post(route('ai-agent-document.store', $this->agent), ['file' => UploadedFile::fake()->create('x.exe', 10)])->assertSessionHasErrors('file');
});

test('the chunker cuts along sections, keeps each heading and overlaps neighbours', function () {
    $chunks = app(Chunker::class)->split(PROCEDURE);

    expect(collect($chunks)->pluck('heading')->all())->toBe(['Kalibrasyon Prosedürü', 'Tedarikçi Değerlendirme', 'Depolama'])
        ->and($chunks[0]['content'])->toContain('yılda bir kez');

    $long = "# Uzun\n\n".collect(range(1, 60))->map(fn ($i) => "Bu, {$i}. cümledir ve oldukça uzun bir paragrafın parçasıdır.")->implode(' ');
    $pieces = app(Chunker::class)->split($long);

    expect(count($pieces))->toBeGreaterThan(2)
        ->and(collect($pieces)->every(fn ($c) => mb_strlen($c['content']) <= Chunker::TARGET + Chunker::OVERLAP + 50))->toBeTrue()
        ->and(collect($pieces)->every(fn ($c) => $c['heading'] === 'Uzun'))->toBeTrue();
});

test('uploading a document stores its text, indexes it into passages and records it', function () {
    $this->actingAs($this->admin)->post(route('ai-agent-document.store', $this->agent), [
        'file' => UploadedFile::fake()->createWithContent('prosedur.md', PROCEDURE), 'title' => 'Kalite Prosedürleri',
    ])->assertRedirect();

    $document = $this->agent->documents()->first();
    expect($document->title)->toBe('Kalite Prosedürleri')
        ->and($document->status)->toBe('ready')
        ->and($document->chunk_count)->toBe(3)
        ->and($document->chunks()->count())->toBe(3)
        ->and(AuditLog::where('event', 'document_changed')->count())->toBe(1);
});

test('keyword search finds the passage by its topic, also through Turkish suffixes', function () {
    document($this->agent);
    $search = app(KnowledgeSearch::class);

    $found = $search->retrieve($this->agent->fresh(), $this->admin, 'Terazinin kalibrasyonu geçmiş, ne yapılmalı?');

    expect($found['mode'])->toBe('keyword')
        ->and($found['passages'][0]['heading'])->toBe('Kalibrasyon Prosedürü')
        ->and($found['passages'][0]['title'])->toBe('Prosedür')
        ->and($search->retrieve($this->agent->fresh(), $this->admin, 'tamamen alakasız zxqv')['passages'])->toBe([]);
});

test('a passage is used for people the document is open to and never for others', function () {
    document($this->agent, PROCEDURE, ['allowed_roles' => [$this->qualityRole->id]]);
    $search = app(KnowledgeSearch::class);

    expect($search->retrieve($this->agent->fresh(), $this->quality, 'kalibrasyon')['passages'])->not->toBeEmpty()
        ->and($search->retrieve($this->agent->fresh(), $this->admin, 'kalibrasyon')['passages'])->not->toBeEmpty()
        ->and($search->retrieve($this->agent->fresh(), $this->staff, 'kalibrasyon')['passages'])->toBe([]);
});

test('semantic search embeds the passages and the question and ranks by similarity', function () {
    $this->agent->update(['rag' => ['provider_id' => $this->provider->id, 'model' => 'nomic', 'top_k' => 2]]);
    // the first text is "Kalibrasyon..." (vector A), the others other directions; the question points the same way as A
    Http::fake(['localhost:11434/api/embed' => function ($request) {
        $inputs = $request->data()['input'];
        $vector = fn (string $text) => str_contains(mb_strtolower($text), 'kalibr') ? [1.0, 0.0, 0.0] : (str_contains(mb_strtolower($text), 'tedarik') ? [0.0, 1.0, 0.0] : [0.0, 0.0, 1.0]);

        return Http::response(['embeddings' => array_map($vector, $inputs), 'prompt_eval_count' => 5]);
    }]);

    $document = document($this->agent->fresh());
    expect($document->chunks->every(fn ($c) => $c->embedding_key === "{$this->provider->id}:nomic" && count($c->embedding) === 3))->toBeTrue();

    $found = app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'Cihazı kalibre etmek gerekir mi?');

    expect($found['mode'])->toBe('semantic')
        ->and($found['passages'])->toHaveCount(1)   // the others are under the minimum similarity
        ->and($found['passages'][0]['heading'])->toBe('Kalibrasyon Prosedürü')
        ->and($found['passages'][0]['score'])->toBe(1.0);
});

test('when the embedding service is down the document is still usable by keywords, with a note', function () {
    $this->agent->update(['rag' => ['provider_id' => $this->provider->id, 'model' => 'nomic', 'top_k' => 3]]);
    Http::fake(['localhost:11434/api/embed' => Http::response(['error' => 'model not found'], 500)]);

    $document = document($this->agent->fresh());

    expect($document->status)->toBe('ready')->and($document->error)->toContain('anahtar kelime')
        ->and($document->chunks->every(fn ($c) => $c->embedding === null))->toBeTrue();
    expect(app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'kalibrasyon')['mode'])->toBe('keyword');
});

test('an agent that has to stay inside is not sent to an outside embedding service', function () {
    $outside = AiProvider::create(['name' => 'Bulut', 'driver' => 'openai', 'api_key' => 'k', 'default_model' => 'g', 'is_active' => true]);
    $this->agent->update(['rag' => ['provider_id' => $outside->id, 'model' => 'text-embedding', 'top_k' => 3], 'local_only' => true]);
    document($this->agent->fresh());

    Http::fake();
    $found = app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'kalibrasyon');

    expect($found['mode'])->toBe('keyword');
    Http::assertNothingSent();

    $this->actingAs($this->admin)->put(route('ai-agent.rag', $this->agent), ['mode' => 'custom', 'provider_id' => $outside->id, 'model' => 'x', 'top_k' => 3])->assertSessionHasErrors('provider_id');
});

test('passages reach the model with numbered sources and the answer keeps them', function () {
    document($this->agent);
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Cihaz kullanımdan çekilir [1].'], 'model' => 'm'], 200)]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->quality, 'Terazinin kalibrasyonu geçmiş.', null, []);

    Http::assertSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), '[1] Prosedür — Kalibrasyon Prosedürü') && str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'yılda bir kez'));
    expect($suggestion->meta['sources'][0])->toMatchArray(['n' => 1, 'title' => 'Prosedür', 'heading' => 'Kalibrasyon Prosedürü'])
        ->and($suggestion->meta['retrieval'])->toBe('keyword')
        ->and($suggestion->sourcesInfo()[0])->toBe(['n' => 1, 'title' => 'Prosedür', 'heading' => 'Kalibrasyon Prosedürü']);
});

test('a document the person may not see never reaches the model', function () {
    document($this->agent, PROCEDURE, ['allowed_roles' => [$this->qualityRole->id]]);
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'm'], 200)]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->staff, 'Terazinin kalibrasyonu geçmiş.', null, []);

    Http::assertNotSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'yılda bir kez'));
    expect($suggestion->meta)->not->toHaveKey('sources');
});

test('an agent without documents behaves as before', function () {
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'm'], 200)]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->admin, 'bağlam', null, []);

    Http::assertSent(fn ($request) => ! str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'Doküman parçaları'));
    expect($suggestion->meta)->not->toHaveKey('sources');
});

test('re-indexing, changing the search settings, editing roles and deleting work and need the right to update agents', function () {
    $document = document($this->agent);
    $document->chunks()->delete();
    $document->update(['chunk_count' => 0, 'status' => 'failed']);

    $this->actingAs($this->admin)->post(route('ai-agent-document.reindex', $document))->assertRedirect();
    expect($document->fresh()->status)->toBe('ready')->and($document->fresh()->chunk_count)->toBe(3);

    $this->put(route('ai-agent-document.update', $document), ['title' => 'Yeni ad', 'allowed_roles' => [$this->qualityRole->id]])->assertRedirect();
    expect($document->fresh()->title)->toBe('Yeni ad')->and($document->fresh()->allowed_roles)->toBe([$this->qualityRole->id]);

    $this->put(route('ai-agent.rag', $this->agent), ['mode' => 'keyword', 'provider_id' => '', 'model' => '', 'top_k' => 6])->assertSessionHasNoErrors();
    expect($this->agent->fresh()->ragSettings())->toBe(['mode' => 'keyword', 'provider_id' => null, 'model' => null, 'top_k' => 6]);

    $this->post(route('ai-agent-document.reindex-all', $this->agent))->assertRedirect();

    $this->actingAs($this->staff)->post(route('ai-agent-document.reindex', $document))->assertForbidden();
    $this->actingAs($this->staff)->delete(route('ai-agent-document.destroy', $document))->assertForbidden();

    $this->actingAs($this->admin)->delete(route('ai-agent-document.destroy', $document))->assertRedirect();
    expect(AiAgentDocument::count())->toBe(0)->and(AiAgentDocumentChunk::count())->toBe(0);
});

test('the agent page lists the documents and their search settings', function () {
    document($this->agent);

    $this->actingAs($this->admin)->get(route('ai-agent.show', $this->agent))
        ->assertInertia(fn ($page) => $page->has('documents', 1)->where('documents.0.status', 'ready')->missing('documents.0.content')->has('ragSettings')->has('roles'));
});

/** The built-in embedding model "installed": a model file on disk, an engine program, and an engine that answers. */
function builtInEmbedding(): void
{
    $directory = sys_get_temp_dir().'/ks-models-'.uniqid();
    mkdir($directory);
    file_put_contents($directory.'/bge-m3-Q4_K_M.gguf', 'GGUF');
    config(['ai.local.models_path' => $directory]);

    test()->mock(LlamaEngine::class, function ($mock) {
        $mock->shouldReceive('binary')->andReturn('/usr/bin/llama-server');
        $mock->shouldReceive('ensureEmbeddingRunning')->with('bge-m3-Q4_K_M')->andReturn('http://127.0.0.1:8189/v1');
    });
    Http::fake(['127.0.0.1:8189/v1/embeddings' => function ($request) {
        $inputs = (array) $request->data()['input'];
        $vector = fn (string $text) => str_contains(mb_strtolower($text), 'kalibr') ? [1.0, 0.0] : [0.0, 1.0];

        return Http::response(['data' => array_map(fn ($text, $index) => ['index' => $index, 'embedding' => $vector($text)], $inputs, array_keys($inputs)), 'usage' => ['prompt_tokens' => 5]]);
    }]);
}

test('without any setting documents are searched by keywords until the built-in embedding model is installed', function () {
    expect($this->agent->ragSettings()['mode'])->toBe('default')
        ->and(app(Embedder::class)->target($this->agent))->toBeNull();

    document($this->agent->fresh());
    expect(app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'kalibrasyon')['mode'])->toBe('keyword');
});

test('by default the built-in embedding model searches by meaning, on this server only', function () {
    builtInEmbedding();

    $target = app(Embedder::class)->target($this->agent);
    expect($target['key'])->toBe('builtin:bge-m3-Q4_K_M')->and($target['builtin'])->toBeTrue();

    $document = document($this->agent->fresh());
    expect($document->chunks->every(fn ($chunk) => $chunk->embedding_key === 'builtin:bge-m3-Q4_K_M' && count($chunk->embedding) === 2))->toBeTrue();

    $found = app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'Cihazı kalibre etmek gerekir mi?');
    expect($found['mode'])->toBe('semantic')->and($found['passages'][0]['heading'])->toBe('Kalibrasyon Prosedürü');
    Http::assertSent(fn ($request) => str_contains($request->url(), '127.0.0.1:8189'));
    Http::assertNotSent(fn ($request) => ! str_contains($request->url(), '127.0.0.1'));
});

test('a personal-data agent may use the built-in embedding model, and keyword search can be chosen instead', function () {
    builtInEmbedding();
    $this->agent->update(['local_only' => true]);
    document($this->agent->fresh());

    expect(app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'kalibrasyon')['mode'])->toBe('semantic');

    $this->actingAs($this->admin)->put(route('ai-agent.rag', $this->agent), ['mode' => 'keyword', 'top_k' => 4])->assertSessionHasNoErrors();
    expect($this->agent->fresh()->ragSettings()['mode'])->toBe('keyword')
        ->and(app(Embedder::class)->target($this->agent->fresh()))->toBeNull()
        ->and(app(KnowledgeSearch::class)->retrieve($this->agent->fresh(), $this->admin, 'kalibrasyon')['mode'])->toBe('keyword');
});

test('the built-in engine takes only embedding models as the search service', function () {
    $local = AiProvider::create(['name' => 'Dahili', 'driver' => 'local', 'default_model' => null, 'is_active' => true]);

    $this->actingAs($this->admin)->put(route('ai-agent.rag', $this->agent), ['mode' => 'custom', 'provider_id' => $local->id, 'model' => 'Qwen2.5-7B-Instruct-Q4_K_M', 'top_k' => 4])->assertSessionHasErrors('model');
    $this->actingAs($this->admin)->put(route('ai-agent.rag', $this->agent), ['mode' => 'custom', 'provider_id' => $local->id, 'model' => 'bge-m3-Q4_K_M', 'top_k' => 4])->assertSessionHasNoErrors();
});

test('installing the embedding model indexes documents that were kept for keywords only', function () {
    $document = document($this->agent->fresh());
    expect($document->chunks->first()->embedding_key)->toBeNull();

    builtInEmbedding();
    app(KnowledgeIndexer::class)->reindexDefaultMode();

    expect($document->fresh()->chunks->first()->embedding_key)->toBe('builtin:bge-m3-Q4_K_M');
});

test('chat model lists leave the embedding models out and the agent page reports the embedding status', function () {
    builtInEmbedding();
    file_put_contents(config('ai.local.models_path').'/Qwen2.5-7B-Instruct-Q4_K_M.gguf', 'GGUF');

    expect(app(LocalModelStore::class)->ids())->toBe(['Qwen2.5-7B-Instruct-Q4_K_M']);

    $this->actingAs($this->admin)->get(route('ai-agent.show', $this->agent))
        ->assertInertia(fn ($page) => $page->where('embeddingStatus.ready', true)->where('embeddingStatus.model', 'bge-m3-Q4_K_M'));
});

test('the embedding agent is among the built-in agents and fresh installs get it, local or not', function () {
    AiAgent::withTrashed()->forceDelete();
    (new AiAgentSeeder)->run();

    $agent = AiAgent::where('code', AiAgent::EMBEDDING_CODE)->first();
    expect($agent)->not->toBeNull()->and($agent->module_key)->toBe('embedding')->and($agent->is_protected)->toBeTrue()->and($agent->ai_provider_id)->toBeNull()
        ->and($agent->isEmbeddingAgent())->toBeTrue();

    // existing installs get it from the migration, once and without touching an edited one
    AiAgent::where('code', AiAgent::EMBEDDING_CODE)->update(['name' => 'Benim gömme ajanım']);
    (include database_path('migrations/2026_12_20_260000_add_embedding_agent.php'))->up();
    expect(AiAgent::where('code', AiAgent::EMBEDDING_CODE)->count())->toBe(1)->and(AiAgent::where('code', AiAgent::EMBEDDING_CODE)->value('name'))->toBe('Benim gömme ajanım');

    AiAgent::where('code', AiAgent::EMBEDDING_CODE)->forceDelete();
    (include database_path('migrations/2026_12_20_260000_add_embedding_agent.php'))->up();
    expect(AiAgent::where('code', AiAgent::EMBEDDING_CODE)->exists())->toBeTrue();
});

test('the default search follows the embedding agent: its own service and model, the built-in one, or none when it is switched off', function () {
    $embedding = AiAgent::create(['code' => AiAgent::EMBEDDING_CODE, 'name' => 'Gömme', 'module_key' => 'embedding', 'system_instructions' => 'x', 'is_active' => true]);
    $embedder = app(Embedder::class);

    // no service on it and no built-in model installed: keywords
    expect($embedder->target($this->agent))->toBeNull();

    // an outside embedding service chosen on the embedding agent, for a reason such as no local install
    $embedding->update(['ai_provider_id' => $this->provider->id, 'model' => 'bge-m3']);
    $target = $embedder->target($this->agent->fresh());
    expect($target['key'])->toBe("{$this->provider->id}:bge-m3")->and($target['builtin'])->toBeFalse();

    // a service without a model has nothing to embed with
    $embedding->update(['model' => null]);
    expect($embedder->target($this->agent->fresh()))->toBeNull();

    // no service: the built-in model, once installed
    builtInEmbedding();
    $embedder = app(Embedder::class); // built again, with the engine the test just stubbed
    $embedding->update(['ai_provider_id' => null]);
    expect($embedder->target($this->agent->fresh())['key'])->toBe('builtin:bge-m3-Q4_K_M');

    // switched off: keyword search for everyone; an agent that picked its own service is not affected
    $embedding->update(['is_active' => false]);
    expect($embedder->target($this->agent->fresh()))->toBeNull();
    $this->agent->update(['rag' => ['mode' => 'custom', 'provider_id' => $this->provider->id, 'model' => 'nomic', 'top_k' => 4]]);
    expect($embedder->target($this->agent->fresh())['key'])->toBe("{$this->provider->id}:nomic");
});

test('the embedding agent is edited like any agent and its service form lists the installed embedding models', function () {
    $embedding = AiAgent::create(['code' => AiAgent::EMBEDDING_CODE, 'name' => 'Gömme', 'module_key' => 'embedding', 'system_instructions' => 'x', 'is_active' => true]);
    builtInEmbedding();
    AiProvider::create(['name' => 'Dahili', 'driver' => 'local', 'is_active' => true]);

    $this->actingAs($this->admin)->get(route('ai-agent.index'))
        ->assertInertia(fn ($page) => $page->where('aiProviders', fn ($providers) => collect($providers)->firstWhere('driver', 'local')['local_embedding_models'] === ['bge-m3-Q4_K_M']
            && collect($providers)->firstWhere('driver', 'local')['local_models'] === []));

    $this->actingAs($this->admin)->put(route('ai-agent.update', $embedding), [
        'code' => AiAgent::EMBEDDING_CODE, 'name' => 'Gömme', 'module_key' => 'embedding', 'system_instructions' => 'x',
        'ai_provider_id' => $this->provider->id, 'model' => 'bge-m3', 'is_active' => true,
    ])->assertSessionHasNoErrors();
    expect($embedding->fresh()->model)->toBe('bge-m3');
});

test('the minimum similarity follows the embedding model: bge-m3 scores run higher than an unknown model\'s', function () {
    expect(KnowledgeSearch::minSimilarity('bge-m3-Q4_K_M'))->toBe(0.45)
        ->and(KnowledgeSearch::minSimilarity('BGE-M3'))->toBe(0.45)
        ->and(KnowledgeSearch::minSimilarity('text-embedding-3-small'))->toBe(KnowledgeSearch::MIN_SIMILARITY);
});

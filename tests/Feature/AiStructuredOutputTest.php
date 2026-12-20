<?php

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\Capa;
use App\Models\User;
use App\Services\Ai\AgentTransfer;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\DefaultAgentCatalog;
use App\Services\Ai\OutputSchema;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

const SCHEMA = [
    ['key' => 'summary', 'label' => 'Özet', 'type' => 'text', 'required' => true, 'description' => 'Tek paragraf', 'options' => []],
    ['key' => 'risks', 'label' => 'Riskler', 'type' => 'list', 'required' => true, 'description' => null, 'options' => []],
    ['key' => 'verdict', 'label' => 'Karar', 'type' => 'enum', 'required' => true, 'description' => null, 'options' => ['Uygun', 'Uygun değil']],
    ['key' => 'score', 'label' => 'Puan', 'type' => 'number', 'required' => false, 'description' => null, 'options' => []],
    ['key' => 'urgent', 'label' => 'Acil', 'type' => 'boolean', 'required' => false, 'description' => null, 'options' => []],
];

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);
    $this->agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $this->provider->id, 'is_active' => true, 'output_schema' => SCHEMA,
    ]);
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
    Http::swap(new Factory);
});

function fakeAnswers(string ...$answers): void
{
    $queue = $answers;
    Http::fake(['localhost:11434/*' => function () use (&$queue) {
        $next = count($queue) > 1 ? array_shift($queue) : $queue[0];

        return Http::response(['message' => ['content' => $next], 'model' => 'm', 'prompt_eval_count' => 10, 'eval_count' => 5], 200);
    }]);
}

function run(): AiAgentSuggestion
{
    test()->actingAs(test()->admin);

    return app(AiSuggestionService::class)->suggest(test()->agent->fresh(), test()->capa, test()->admin, 'bağlam', null, []);
}

const GOOD = '{"summary":"Kısa özet","risks":["A","B"],"verdict":"uygun","score":"7","urgent":"true"}';

test('a valid answer becomes labelled fields and readable text', function () {
    fakeAnswers(GOOD);

    $suggestion = run();

    expect($suggestion->structured_output)->toHaveCount(5)
        ->and($suggestion->structured_output[0])->toBe(['key' => 'summary', 'label' => 'Özet', 'type' => 'text', 'value' => 'Kısa özet'])
        ->and($suggestion->structured_output[1]['value'])->toBe(['A', 'B'])
        ->and($suggestion->structured_output[2]['value'])->toBe('Uygun')   // matched to the allowed value
        ->and($suggestion->structured_output[3]['value'])->toBe(7)
        ->and($suggestion->structured_output[4]['value'])->toBeTrue()
        ->and($suggestion->response_text)->toContain('### Özet')->toContain('Kısa özet')->toContain('- A')->toContain('Evet')
        ->and($suggestion->meta)->not->toHaveKey('repairs');
});

test('the model is told the fields and a code fence or extra words around the JSON are tolerated', function () {
    fakeAnswers("Tabii:\n```json\n".GOOD."\n```\nUmarım yardımcı olur.");

    $suggestion = run();

    expect($suggestion->structured_output[0]['value'])->toBe('Kısa özet');
    Http::assertSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'Çıktı biçimi') && str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'risks'));
});

test('an answer that does not fit is sent back once and the corrected one is used', function () {
    fakeAnswers('Bu bir düz metin yanıt.', GOOD);

    $suggestion = run();

    expect($suggestion->structured_output[0]['value'])->toBe('Kısa özet')
        ->and($suggestion->meta['repairs'])->toBe(1)
        ->and($suggestion->prompt_tokens)->toBe(20);   // both calls counted
    Http::assertSentCount(2);
});

test('an answer with a missing required field or a value outside the choices is corrected', function () {
    fakeAnswers('{"summary":"x","risks":["a"],"verdict":"belki"}', GOOD);

    expect(run()->meta['repairs'])->toBe(1);

    Http::swap(new Factory);
    fakeAnswers('{"summary":"x","verdict":"Uygun"}', GOOD);

    expect(run()->meta['repairs'])->toBe(1);
});

test('an answer that is still wrong after the correction fails the run and stores nothing', function () {
    fakeAnswers('düz metin', 'yine düz metin');

    expect(fn () => run())->toThrow(RuntimeException::class, 'istenen alanlarla veremedi');
    expect(AiAgentSuggestion::count())->toBe(0);
});

test('an agent without a schema answers in free text as before', function () {
    $this->agent->update(['output_schema' => null]);
    fakeAnswers('Serbest metin yanıt.');

    $suggestion = run();

    expect($suggestion->structured_output)->toBeNull()
        ->and($suggestion->response_text)->toBe('Serbest metin yanıt.');
    Http::assertSent(fn ($request) => ! str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'Çıktı biçimi'));
});

test('the streaming endpoint delivers the fields in its final event', function () {
    $ndjson = fn (string $text) => json_encode(['message' => ['content' => $text], 'done' => false])."\n".json_encode(['done' => true, 'prompt_eval_count' => 3, 'eval_count' => 2, 'model' => 'm'])."\n";
    Http::fake(['localhost:11434/*' => Http::response($ndjson(GOOD), 200)]);

    $response = $this->actingAs($this->admin)->post(route('capa.ai-suggestion.stream', $this->capa));
    $body = $response->streamedContent();

    expect($body)->toContain('event: done')->toContain('"structured"')->toContain('Kısa özet');
});

test('the plain endpoint returns the fields and the form saves a schema in one canonical shape', function () {
    fakeAnswers(GOOD);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $this->capa))
        ->assertOk()->assertJsonPath('structured.0.label', 'Özet')->assertJsonPath('structured.2.value', 'Uygun');

    $this->put(route('ai-agent.update', $this->agent), [
        'code' => $this->agent->code, 'name' => 'DÖF', 'system_instructions' => 'talimat', 'module_key' => 'capa', 'is_active' => true,
        'output_schema' => [
            ['key' => 'a', 'label' => 'A', 'type' => 'text', 'required' => true, 'description' => null, 'options' => []],
            ['key' => 'b', 'label' => 'B', 'type' => 'enum', 'required' => false, 'options' => ['x', 'y']],
        ],
    ])->assertSessionHasNoErrors();

    $schema = $this->agent->fresh()->output_schema;
    expect($schema)->toHaveCount(2)->and(array_keys($schema[1]))->toBe(['key', 'label', 'type', 'required', 'description', 'options']);
});

test('bad schema definitions are refused by the form', function () {
    $base = ['code' => $this->agent->code, 'name' => 'DÖF', 'system_instructions' => 'talimat', 'module_key' => 'capa', 'is_active' => true];

    $this->actingAs($this->admin)->put(route('ai-agent.update', $this->agent), $base + ['output_schema' => [['key' => '1 bad', 'label' => 'A', 'type' => 'text']]])
        ->assertSessionHasErrors('output_schema.0.key');
    $this->put(route('ai-agent.update', $this->agent), $base + ['output_schema' => [['key' => 'a', 'label' => 'A', 'type' => 'matrix']]])
        ->assertSessionHasErrors('output_schema.0.type');
    $this->put(route('ai-agent.update', $this->agent), $base + ['output_schema' => [['key' => 'a', 'label' => 'A', 'type' => 'text'], ['key' => 'a', 'label' => 'B', 'type' => 'text']]])
        ->assertSessionHasErrors();
});

test('the schema is part of the agent version and a rollback brings it back', function () {
    $first = $this->agent->currentVersion();
    expect($first->output_schema)->toHaveCount(5);

    $this->agent->update(['output_schema' => null]);
    expect($this->agent->currentVersion()->output_schema)->toBeNull()->and($this->agent->versions()->count())->toBe(2);

    $this->actingAs($this->admin)->post(route('ai-agent-version.restore', $first))->assertRedirect();

    expect($this->agent->fresh()->output_schema)->toHaveCount(5);
});

test('the schema travels with an exported agent and unusable fields are dropped with a warning', function () {
    $transfer = app(AgentTransfer::class);

    expect($transfer->export($this->agent->fresh())['agent']['output_schema'])->toHaveCount(5);

    $data = $transfer->export($this->agent->fresh());
    $data['agent']['output_schema'][] = ['key' => 'x y', 'type' => 'text'];
    $parsed = $transfer->parse(json_encode($data));

    expect($parsed['agent']['output_schema'])->toHaveCount(5)->and($parsed['warnings'])->toContain('Çıktı şemasındaki geçersiz alanlar atlandı.');
});

test('the built-in job application analysis agent answers in separate fields', function () {
    $definition = collect(DefaultAgentCatalog::DEFINITIONS)->firstWhere('code', 'job-application-analysis-assistant');
    $schema = OutputSchema::from($definition['output_schema']);

    expect($schema)->not->toBeNull()
        ->and(collect($schema->toArray())->pluck('key')->all())->toBe(['summary', 'strengths', 'conflict', 'conditions', 'risks', 'questions', 'verdict', 'verdict_reason'])
        ->and(collect($schema->toArray())->firstWhere('key', 'verdict')['options'])->toContain('Görüşmeye çağrılabilir');

    $read = $schema->read(json_encode([
        'summary' => 'Profil', 'strengths' => ['a'], 'conflict' => null, 'conditions' => ['b'], 'risks' => [], 'questions' => ['q?'],
        'verdict' => 'Ek bilgi gerekli', 'verdict_reason' => 'Eksik bilgi var.',
    ]));
    expect($read['errors'])->toBe([])->and($read['entries'])->toHaveCount(8);
});

test('the stored answer lives in a text column: it is an encrypted string, which PostgreSQL refuses in a json column', function () {
    $type = collect(Schema::getColumns('ai_agent_suggestions'))->firstWhere('name', 'structured_output')['type_name'];

    expect($type)->toBeIn(['text', 'longtext']);
});

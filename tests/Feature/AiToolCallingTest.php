<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\Capa;
use App\Models\Problem;
use App\Models\User;
use App\Services\Ai\AgentTransfer;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\Tools\AiTool;
use App\Services\Ai\Tools\ToolCallLog;
use App\Services\Ai\Tools\ToolRegistry;
use App\Services\Ai\Tools\ToolSupport;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Laravel\Ai\Tools\Request as ToolRequest;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();
    Cache::flush();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->viewer = User::factory()->create();
    $this->viewer->givePermissionTo(['problem.view', 'capa.update', 'capa.view']);
    $this->blind = User::factory()->create();   // may not view problems or capas
    $this->blind->givePermissionTo('capa.update');

    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);
    $this->agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $this->provider->id, 'is_active' => true, 'tools' => ['search_problems', 'product_history'],
    ]);

    $this->problem = Problem::create([
        'title' => 'Etiket kayması', 'description' => 'Etiket 3 mm kaymış.', 'severity' => 'high', 'status' => 'open', 'problem_source_type_id' => problemSourceTypeId('internal_observation'),
        'detected_by_id' => $this->admin->id, 'detected_date' => now(), 'product_name' => 'Süt 1L', 'lot_number' => 'L-77',
    ]);
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
    Http::swap(new Factory);
});

function tool(string $key, User $user, ?ToolCallLog $log = null): AiTool
{
    return ToolRegistry::make([$key], $user, $log ?? new ToolCallLog)[0];
}

function call(AiTool $tool, array $arguments): string
{
    return (string) $tool->handle(new ToolRequest($arguments));
}

test('the tools only read: each one is a lookup with a name, a label and a description', function () {
    $catalog = ToolRegistry::catalog();

    expect(collect($catalog)->pluck('key')->all())->toBe(['search_problems', 'product_history', 'search_capas', 'get_record'])
        ->and(collect($catalog)->every(fn ($t) => $t['label'] !== '' && $t['description'] !== ''))->toBeTrue();
});

test('search finds matching nonconformities and says so when there are none', function () {
    $found = call(tool('search_problems', $this->viewer), ['query' => 'etiket']);

    expect($found)->toContain($this->problem->code)->toContain('Süt 1L')->toContain('L-77')
        ->and(call(tool('search_problems', $this->viewer), ['query' => 'yok böyle bir şey']))->toContain('bulunamadı');
});

test('the product history summarises what happened to a product', function () {
    $history = call(tool('product_history', $this->viewer), ['product' => 'Süt']);

    expect($history)->toContain('Toplam uygunsuzluk: 1')->toContain('L-77')->toContain($this->problem->code);
});

test('a tool runs with the permissions of the person asking and hands back nothing to someone who may not view', function () {
    $log = new ToolCallLog;
    $answer = call(tool('search_problems', $this->blind, $log), ['query' => 'etiket']);

    expect($answer)->toContain('yetki')->not->toContain($this->problem->code)
        ->and($log->all()[0])->toMatchArray(['tool' => 'search_problems', 'ok' => false, 'reason' => 'permission']);

    // get_record: a problem needs the problems permission, a CAPA the CAPA permission
    $this->viewer->revokePermissionTo('capa.view');
    expect(call(tool('get_record', $this->viewer), ['code' => $this->problem->code]))->toContain('Etiket kayması')
        ->and(call(tool('get_record', $this->viewer), ['code' => $this->capa->code]))->not->toContain('Hat durdu');
});

test('a failing lookup returns a plain sentence to the model instead of an error', function () {
    $log = new ToolCallLog;
    // Break the lookup by renaming the table: PostgreSQL refuses to drop it while other tables hold foreign keys to it.
    Problem::query()->getQuery()->getConnection()->statement('ALTER TABLE problems RENAME TO problems_gone');

    $answer = call(tool('search_problems', $this->viewer, $log), ['query' => 'x']);

    expect($answer)->toContain('çalışmadı')->and($log->all()[0]['reason'])->toBe('error');
});

test('calls beyond the limit are refused and what a tool returns is cut', function () {
    config(['ai.tools.max_calls' => 2]);
    $log = new ToolCallLog;
    $tool = tool('search_problems', $this->viewer, $log);

    call($tool, ['query' => 'a']);
    call($tool, ['query' => 'b']);

    expect(call($tool, ['query' => 'c']))->toContain('sınırına')->and($log->all()[2]['reason'])->toBe('limit');

    Problem::create(['title' => 'Uzun', 'description' => str_repeat('x', 5000), 'severity' => 'high', 'status' => 'open', 'problem_source_type_id' => problemSourceTypeId('internal_observation'), 'detected_by_id' => $this->admin->id, 'detected_date' => now()]);
    config(['ai.tools.max_calls' => 50]);
    expect(mb_strlen(call(tool('search_problems', $this->viewer), ['query' => 'Uzun', 'limit' => 10])))->toBeLessThanOrEqual(AiTool::MAX_RESULT_CHARS + 40);
});

test('an agent hands its tools to the model and the calls are kept with the answer', function () {
    Http::fake(['localhost:11434/api/show' => Http::response(['capabilities' => ['completion', 'tools']]), 'localhost:11434/*' => Http::response(['message' => ['content' => 'Öneri'], 'model' => 'm'], 200)]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->viewer, 'bağlam', null, []);

    Http::assertSent(fn ($request) => str_contains($request->url(), '/api/chat') && collect($request->data()['tools'] ?? [])->pluck('function.name')->sort()->values()->all() === ['product_history', 'search_problems']);
    expect($suggestion->response_text)->toBe('Öneri');
});

test('an agent without tools sends none, and a personal-data agent never gets any', function () {
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'x'], 'model' => 'm'], 200)]);
    $this->agent->update(['tools' => null]);
    app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->viewer, 'bağlam', null, []);
    Http::assertSent(fn ($request) => empty($request->data()['tools'] ?? []));

    $hr = AiAgent::create(['code' => 'hr', 'name' => 'İK', 'module_key' => 'job_application', 'system_instructions' => 'x', 'ai_provider_id' => $this->provider->id, 'tools' => ['search_problems']]);
    expect($hr->toolKeys())->toBe([]);
});

test('a model that cannot call tools is detected and the agent answers without them, with a note', function () {
    Http::fake(['localhost:11434/api/show' => Http::response(['capabilities' => ['completion']]), 'localhost:11434/*' => Http::response(['message' => ['content' => 'Araçsız'], 'model' => 'm'], 200)]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->viewer, 'bağlam', null, []);

    expect($suggestion->meta['tools_skipped'])->toBe('unsupported')->and($suggestion->toolsNotice())->toContain('desteklemiyor');
    Http::assertSent(fn ($request) => str_contains($request->url(), '/api/chat') && empty($request->data()['tools'] ?? []));
});

test('a service that refuses the tools while answering is asked again without them', function () {
    Http::fake([
        'localhost:11434/api/show' => Http::response([], 404),
        'localhost:11434/api/chat' => Http::sequence()
            ->push(['error' => 'registry.ollama.ai/library/m does not support tools'], 400)
            ->push(['message' => ['content' => 'Araçsız yanıt'], 'model' => 'm'], 200),
    ]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->viewer, 'bağlam', null, []);

    expect($suggestion->response_text)->toBe('Araçsız yanıt')->and($suggestion->meta['tools_skipped'])->toBe('refused');
});

test('the support check reads the capabilities of an Ollama model and says unknown for anything else', function () {
    Http::fake(['localhost:11434/api/show' => Http::response(['capabilities' => ['tools']])]);
    $support = app(ToolSupport::class);

    expect($support->check($this->provider, 'm'))->toBeTrue();

    $other = AiProvider::create(['name' => 'Bulut', 'driver' => 'openai', 'api_key' => 'k', 'default_model' => 'g', 'is_active' => true]);
    expect($support->check($other, 'g'))->toBeNull();
});

test('the playground shows the tool calls that were made', function () {
    // the capability check must not share (and use up) the streamed body
    Http::fake(['localhost:11434/api/show' => Http::response([], 404), 'localhost:11434/*' => Http::response(json_encode(['message' => ['content' => 'Playground'], 'done' => false])."\n".json_encode(['done' => true, 'done_reason' => 'stop', 'model' => 'm'])."\n", 200)]);

    $response = $this->actingAs($this->admin)->post(route('ai-agent.playground', $this->agent), ['context_text' => 'bağlam']);

    $body = $response->streamedContent();
    expect($body)->toContain('event: done')->toContain('tool_calls');
});

test('the form saves tool keys, refuses unknown ones and keeps them in the version history', function () {
    $base = ['code' => $this->agent->code, 'name' => 'DÖF', 'system_instructions' => 'talimat', 'module_key' => 'capa', 'is_active' => true];

    $this->actingAs($this->admin)->put(route('ai-agent.update', $this->agent), $base + ['tools' => ['search_capas', 'search_capas', 'get_record']])->assertSessionHasNoErrors();
    expect($this->agent->fresh()->tools)->toBe(['search_capas', 'get_record'])
        ->and($this->agent->currentVersion()->tools)->toBe(['search_capas', 'get_record']);

    $this->put(route('ai-agent.update', $this->agent), $base + ['tools' => ['delete_everything']])->assertSessionHasErrors('tools.0');
});

test('the index page offers the tool catalog and the export carries the tools', function () {
    $this->actingAs($this->admin)->get(route('ai-agent.index'))
        ->assertInertia(fn ($page) => $page->has('toolCatalog', 4));

    expect(app(AgentTransfer::class)->export($this->agent->fresh())['agent']['tools'])->toBe(['search_problems', 'product_history']);
});

test('a full round: the model asks for a tool, gets the result under the asker\'s permissions and answers; the call is recorded', function () {
    Http::fake([
        'localhost:11434/api/show' => Http::response(['capabilities' => ['tools']]),
        'localhost:11434/api/chat' => Http::sequence()
            ->push(['message' => ['role' => 'assistant', 'content' => '', 'tool_calls' => [['function' => ['name' => 'search_problems', 'arguments' => ['query' => 'etiket']]]]], 'done' => true, 'done_reason' => 'tool_calls', 'model' => 'm', 'prompt_eval_count' => 10, 'eval_count' => 3], 200)
            ->push(['message' => ['role' => 'assistant', 'content' => 'Benzer bir kayıt var.'], 'done' => true, 'done_reason' => 'stop', 'model' => 'm', 'prompt_eval_count' => 20, 'eval_count' => 6], 200),
    ]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->viewer, 'bağlam', null, []);

    expect($suggestion->response_text)->toBe('Benzer bir kayıt var.')
        ->and($suggestion->meta['tool_calls'])->toHaveCount(1)
        ->and($suggestion->meta['tool_calls'][0])->toMatchArray(['tool' => 'search_problems', 'ok' => true, 'arguments' => ['query' => 'etiket']])
        ->and($suggestion->prompt_tokens)->toBe(30);

    // the second request carried the tool's answer, which names the record the asker may see
    Http::assertSent(fn ($request) => str_contains($request->url(), '/api/chat') && str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), $this->problem->code));
});

test('the same round for someone who may not view problems hands the model a refusal', function () {
    Http::fake([
        'localhost:11434/api/show' => Http::response(['capabilities' => ['tools']]),
        'localhost:11434/api/chat' => Http::sequence()
            ->push(['message' => ['role' => 'assistant', 'content' => '', 'tool_calls' => [['function' => ['name' => 'search_problems', 'arguments' => ['query' => 'etiket']]]]], 'done' => true, 'done_reason' => 'tool_calls', 'model' => 'm'], 200)
            ->push(['message' => ['role' => 'assistant', 'content' => 'Bilgi alınamadı.'], 'done' => true, 'done_reason' => 'stop', 'model' => 'm'], 200),
    ]);

    $suggestion = app(AiSuggestionService::class)->suggest($this->agent->fresh(), $this->capa, $this->blind, 'bağlam', null, []);

    expect($suggestion->meta['tool_calls'][0])->toMatchArray(['ok' => false, 'reason' => 'permission']);
    Http::assertNotSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), $this->problem->code));
});

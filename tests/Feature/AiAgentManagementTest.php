<?php

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\Capa;
use App\Models\Problem;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\DynamicAgent;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');

    $this->employee = User::factory()->create();
    $this->employee->assignRole(RoleTemplates::defaultEmployeeRole());
});

test('only a Sistem Yöneticisi can manage AI services', function () {
    $this->actingAs($this->employee)->get(route('ai-provider.index'))->assertForbidden();

    $this->actingAs($this->admin)->post(route('ai-provider.store'), [
        'name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test', 'default_model' => 'gpt-5',
    ])->assertSessionHasNoErrors();

    $provider = AiProvider::firstOrFail();
    expect($provider->api_key)->toBe('sk-test')->and($provider->toArray())->not->toHaveKey('api_key');
});

test('a blank api_key on update keeps the stored one', function () {
    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-original']);

    $this->actingAs($this->admin)->put(route('ai-provider.update', $provider), [
        'name' => 'OpenAI (güncel)', 'driver' => 'openai', 'api_key' => '',
    ])->assertSessionHasNoErrors();

    expect($provider->fresh())
        ->name->toBe('OpenAI (güncel)')
        ->api_key->toBe('sk-original');
});

test('a provider with agents cannot be deleted', function () {
    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test']);
    AiAgent::create(['code' => 'x', 'name' => 'X', 'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id]);

    $this->actingAs($this->admin)->delete(route('ai-provider.destroy', $provider))->assertSessionHasNoErrors();

    expect(AiProvider::find($provider->id))->not->toBeNull();
});

test('an admin can create, default-exclusivity and delete an AI agent', function () {
    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-one', 'name' => 'Ajan 1', 'system_instructions' => 'talimat metni', 'is_default' => true,
    ])->assertSessionHasNoErrors();
    $one = AiAgent::where('code', 'agent-one')->firstOrFail();
    expect($one->is_default)->toBeTrue();

    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-two', 'name' => 'Ajan 2', 'system_instructions' => 'talimat metni', 'is_default' => true,
    ])->assertSessionHasNoErrors();

    // Only the most recently made default stays default
    expect($one->fresh()->is_default)->toBeFalse();

    $this->actingAs($this->admin)->delete(route('ai-agent.destroy', $one))->assertSessionHasNoErrors();
    expect(AiAgent::find($one->id))->toBeNull();
});

test('module_key only accepts the modules an AI-suggest button actually looks up', function () {
    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-bad-module', 'name' => 'Ajan', 'system_instructions' => 'x', 'module_key' => 'bu-boyle-bir-modul-yok',
    ])->assertSessionHasErrors('module_key');

    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-good-module', 'name' => 'Ajan', 'system_instructions' => 'x', 'module_key' => 'capa',
    ])->assertSessionHasNoErrors();

    expect(AiAgent::where('code', 'agent-good-module')->firstOrFail()->module_key)->toBe('capa');
});

test('a required-field error names the field in Turkish, not its raw column name', function () {
    $response = $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-no-instructions', 'name' => 'Ajan',
    ]);

    $response->assertSessionHasErrors('system_instructions');
    expect(session('errors')->first('system_instructions'))->toBe('sistem talimatı alanı gereklidir.');
});

test('a protected agent cannot be deleted', function () {
    $agent = AiAgent::create(['code' => 'protected-one', 'name' => 'Korumalı', 'system_instructions' => 'x', 'is_protected' => true]);

    $this->actingAs($this->admin)->delete(route('ai-agent.destroy', $agent))->assertSessionHasNoErrors();

    expect(AiAgent::find($agent->id))->not->toBeNull();
});

test('an admin manages an agent\'s memory and knowledge base entries', function () {
    $agent = AiAgent::create(['code' => 'ctx', 'name' => 'Ctx', 'system_instructions' => 'x']);

    $this->actingAs($this->admin)->post(route('ai-agent-context.store', $agent), [
        'type' => 'memory', 'title' => 'Örnek', 'content' => 'Geçmişte faydalı bulunan öneri.',
    ])->assertSessionHasNoErrors();

    $context = $agent->contexts()->firstOrFail();
    expect($context->type)->toBe('memory');

    $this->actingAs($this->admin)->put(route('ai-agent-context.update', $context), [
        'type' => 'memory', 'title' => 'Örnek (güncel)', 'content' => 'Güncellendi.',
    ])->assertSessionHasNoErrors();
    expect($context->fresh()->title)->toBe('Örnek (güncel)');

    $this->actingAs($this->admin)->delete(route('ai-agent-context.destroy', $context))->assertSessionHasNoErrors();
    expect($agent->contexts()->count())->toBe(0);
});

test('a regular agent cannot claim a code reserved for a built-in default', function () {
    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'general-assistant', 'name' => 'Ajan', 'system_instructions' => 'x',
    ])->assertSessionHasErrors('code');

    $agent = AiAgent::create(['code' => 'agent-own-code', 'name' => 'Ajan', 'system_instructions' => 'x']);
    $this->actingAs($this->admin)->put(route('ai-agent.update', $agent), [
        'code' => 'capa-solution-assistant', 'name' => 'Ajan', 'system_instructions' => 'x',
    ])->assertSessionHasErrors('code');
});

test('updating a protected agent while keeping its own reserved code still works', function () {
    $agent = AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'system_instructions' => 'x', 'is_protected' => true]);

    $this->actingAs($this->admin)->put(route('ai-agent.update', $agent), [
        'code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı (güncel)', 'system_instructions' => 'x',
    ])->assertSessionHasNoErrors();

    expect($agent->fresh()->name)->toBe('DÖF Asistanı (güncel)');
});

test('restoring a default agent recreates it from the built-in catalog, even if it was edited or deleted', function () {
    $agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'Bozulmuş İsim', 'module_key' => null,
        'system_instructions' => 'kullanıcı değiştirdi', 'is_protected' => true,
    ]);
    $agent->delete();

    $this->actingAs($this->employee)->post(route('ai-agent.restore-defaults'), [
        'code' => 'capa-solution-assistant',
    ])->assertForbidden();

    $this->actingAs($this->admin)->post(route('ai-agent.restore-defaults'), [
        'code' => 'capa-solution-assistant',
    ])->assertSessionHasNoErrors();

    $restored = AiAgent::where('code', 'capa-solution-assistant')->firstOrFail();
    expect($restored->trashed())->toBeFalse()
        ->and($restored->name)->toBe('DÖF Çözüm Önerisi Asistanı')
        ->and($restored->module_key)->toBe('capa')
        ->and($restored->is_protected)->toBeTrue()
        ->and($restored->is_active)->toBeTrue();
});

test('top_p is validated and stored alongside temperature', function () {
    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-bad-top-p', 'name' => 'Ajan', 'system_instructions' => 'x', 'top_p' => 1.5,
    ])->assertSessionHasErrors('top_p');

    $this->actingAs($this->admin)->post(route('ai-agent.store'), [
        'code' => 'agent-good-top-p', 'name' => 'Ajan', 'system_instructions' => 'x', 'temperature' => 0.4, 'top_p' => 0.9,
    ])->assertSessionHasNoErrors();

    expect(AiAgent::where('code', 'agent-good-top-p')->firstOrFail())
        ->temperature->toBe(0.4)
        ->top_p->toBe(0.9);
});

test('restoring an unknown code is rejected', function () {
    $this->actingAs($this->admin)->post(route('ai-agent.restore-defaults'), [
        'code' => 'bu-boyle-bir-ajan-yok',
    ])->assertSessionHasErrors('code');
});

function createCapa(User $user): Capa
{
    return Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $user->id, 'responsible_id' => $user->id, 'due_date' => now()->addWeek(),
    ]);
}

function createProblem(User $user): Problem
{
    return Problem::create([
        'title' => 'Yanlış ürün etiketi', 'description' => 'Sevkiyatta yanlış ürün etiketi kullanıldı.',
        'problem_source_type_id' => problemSourceTypeId('internal_observation'),
        'severity' => 'medium', 'detected_by_id' => $user->id, 'detected_date' => '2026-12-01',
    ]);
}

test('the suggestion endpoint refuses when no agent at all is defined', function () {
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Tanımlı bir AI ajanı yok.');
});

test('the suggestion endpoint falls back to the general agent when the module has none of its own', function () {
    DynamicAgent::fake(['Genel ajan önerisi.']);

    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test']);
    $general = AiAgent::create([
        'code' => 'general-assistant', 'name' => 'Genel', 'module_key' => null,
        'system_instructions' => 'x', 'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();

    $response->assertJsonPath('response_text', 'Genel ajan önerisi.');
    expect(AiAgentSuggestion::firstOrFail()->ai_agent_id)->toBe($general->id);
});

test('a module-specific agent is preferred over the general one when both exist', function () {
    DynamicAgent::fake(['DÖF ajanı önerisi.']);

    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test']);
    AiAgent::create(['code' => 'general-assistant', 'name' => 'Genel', 'module_key' => null, 'system_instructions' => 'x', 'ai_provider_id' => $provider->id, 'is_active' => true]);
    $capaAgent = AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF', 'module_key' => 'capa', 'system_instructions' => 'x', 'ai_provider_id' => $provider->id, 'is_active' => true]);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();

    $response->assertJsonPath('response_text', 'DÖF ajanı önerisi.');
    expect(AiAgentSuggestion::firstOrFail()->ai_agent_id)->toBe($capaAgent->id);
});

test('the suggestion endpoint refuses when the agent has no provider assigned', function () {
    AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'x', 'is_active' => true]);
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Bu ajana bir AI servisi atanmamış.');
});

test('a suggestion is generated, logged and can receive feedback', function () {
    DynamicAgent::fake(['Olası kök neden: operatör hatası. Önerilen aksiyon: eğitim.']);

    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test', 'default_model' => 'gpt-5']);
    $agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa',
        'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [
        'instruction_note' => 'Üretim hattı açısından değerlendir.',
        'target_fields' => ['root_cause'],
    ])->assertOk();

    $response->assertJsonPath('response_text', 'Olası kök neden: operatör hatası. Önerilen aksiyon: eğitim.');

    $suggestion = AiAgentSuggestion::firstOrFail();
    expect($suggestion->ai_agent_id)->toBe($agent->id)
        ->and($suggestion->suggestable_id)->toBe($capa->id)
        ->and($suggestion->suggestable_type)->toBe($capa->getMorphClass())
        ->and($suggestion->target_fields)->toBe(['root_cause'])
        ->and($suggestion->feedback)->toBeNull();

    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.feedback', $suggestion), [
        'feedback' => 'useful',
    ])->assertOk();

    expect($suggestion->fresh()->feedback)->toBe('useful');
});

test('a suggestion still reaches the right endpoint when the provider was saved with a mismatched driver/base_url shape', function () {
    // The provider was set up for an ollama driver but with an LM-Studio-style
    // "/v1" address; the real chat call must still hit plain "api/chat", not
    // "/v1/api/chat" (see LocalAiModelQueryService::forDriver()).
    Http::fake([
        'localhost:1234/api/chat' => Http::response(['message' => ['content' => 'Olası kök neden: operatör hatası.'], 'model' => 'llama3'], 200),
    ]);

    $provider = AiProvider::create(['name' => 'Ev Sunucusu', 'driver' => 'ollama', 'base_url' => 'http://localhost:1234/v1', 'default_model' => 'llama3']);
    AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true]);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();

    $response->assertJsonPath('response_text', 'Olası kök neden: operatör hatası.');
});

test('a manual api_schema override makes an ollama-driver provider actually speak the OpenAI-compatible protocol', function () {
    // The provider is still labeled "ollama", but the real server at this address only
    // understands the OpenAI-compatible chat/completions shape (e.g. LM Studio); the admin
    // overrides api_schema by hand because auto-detection picked the wrong one.
    Http::fake([
        'localhost:1234/v1/chat/completions' => Http::response([
            'choices' => [['message' => ['content' => 'Olası kök neden: operatör hatası.'], 'finish_reason' => 'stop']],
            'model' => 'llama3',
        ], 200),
    ]);

    $provider = AiProvider::create(['name' => 'Ev Sunucusu', 'driver' => 'ollama', 'api_schema' => 'openai-compatible', 'base_url' => 'http://localhost:1234', 'default_model' => 'llama3']);
    AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true]);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();

    $response->assertJsonPath('response_text', 'Olası kök neden: operatör hatası.');
});

test('the suggestion endpoint reports a clean error instead of a server error when the AI service itself rejects the call', function () {
    Http::fake([
        'localhost:1234/api/chat' => Http::response(['error' => 'Unexpected endpoint or method. Returning 200 anyway'], 200),
    ]);

    $provider = AiProvider::create(['name' => 'Ev Sunucusu', 'driver' => 'ollama', 'base_url' => 'http://localhost:1234/v1', 'default_model' => 'llama3']);
    AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true]);
    $capa = createCapa($this->admin);

    // The /v1 normalization fix already prevents this specific bad-url case, so force
    // the underlying AI error directly by having the real request still fail.
    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])
        ->assertStatus(422)
        ->assertJsonPath('message', 'AI servisinden yanıt alınamadı: Ollama Error: Unexpected endpoint or method. Returning 200 anyway');
});

test('AiSuggestionService builds a suggestion directly from a problem record', function () {
    DynamicAgent::fake(['Test önerisi.']);

    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test']);
    $agent = AiAgent::create(['code' => 'general-assistant', 'name' => 'Genel', 'system_instructions' => 'x', 'ai_provider_id' => $provider->id]);
    $problem = createProblem($this->admin);

    $suggestion = app(AiSuggestionService::class)->suggest(
        $agent, $problem, $this->admin, 'Başlık: test', null, []
    );

    expect($suggestion->response_text)->toBe('Test önerisi.');
});

test('a local driver requires a host address', function () {
    $this->actingAs($this->admin)->post(route('ai-provider.store'), [
        'name' => 'Ev Sunucusu', 'driver' => 'ollama',
    ])->assertSessionHasErrors('base_url');

    $this->actingAs($this->admin)->post(route('ai-provider.store'), [
        'name' => 'Ev Sunucusu', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434',
    ])->assertSessionHasNoErrors();
});

test('querying models lists what a local server has loaded, for Ollama and an OpenAI-compatible server alike', function () {
    Http::fake([
        'localhost:11434/api/tags' => Http::response(['models' => [['name' => 'llama3:8b'], ['name' => 'mistral:7b']]]),
        'localhost:1234/v1/models' => Http::response(['data' => [['id' => 'local-model-a'], ['id' => 'local-model-b']]]),
    ]);

    $this->actingAs($this->admin)->postJson(route('ai-provider.query-models'), [
        'driver' => 'ollama', 'base_url' => 'http://localhost:11434',
    ])->assertOk()->assertJson(['models' => ['llama3:8b', 'mistral:7b'], 'schema' => 'ollama']);

    $this->actingAs($this->admin)->postJson(route('ai-provider.query-models'), [
        'driver' => 'openai-compatible', 'base_url' => 'http://localhost:1234/v1',
    ])->assertOk()->assertJson(['models' => ['local-model-a', 'local-model-b']]);

    $this->actingAs($this->employee)->postJson(route('ai-provider.query-models'), [
        'driver' => 'ollama', 'base_url' => 'http://localhost:11434',
    ])->assertForbidden();
});

test('querying models falls back to the other shape when the wrong local driver was picked', function () {
    // The user picked "ollama" but the address is actually an LM Studio (OpenAI-compatible) server,
    // and did not type the "/v1" suffix — both must still resolve to a model list.
    Http::fake([
        'localhost:1234/api/tags' => Http::response(['error' => 'Unexpected endpoint or method. Returning 200 anyway'], 200),
        'localhost:1234/v1/models' => Http::response(['data' => [['id' => 'qwen-local']]]),
    ]);

    $this->actingAs($this->admin)->postJson(route('ai-provider.query-models'), [
        'driver' => 'ollama', 'base_url' => 'http://localhost:1234',
    ])->assertOk()->assertJson(['models' => ['qwen-local'], 'schema' => 'openai-compatible']);
});

test('querying models reports a clear error when the local server is unreachable', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(null, 500)]);

    $this->actingAs($this->admin)->postJson(route('ai-provider.query-models'), [
        'driver' => 'ollama', 'base_url' => 'http://localhost:11434',
    ])->assertStatus(422)->assertJsonStructure(['message']);
});

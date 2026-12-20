<?php

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\Problem;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\DynamicAgent;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\File;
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

test('applying a suggestion to a form field is recorded with whether it was edited', function () {
    $capa = createCapa($this->admin);
    $suggestion = AiAgentSuggestion::create([
        'suggestable_type' => $capa->getMorphClass(), 'suggestable_id' => $capa->id,
        'requested_by_id' => $this->admin->id, 'response_text' => 'Kök neden: x', 'target_fields' => ['root_cause'],
    ]);

    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $suggestion), ['field' => 'root_cause', 'edited' => false])
        ->assertOk()
        ->assertJsonPath('applied_fields.0.field', 'root_cause')
        ->assertJsonPath('applied_fields.0.edited', false)
        ->assertJsonPath('applied_fields.0.applied_by_id', $this->admin->id);

    // applying the same field again replaces its entry instead of piling up
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $suggestion), ['field' => 'root_cause', 'edited' => true])->assertOk();

    $applied = $suggestion->fresh()->applied_fields;
    expect($applied)->toHaveCount(1)
        ->and($applied[0]['edited'])->toBeTrue()
        ->and($applied[0]['applied_at'])->not->toBeEmpty()
        // the text itself is never copied into the log
        ->and($applied[0])->not->toHaveKey('text');
});

test('a field the module never offered cannot be claimed as applied', function () {
    $capa = createCapa($this->admin);
    $problem = createProblem($this->admin);
    $forCapa = AiAgentSuggestion::create(['suggestable_type' => $capa->getMorphClass(), 'suggestable_id' => $capa->id, 'requested_by_id' => $this->admin->id, 'response_text' => 'x']);
    $forProblem = AiAgentSuggestion::create(['suggestable_type' => $problem->getMorphClass(), 'suggestable_id' => $problem->id, 'requested_by_id' => $this->admin->id, 'response_text' => 'x']);

    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $forCapa), ['field' => 'title', 'edited' => false])->assertUnprocessable();
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $forCapa), ['field' => 'description', 'edited' => false])->assertUnprocessable();
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $forProblem), ['field' => 'description', 'edited' => false])->assertOk();
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $forProblem), ['edited' => false])->assertUnprocessable();

    expect($forCapa->fresh()->applied_fields)->toBeNull();
});

test('only the person who asked for a suggestion (or a super admin) can record applying it', function () {
    $capa = createCapa($this->admin);
    $suggestion = AiAgentSuggestion::create([
        'suggestable_type' => $capa->getMorphClass(), 'suggestable_id' => $capa->id,
        'requested_by_id' => $this->employee->id, 'response_text' => 'x',
    ]);
    $stranger = User::factory()->create();
    $stranger->assignRole(RoleTemplates::defaultEmployeeRole());

    $this->actingAs($stranger)->patchJson(route('ai-agent-suggestion.apply', $suggestion), ['field' => 'root_cause', 'edited' => false])->assertForbidden();
    $this->actingAs($this->employee)->patchJson(route('ai-agent-suggestion.apply', $suggestion), ['field' => 'root_cause', 'edited' => false])->assertOk();
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.apply', $suggestion), ['field' => 'root_cause', 'edited' => true])->assertOk();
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
        ->assertJsonPath('message', fn ($message) => str_contains($message, 'AI servisinden yanıt alınamadı.') && str_contains($message, 'Ayrıntı: Ollama Error: Unexpected endpoint or method'));

    // an ordinary user gets the plain sentence only (the service's own text is for system administrators)
    $this->employee->givePermissionTo('capa.update');
    $this->actingAs($this->employee)->postJson(route('capa.ai-suggestion', $capa), [])
        ->assertStatus(422)
        ->assertJsonPath('message', fn ($message) => str_contains($message, 'AI servisinden yanıt alınamadı.') && ! str_contains($message, 'Ollama'));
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

test('a suggestion can be streamed: the pieces arrive, then the stored suggestion', function () {
    DynamicAgent::fake(['Olası kök neden: operatör hatası.']);

    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test', 'default_model' => 'gpt-5']);
    $agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa',
        'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->post(route('capa.ai-suggestion.stream', $capa))->assertOk();
    $content = $response->streamedContent();

    expect($content)->toContain('event: status')->toContain('event: delta')->toContain('event: done');
    $suggestion = AiAgentSuggestion::sole();
    expect($suggestion->ai_agent_id)->toBe($agent->id)
        ->and($suggestion->response_text)->toBe('Olası kök neden: operatör hatası.')
        ->and($content)->toContain('"id":'.$suggestion->id);
});

test('the streamed suggestion refuses like the plain one when there is no agent or no provider', function () {
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion.stream', $capa), [])
        ->assertStatus(422)->assertJsonPath('message', 'Tanımlı bir AI ajanı yok.');

    AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'x', 'is_active' => true]);
    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion.stream', $capa), [])
        ->assertStatus(422)->assertJsonPath('message', 'Bu ajana bir AI servisi atanmamış.');
});

test('the agents page hands over every agent for the card view, not just the first table page', function () {
    $provider = AiProvider::create(['name' => 'Servis', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);
    foreach (range(1, 14) as $i) {
        AiAgent::create(['code' => "agent-$i", 'name' => sprintf('Ajan %02d', $i), 'system_instructions' => 'x', 'ai_provider_id' => $provider->id, 'is_active' => $i % 2 === 0]);
    }

    $this->actingAs($this->admin)->get(route('ai-agent.index'))
        ->assertInertia(fn ($page) => $page
            ->has('tableData.data', 10)
            ->has('agents', AiAgent::count())
            ->where('agents', fn ($agents) => collect($agents)->filter(fn ($agent) => str_starts_with($agent['code'], 'agent-'))->count() === 14
                && collect($agents)->firstWhere('code', 'agent-1')['is_active'] === false
                && collect($agents)->firstWhere('code', 'agent-2')['ai_provider_id'] === $provider->id));
});

/** A local Ollama service answering with the given pieces, and an agent on it. */
function playgroundAgent(array $attributes = [], array $pieces = ['Olası ', 'kök neden.']): AiAgent
{
    $lines = collect($pieces)->map(fn ($piece) => json_encode(['model' => 'llama3.1:8b', 'message' => ['role' => 'assistant', 'content' => $piece], 'done' => false]));
    $lines->push(json_encode(['model' => 'llama3.1:8b', 'message' => ['role' => 'assistant', 'content' => ''], 'done' => true, 'done_reason' => 'stop', 'prompt_eval_count' => 80, 'eval_count' => 12]));
    Http::fake(['localhost:11434/api/chat' => Http::response($lines->implode("\n")."\n", 200)]);

    $provider = AiProvider::create(['name' => 'Yerel Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1:8b']);

    return AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa',
        'system_instructions' => 'Kayıtlı talimat', 'ai_provider_id' => $provider->id, 'is_active' => true,
        ...$attributes,
    ]);
}

/** The server-sent events of a streamed response as [event, data] pairs. */
function playgroundEvents($response): array
{
    return collect(preg_split("/\n\n/", trim($response->streamedContent())))->filter()->map(function ($block) {
        preg_match('/^event: (.+)$/m', $block, $event);
        preg_match('/^data: (.+)$/m', $block, $data);

        return [$event[1] ?? null, json_decode($data[1] ?? 'null', true)];
    })->values()->all();
}

test('the test area runs an agent on a sample record and saves nothing', function () {
    $agent = playgroundAgent();
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), ['record_id' => $capa->id, 'instruction_note' => 'Kısa tut.'])->assertOk();
    $events = playgroundEvents($response);

    expect(collect($events)->pluck(0)->all())->toBe(['status', 'status', 'delta', 'delta', 'done'])
        ->and($events[0][1]['state'])->toBe('preparing')
        ->and($events[1][1]['prompt']['system'])->toBe('Kayıtlı talimat')
        ->and($events[1][1]['prompt']['user'])->toContain('Etiket hatası')->toContain('Kısa tut.')
        ->and($events[4][1])->toMatchArray([
            'response_text' => 'Olası kök neden.', 'prompt_tokens' => 80, 'completion_tokens' => 12,
            'provider' => 'Yerel Ollama', 'model' => 'llama3.1:8b',
        ])->and($events[4][1]['duration_ms'])->toBeInt();

    // a test run leaves no trace: no suggestion, record untouched
    expect(AiAgentSuggestion::count())->toBe(0)
        ->and($capa->fresh()->root_cause)->toBe($capa->root_cause);
});

test('an unsaved draft is tried instead of the stored instructions, without changing the agent', function () {
    $agent = playgroundAgent();

    $this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), ['context_text' => 'Örnek metin', 'draft' => ['system_instructions' => 'Taslak talimat']])->assertOk()->streamedContent();

    Http::assertSent(fn ($request) => str_contains($request->body(), 'Taslak talimat') && ! str_contains($request->body(), 'tl\u0131 talimat'));
    expect($agent->fresh()->system_instructions)->toBe('Kayıtlı talimat');
});

test('active memory and knowledge entries are part of what the model is told, inactive ones are not', function () {
    $agent = playgroundAgent();
    $agent->contexts()->create(['type' => 'memory', 'title' => 'Geçmiş örnek', 'content' => 'Etiket hataları genelde vardiya değişiminde olur.', 'sort_order' => 1, 'is_active' => true]);
    $agent->contexts()->create(['type' => 'knowledge', 'title' => 'ISO 9001 notu', 'content' => 'Madde 10.2 uygunsuzluk ve düzeltici faaliyet.', 'sort_order' => 1, 'is_active' => true]);
    $agent->contexts()->create(['type' => 'memory', 'title' => 'Kapalı kayıt', 'content' => 'GIZLI-PASIF', 'sort_order' => 2, 'is_active' => false]);
    $capa = createCapa($this->admin);

    $events = playgroundEvents($this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), ['record_id' => $capa->id]));

    $system = $events[1][1]['prompt']['system'];
    expect($system)->toStartWith('Kayıtlı talimat')
        ->toContain('Hafıza')->toContain('vardiya değişiminde')
        ->toContain('Bilgi tabanı')->toContain('Madde 10.2')
        ->not->toContain('GIZLI-PASIF');

    // the real suggestion uses the very same instructions
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'llama3.1:8b'], 200)]);
    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();
    // (the request body is JSON: Turkish letters are escaped there, so ASCII words are matched)
    Http::assertSent(fn ($request) => str_contains($request->body(), 'vardiya') && ! str_contains($request->body(), 'GIZLI-PASIF'));
});

test('the prompt is shown masked on screen but reaches the model as written', function () {
    $agent = playgroundAgent();

    $events = playgroundEvents($this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), [
        'context_text' => 'Şikayet eden: ali@example.com, tel 0532 111 22 33, T.C. 12345678901',
    ]));

    $shown = $events[1][1]['prompt']['user'];
    expect($shown)->toContain('[E-POSTA]')->toContain('[TELEFON]')->toContain('[KİMLİK NO]')
        ->not->toContain('ali@example.com')->not->toContain('12345678901');
    Http::assertSent(fn ($request) => str_contains($request->body(), 'ali@example.com'));
});

test('the test area needs a record or some text, and an agent with a service', function () {
    $agent = playgroundAgent();

    $this->actingAs($this->admin)->postJson(route('ai-agent.playground', $agent), [])
        ->assertStatus(422)->assertJsonPath('message', 'Test için bir örnek kayıt seçin veya bir metin yazın.');
    $this->actingAs($this->admin)->postJson(route('ai-agent.playground', $agent), ['record_id' => 999999])
        ->assertStatus(422);

    $agent->update(['ai_provider_id' => null]);
    $this->actingAs($this->admin)->postJson(route('ai-agent.playground', $agent->fresh()), ['context_text' => 'x'])
        ->assertStatus(422)->assertJsonPath('message', 'Bu ajana bir AI servisi atanmamış.');
});

test('an agent for personal data on an outside service is not tested without the acknowledgement', function () {
    Http::fake();
    $provider = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test', 'default_model' => 'gpt-5']);
    $agent = AiAgent::create(['code' => 'job-app', 'name' => 'Aday', 'module_key' => 'job_application', 'system_instructions' => 'x', 'ai_provider_id' => $provider->id, 'is_active' => true]);

    $this->actingAs($this->admin)->postJson(route('ai-agent.playground', $agent), ['context_text' => 'Ayşe Yılmaz CV'])
        ->assertStatus(422)->assertJsonPath('requires_acknowledgement', true);
    Http::assertNothingSent();
});

test('only someone who may edit agents can use the test area, and the show page offers sample records', function () {
    $agent = playgroundAgent();
    $capa = createCapa($this->admin);

    $this->actingAs($this->employee)->postJson(route('ai-agent.playground', $agent), ['context_text' => 'x'])->assertForbidden();

    $this->actingAs($this->admin)->get(route('ai-agent.show', $agent))
        ->assertInertia(fn ($page) => $page->where('playgroundRecords.0.id', $capa->id)->where('playgroundRecords.0.label', fn ($label) => str_contains($label, 'Etiket hatası')));
});

test('every change to what an agent is makes a new version, and unrelated changes do not', function () {
    $this->actingAs($this->admin);
    $agent = AiAgent::create(['code' => 'versioned', 'name' => 'Sürümlü', 'system_instructions' => 'Birinci talimat', 'temperature' => 0.3, 'is_active' => true]);

    expect($agent->versions)->toHaveCount(1)
        ->and($agent->versions->first()->version)->toBe(1)
        ->and($agent->versions->first()->change_note)->toBe('İlk sürüm')
        ->and($agent->versions->first()->created_by_id)->toBe($this->admin->id);

    // name, default flag and status are not part of how the agent behaves
    $agent->update(['name' => 'Yeni ad', 'is_default' => true, 'is_active' => false]);
    expect($agent->versions()->count())->toBe(1);

    $agent->update(['system_instructions' => 'İkinci talimat']);
    $agent->update(['temperature' => 0.7]);
    $agent->update(['model' => 'llama3.1:8b']);

    $versions = $agent->versions()->get();
    expect($versions->pluck('version')->all())->toBe([4, 3, 2, 1])
        ->and($versions->firstWhere('version', 2)->system_instructions)->toBe('İkinci talimat')
        ->and($versions->firstWhere('version', 2)->temperature)->toBe(0.3)
        ->and($versions->firstWhere('version', 3)->temperature)->toBe(0.7)
        ->and($versions->firstWhere('version', 1)->system_instructions)->toBe('Birinci talimat');

    // saving without changing anything adds nothing
    $agent->update(['system_instructions' => 'İkinci talimat']);
    expect($agent->versions()->count())->toBe(4);
});

test('memory and knowledge entries are part of the version', function () {
    $this->actingAs($this->admin);
    $agent = AiAgent::create(['code' => 'versioned', 'name' => 'Sürümlü', 'system_instructions' => 'x', 'is_active' => true]);

    $entry = $agent->contexts()->create(['type' => 'memory', 'title' => 'Örnek', 'content' => 'Bir', 'sort_order' => 0, 'is_active' => true]);
    $entry->update(['content' => 'İki']);
    $entry->delete();

    $versions = $agent->versions()->get()->keyBy('version');
    expect($versions)->toHaveCount(4)
        ->and($versions[2]->contexts)->toHaveCount(1)
        ->and($versions[2]->contexts[0]['content'])->toBe('Bir')
        ->and($versions[3]->contexts[0]['content'])->toBe('İki')
        ->and($versions[4]->contexts)->toBe([]);
});

test('a suggestion keeps the version of the agent that wrote it', function () {
    $agent = playgroundAgent();
    $capa = createCapa($this->admin);
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'llama3.1:8b'], 200)]);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();
    $agent->update(['system_instructions' => 'Değişen talimat']);
    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();

    [$first, $second] = AiAgentSuggestion::orderBy('id')->get()->all();
    expect($first->agentVersion->version)->toBe(1)
        ->and($first->agentVersion->system_instructions)->toBe('Kayıtlı talimat')
        ->and($second->agentVersion->version)->toBe(2)
        ->and($second->agentVersion->system_instructions)->toBe('Değişen talimat');
});

test('rolling back restores instructions and memory as a new version, and history stays', function () {
    $this->actingAs($this->admin);
    $agent = AiAgent::create(['code' => 'versioned', 'name' => 'Sürümlü', 'system_instructions' => 'Eski talimat', 'temperature' => 0.2, 'is_active' => true]);
    $agent->contexts()->create(['type' => 'memory', 'title' => 'Eski hafıza', 'content' => 'a', 'sort_order' => 0, 'is_active' => true]);
    $old = $agent->versions()->where('version', 2)->first();

    $agent->update(['system_instructions' => 'Yeni talimat', 'temperature' => 0.9]);
    $agent->contexts()->delete();
    $agent->contexts()->create(['type' => 'knowledge', 'title' => 'Yeni bilgi', 'content' => 'b', 'sort_order' => 0, 'is_active' => true]);
    $before = $agent->versions()->count();

    $this->post(route('ai-agent-version.restore', $old))->assertRedirect();

    $agent->refresh();
    expect($agent->system_instructions)->toBe('Eski talimat')
        ->and($agent->temperature)->toBe(0.2)
        ->and($agent->contexts()->pluck('title')->all())->toBe(['Eski hafıza']);

    $latest = $agent->versions()->first();
    expect($agent->versions()->count())->toBe($before + 1)
        ->and($latest->change_note)->toBe('v2 sürümüne geri dönüldü')
        ->and($latest->system_instructions)->toBe('Eski talimat')
        // nothing that was there before has been rewritten
        ->and($agent->versions()->where('version', 2)->first()->system_instructions)->toBe('Eski talimat');

    // rolling back to what the agent already is changes nothing
    $this->post(route('ai-agent-version.restore', $latest))->assertRedirect();
    expect($agent->versions()->count())->toBe($before + 1);
});

test('the version history is on the agent page, and only agent editors can roll back', function () {
    $agent = playgroundAgent();
    $agent->update(['system_instructions' => 'Başka']);

    $this->actingAs($this->admin)->get(route('ai-agent.show', $agent))
        ->assertInertia(fn ($page) => $page->has('versions', 2)->where('versions.0.version', 2)->where('versions.1.version', 1));

    $this->actingAs($this->employee)->post(route('ai-agent-version.restore', $agent->versions()->first()))->assertForbidden();
    expect($agent->fresh()->system_instructions)->toBe('Başka');
});

test('trying an agent in the test area does not make versions', function () {
    $agent = playgroundAgent();

    $this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), ['context_text' => 'x', 'draft' => ['system_instructions' => 'Taslak']])->streamedContent();

    expect($agent->versions()->count())->toBe(1);
});

test('agents that existed before versioning started their history from what they were', function () {
    // the built-in agents are created by older migrations, before the versions table exists
    expect(AiAgent::count())->toBeGreaterThan(0)
        ->and(AiAgent::doesntHave('versions')->count())->toBe(0);
});

test('a draft is saved apart from the live agent and only the test area runs it', function () {
    $agent = playgroundAgent();
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->put(route('ai-agent.draft.save', $agent), [
        'system_instructions' => 'Taslak talimat', 'model' => 'qwen2.5:7b', 'temperature' => 0.9, 'top_p' => null, 'max_tokens' => 500,
    ])->assertRedirect();

    $agent->refresh();
    expect($agent->hasDraft())->toBeTrue()
        ->and($agent->draft['system_instructions'])->toBe('Taslak talimat')
        ->and($agent->draft['saved_by'])->toBe($this->admin->name)
        // the live agent is untouched, and a draft is not a version
        ->and($agent->system_instructions)->toBe('Kayıtlı talimat')
        ->and($agent->model)->toBeNull()
        ->and($agent->versions()->count())->toBe(1);

    // a real suggestion still runs on the live instructions
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'llama3.1:8b'], 200)]);
    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();
    Http::assertSent(fn ($request) => ! str_contains($request->body(), 'Taslak talimat') && str_contains($request->body(), 'llama3.1:8b'));

    // the test area runs the draft as it was saved, with its model and settings
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response("{\"model\":\"qwen2.5:7b\",\"message\":{\"content\":\"x\"},\"done\":true}\n", 200)]);
    $this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), ['context_text' => 'Örnek', 'draft' => $agent->draft])->streamedContent();
    Http::assertSent(fn ($request) => str_contains($request->body(), 'Taslak talimat') && str_contains($request->body(), 'qwen2.5:7b') && str_contains($request->body(), '0.9'));
});

test('publishing a draft makes it live as a new version, clears it and leaves an audit entry', function () {
    $this->actingAs($this->admin);
    $agent = playgroundAgent();
    $this->put(route('ai-agent.draft.save', $agent), ['system_instructions' => 'Yayınlanacak talimat', 'model' => null, 'temperature' => 0.5, 'top_p' => 0.8, 'max_tokens' => null]);

    $this->post(route('ai-agent.draft.publish', $agent))->assertRedirect();

    $agent->refresh();
    expect($agent->system_instructions)->toBe('Yayınlanacak talimat')
        ->and($agent->temperature)->toBe(0.5)
        ->and($agent->top_p)->toBe(0.8)
        ->and($agent->draft)->toBeNull()
        ->and($agent->hasDraft())->toBeFalse();

    $latest = $agent->versions()->first();
    expect($latest->version)->toBe(2)
        ->and($latest->change_note)->toBe('Taslak yayınlandı')
        ->and($latest->system_instructions)->toBe('Yayınlanacak talimat');

    $entry = AuditLog::where('auditable_type', $agent->getMorphClass())->where('auditable_id', $agent->id)->where('event', 'draft_published')->sole();
    expect($entry->user_id)->toBe($this->admin->id)
        ->and($entry->new_values['version'])->toBe(2)
        ->and($entry->old_values['version'])->toBe(1);

    // nothing left to publish
    $this->post(route('ai-agent.draft.publish', $agent))->assertStatus(422);
});

test('a draft can be discarded, must be valid, and is for agent editors only', function () {
    $agent = playgroundAgent();

    $this->actingAs($this->admin)->putJson(route('ai-agent.draft.save', $agent), ['system_instructions' => '', 'temperature' => 5])->assertUnprocessable();
    expect($agent->fresh()->hasDraft())->toBeFalse();

    $this->actingAs($this->employee)->putJson(route('ai-agent.draft.save', $agent), ['system_instructions' => 'x'])->assertForbidden();
    $this->actingAs($this->employee)->postJson(route('ai-agent.draft.publish', $agent))->assertForbidden();

    $this->actingAs($this->admin)->put(route('ai-agent.draft.save', $agent), ['system_instructions' => 'Geçici']);
    expect($agent->fresh()->hasDraft())->toBeTrue();
    $this->actingAs($this->admin)->delete(route('ai-agent.draft.discard', $agent))->assertRedirect();
    expect($agent->fresh()->hasDraft())->toBeFalse()->and($agent->fresh()->system_instructions)->toBe('Kayıtlı talimat');
});

test('a draft publishes even when it equals the live agent, without a pointless version', function () {
    $this->actingAs($this->admin);
    $agent = playgroundAgent();
    $this->put(route('ai-agent.draft.save', $agent), ['system_instructions' => 'Kayıtlı talimat']);

    $this->post(route('ai-agent.draft.publish', $agent))->assertRedirect();

    expect($agent->fresh()->hasDraft())->toBeFalse()->and($agent->versions()->count())->toBe(1);
});

test('feedback can carry a reason, only for a negative rating, and can be changed', function () {
    $capa = createCapa($this->admin);
    $suggestion = AiAgentSuggestion::create(['suggestable_type' => $capa->getMorphClass(), 'suggestable_id' => $capa->id, 'requested_by_id' => $this->admin->id, 'response_text' => 'x']);

    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.feedback', $suggestion), ['feedback' => 'not_useful', 'reason' => 'incomplete'])
        ->assertOk()->assertJsonPath('reason', 'incomplete');
    expect($suggestion->fresh()->feedback_reason)->toBe('incomplete');

    // a reason without being asked for makes no sense on a positive rating: it is dropped
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.feedback', $suggestion), ['feedback' => 'useful', 'reason' => 'wrong'])->assertOk();
    expect($suggestion->fresh()->feedback)->toBe('useful')->and($suggestion->fresh()->feedback_reason)->toBeNull();

    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.feedback', $suggestion), ['feedback' => 'not_useful', 'reason' => 'nonsense'])->assertUnprocessable();
    $this->actingAs($this->admin)->patchJson(route('ai-agent-suggestion.feedback', $suggestion), ['feedback' => 'not_useful'])->assertOk();
    expect($suggestion->fresh()->feedback_reason)->toBeNull();
});

test('the agent page reports satisfaction, the reasons given and the result per version', function () {
    $agent = playgroundAgent();
    $capa = createCapa($this->admin);
    $make = fn (string $feedback, ?string $reason, int $version) => AiAgentSuggestion::create([
        'ai_agent_id' => $agent->id, 'ai_agent_version_id' => $agent->versions()->where('version', $version)->value('id'),
        'suggestable_type' => $capa->getMorphClass(), 'suggestable_id' => $capa->id, 'requested_by_id' => $this->admin->id,
        'response_text' => 'x', 'feedback' => $feedback, 'feedback_reason' => $reason,
    ]);

    // nothing rated yet: no percentage that would read as "all bad"
    $this->actingAs($this->admin)->get(route('ai-agent.show', $agent))
        ->assertInertia(fn ($page) => $page->where('feedbackStats.rated', 0)->where('feedbackStats.rate', null));

    $agent->update(['system_instructions' => 'Yeni talimat']);
    $make('useful', null, 1);
    $make('not_useful', 'wrong', 1);
    $make('not_useful', 'wrong', 1);
    $make('useful', null, 2);
    AiAgentSuggestion::create(['ai_agent_id' => $agent->id, 'suggestable_type' => $capa->getMorphClass(), 'suggestable_id' => $capa->id, 'requested_by_id' => $this->admin->id, 'response_text' => 'unrated']);

    $this->actingAs($this->admin)->get(route('ai-agent.show', $agent))
        ->assertInertia(fn ($page) => $page
            ->where('feedbackStats.total', 5)->where('feedbackStats.rated', 4)->where('feedbackStats.useful', 2)->where('feedbackStats.rate', 50)
            ->where('feedbackStats.reasons', [['reason' => 'wrong', 'count' => 2]])
            ->where('feedbackStats.by_version', [
                ['version' => 2, 'useful' => 1, 'not_useful' => 0],
                ['version' => 1, 'useful' => 1, 'not_useful' => 2],
            ]));
});

/** An agent on a primary Ollama service with a backup one; each answers (or fails) as given. */
function agentWithBackup(array $primary, array $backup, array $agentAttributes = []): AiAgent
{
    // an Ollama service answers a plain request with one JSON object and a streamed one line by line
    $answer = fn (array $service, string $text) => function ($request) use ($service, $text) {
        if ($service['fails'] ?? false) {
            throw new ConnectionException('refused');
        }

        $body = ($request->data()['stream'] ?? false)
            ? json_encode(['model' => 'm', 'message' => ['role' => 'assistant', 'content' => $text], 'done' => false])."\n"
                .json_encode(['model' => 'm', 'message' => ['role' => 'assistant', 'content' => ''], 'done' => true, 'done_reason' => 'stop', 'prompt_eval_count' => 5, 'eval_count' => 3])."\n"
            : json_encode(['model' => 'm', 'message' => ['role' => 'assistant', 'content' => $text], 'done' => true, 'prompt_eval_count' => 5, 'eval_count' => 3]);

        return Http::response($body, $service['status'] ?? 200, ['Content-Type' => 'application/json']);
    };

    Http::swap(new Factory);
    Http::fake([
        'localhost:11434/api/chat' => $answer($primary, $primary['text'] ?? 'Birincil yanıt'),
        'localhost:11435/api/chat' => $answer($backup, $backup['text'] ?? 'Yedek yanıt'),
    ]);

    $first = AiProvider::create(['name' => 'Birincil', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm']);
    $second = AiProvider::create(['name' => 'Yedek', 'driver' => 'ollama', 'base_url' => 'http://localhost:11435', 'default_model' => 'yedek-model']);

    return AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $first->id, 'is_active' => true, 'fallbacks' => [['ai_provider_id' => $second->id, 'model' => null]],
        ...$agentAttributes,
    ]);
}

test('a backup service answers when the agent\'s own service cannot be reached, and it is recorded', function () {
    agentWithBackup(['fails' => true], []);
    $capa = createCapa($this->admin);

    $response = $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk();

    $response->assertJsonPath('fallback.from', 'Birincil')->assertJsonPath('fallback.to', 'Yedek')->assertJsonPath('fallback.reason', 'connection');
    $suggestion = AiAgentSuggestion::sole();
    expect($suggestion->meta['provider'])->toBe('Yedek')
        // the backup's own model, not the primary's
        ->and($suggestion->meta['model'])->toBe('yedek-model')
        ->and($suggestion->meta['failovers'])->toBe([['provider' => 'Birincil', 'reason' => 'connection']]);
});

test('a service that is merely rate limited is also replaced; nothing is replaced when the first one works', function () {
    agentWithBackup(['status' => 429], []);
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk()->assertJsonPath('fallback.reason', 'rate_limited');

    agentWithBackup([], [], ['code' => 'other-agent', 'module_key' => 'problem']);
    $response = $this->actingAs($this->admin)->postJson(route('problem.ai-suggestion', createProblem($this->admin)), [])->assertOk();
    $response->assertJsonPath('fallback', null);
    Http::assertNotSent(fn ($request) => str_contains($request->url(), '11435'));
});

test('an error that another service would not fix is not passed on to the backup', function () {
    agentWithBackup(['status' => 400], []);
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), []);

    Http::assertNotSent(fn ($request) => str_contains($request->url(), '11435'));
    expect(AiAgentSuggestion::count())->toBe(0);
});

test('when every service is down the person is told, and nothing is saved', function () {
    agentWithBackup(['fails' => true], ['fails' => true]);
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertStatus(422)->assertJsonStructure(['message']);
    expect(AiAgentSuggestion::count())->toBe(0);
});

test('a streamed answer moves to the backup before any text is written and says so', function () {
    agentWithBackup(['fails' => true], []);
    $capa = createCapa($this->admin);

    $events = playgroundEvents($this->actingAs($this->admin)->post(route('capa.ai-suggestion.stream', $capa)));

    expect(collect($events)->pluck(0)->all())->toBe(['status', 'status', 'delta', 'done'])
        ->and($events[1][1])->toMatchArray(['state' => 'fallback', 'from' => 'Birincil', 'reason' => 'connection'])
        ->and($events[3][1]['fallback'])->toMatchArray(['from' => 'Birincil', 'to' => 'Yedek'])
        ->and($events[3][1]['response_text'])->toBe('Yedek yanıt');
});

test('the test area uses the backup too and reports it', function () {
    $agent = agentWithBackup(['fails' => true], []);

    $events = playgroundEvents($this->actingAs($this->admin)->post(route('ai-agent.playground', $agent), ['context_text' => 'Örnek']));

    $done = collect($events)->firstWhere(0, 'done')[1];
    expect(collect($events)->pluck(0)->contains('status'))->toBeTrue()
        ->and($done['provider'])->toBe('Yedek')
        ->and($done['failovers'])->toBe([['provider' => 'Birincil', 'reason' => 'connection']]);
});

test('the built-in service that cannot start hands over to a backup', function () {
    $root = sys_get_temp_dir().'/ks-fallback-'.bin2hex(random_bytes(4));
    config(['ai.local.models_path' => $root.'/models', 'ai.local.engine_path' => $root.'/engine', 'ai.local.binary' => null]);
    $agent = agentWithBackup([], []);
    $local = AiProvider::create(['name' => 'Yerel', 'driver' => 'local', 'default_model' => 'Qwen3-8B-Q4_K_M']);
    $agent->update(['ai_provider_id' => $local->id]);
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])->assertOk()
        ->assertJsonPath('fallback.from', 'Yerel')->assertJsonPath('fallback.reason', 'unavailable');

    File::deleteDirectory($root);
});

test('backup services are saved with the agent, in order, and must differ from its own service', function () {
    $first = AiProvider::create(['name' => 'Birincil', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);
    $second = AiProvider::create(['name' => 'Yedek', 'driver' => 'ollama', 'base_url' => 'http://localhost:11435']);
    $third = AiProvider::create(['name' => 'Üçüncü', 'driver' => 'ollama', 'base_url' => 'http://localhost:11436']);
    $payload = ['code' => 'with-backups', 'name' => 'Yedekli', 'system_instructions' => 'x', 'ai_provider_id' => $first->id, 'is_active' => true];

    $this->actingAs($this->admin)->post(route('ai-agent.store'), [...$payload, 'fallbacks' => [
        ['ai_provider_id' => $third->id, 'model' => 'q'], ['ai_provider_id' => $second->id, 'model' => null],
    ]])->assertSessionHasNoErrors();

    $agent = AiAgent::where('code', 'with-backups')->sole();
    expect(array_column($agent->fallbacks, 'ai_provider_id'))->toBe([$third->id, $second->id])
        ->and(array_column($agent->serviceTargets(), 'model'))->toBe([null, 'q', $second->default_model === null ? null : $second->default_model]);

    $this->actingAs($this->admin)->put(route('ai-agent.update', $agent), [...$payload, 'fallbacks' => [['ai_provider_id' => $first->id]]])
        ->assertSessionHasErrors('fallbacks');
    $this->actingAs($this->admin)->put(route('ai-agent.update', $agent), [...$payload, 'fallbacks' => [['ai_provider_id' => $second->id], ['ai_provider_id' => $second->id]]])
        ->assertSessionHasErrors('fallbacks.0.ai_provider_id');
});

test('an agent for personal data only gets backups inside the organization', function () {
    $local = AiProvider::create(['name' => 'Yerel Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);
    $localBackup = AiProvider::create(['name' => 'Yerel Yedek', 'driver' => 'ollama', 'base_url' => 'http://localhost:11435']);
    $remote = AiProvider::create(['name' => 'OpenAI', 'driver' => 'openai', 'api_key' => 'sk-test', 'default_model' => 'gpt-5']);
    $payload = ['code' => 'cv-agent', 'name' => 'CV', 'system_instructions' => 'x', 'ai_provider_id' => $local->id, 'module_key' => 'job_application', 'is_active' => true];

    $this->actingAs($this->admin)->post(route('ai-agent.store'), [...$payload, 'fallbacks' => [['ai_provider_id' => $remote->id]]])
        ->assertSessionHasErrors('fallbacks');
    expect(AiAgent::where('code', 'cv-agent')->exists())->toBeFalse();

    $this->actingAs($this->admin)->post(route('ai-agent.store'), [...$payload, 'fallbacks' => [['ai_provider_id' => $localBackup->id]]])->assertSessionHasNoErrors();

    // even if a remote backup got saved some other way, a personal-data agent never runs on it
    $agent = AiAgent::where('code', 'cv-agent')->sole();
    $agent->update(['fallbacks' => [['ai_provider_id' => $remote->id], ['ai_provider_id' => $localBackup->id]]]);
    expect(collect($agent->fresh()->serviceTargets())->pluck('provider.name')->all())->toBe(['Yerel Ollama', 'Yerel Yedek']);
});

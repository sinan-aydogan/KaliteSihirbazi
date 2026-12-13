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

test('the suggestion endpoint refuses when the module has no active agent', function () {
    $capa = createCapa($this->admin);

    $this->actingAs($this->admin)->postJson(route('capa.ai-suggestion', $capa), [])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Bu modül için aktif bir AI ajanı tanımlı değil.');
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
    ])->assertOk()->assertJson(['models' => ['llama3:8b', 'mistral:7b']]);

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
    ])->assertOk()->assertJson(['models' => ['qwen-local']]);
});

test('querying models reports a clear error when the local server is unreachable', function () {
    Http::fake(['localhost:11434/api/tags' => Http::response(null, 500)]);

    $this->actingAs($this->admin)->postJson(route('ai-provider.query-models'), [
        'driver' => 'ollama', 'base_url' => 'http://localhost:11434',
    ])->assertStatus(422)->assertJsonStructure(['message']);
});

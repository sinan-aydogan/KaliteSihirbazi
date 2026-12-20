<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Ai\AgentTransfer;
use App\Services\Ai\DefaultAgentCatalog;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->provider = AiProvider::create(['name' => 'Bulut', 'driver' => 'openai', 'api_key' => 'sk-secret-key-123', 'default_model' => 'gpt', 'is_active' => true]);
    $this->local = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);

    $this->agent = AiAgent::create([
        'code' => 'capa-helper', 'name' => 'DÖF Yardımcısı', 'description' => 'Açıklama', 'module_key' => 'capa',
        'system_instructions' => 'Kısa ve net yaz.', 'ai_provider_id' => $this->provider->id, 'model' => 'gpt', 'temperature' => 0.4,
        'max_tokens' => 800, 'is_active' => true, 'allowed_roles' => [1, 2], 'mask_personal_data' => true, 'mask_rules' => ['email'],
        'fallbacks' => [['ai_provider_id' => $this->local->id, 'model' => 'm']],
    ]);
    $this->agent->contexts()->create(['type' => 'memory', 'title' => 'Üslup', 'content' => 'Resmi dil kullan.', 'sort_order' => 1, 'is_active' => true]);
    $this->agent->contexts()->create(['type' => 'knowledge', 'title' => 'Prosedür', 'content' => 'P-12 uygulanır.', 'sort_order' => 2, 'is_active' => true]);
});

function exported(AiAgent $agent): array
{
    return app(AgentTransfer::class)->export($agent->fresh());
}

test('the export holds instructions, settings, memory and knowledge but nothing of this installation', function () {
    $data = exported($this->agent);

    expect($data['format'])->toBe(AgentTransfer::FORMAT)
        ->and($data['agent'])->toMatchArray(['code' => 'capa-helper', 'name' => 'DÖF Yardımcısı', 'system_instructions' => 'Kısa ve net yaz.', 'module_key' => 'capa', 'mask_personal_data' => true])
        ->and($data['contexts'])->toHaveCount(2)
        ->and($data['contexts'][0])->toMatchArray(['type' => 'memory', 'title' => 'Üslup']);

    $json = json_encode($data, JSON_UNESCAPED_UNICODE);
    expect($json)->not->toContain('sk-secret-key-123')
        ->not->toContain('ai_provider_id')
        ->not->toContain('fallbacks')
        ->not->toContain('allowed_roles')
        ->not->toContain('api_key');
});

test('the export endpoint downloads the file and writes an audit entry', function () {
    $response = $this->actingAs($this->admin)->get(route('ai-agent.export', $this->agent));

    $response->assertOk()->assertDownload('ajan-capa-helper.json');
    expect(json_decode($response->streamedContent(), true)['agent']['code'])->toBe('capa-helper')
        ->and(AuditLog::where('event', 'agent_exported')->count())->toBe(1);
});

test('a file that is not an agent file, has a wrong version or bad required fields is refused with a reason', function () {
    $transfer = app(AgentTransfer::class);

    foreach (['not json', '{"format":"other"}', json_encode(['format' => AgentTransfer::FORMAT, 'version' => 99, 'agent' => []])] as $bad) {
        expect(fn () => $transfer->parse($bad))->toThrow(ValidationException::class);
    }

    $file = fn (array $agent) => json_encode(['format' => AgentTransfer::FORMAT, 'version' => 1, 'agent' => $agent, 'contexts' => []]);

    expect(fn () => $transfer->parse($file(['code' => 'a b', 'name' => 'X', 'system_instructions' => 'y'])))->toThrow(ValidationException::class)
        ->and(fn () => $transfer->parse($file(['code' => 'ok', 'name' => '', 'system_instructions' => 'y'])))->toThrow(ValidationException::class)
        ->and(fn () => $transfer->parse($file(['code' => 'ok', 'name' => 'X', 'system_instructions' => ''])))->toThrow(ValidationException::class);
});

test('bad optional values are dropped with a warning instead of refusing the whole file', function () {
    $parsed = app(AgentTransfer::class)->parse(json_encode([
        'format' => AgentTransfer::FORMAT, 'version' => 1,
        'agent' => ['code' => 'x', 'name' => 'X', 'system_instructions' => 'y', 'module_key' => 'bilinmeyen', 'temperature' => 9, 'mask_rules' => ['email', 'uydurma']],
        'contexts' => [['type' => 'memory', 'title' => 'Tamam', 'content' => 'a'], ['type' => 'x', 'title' => 'Kötü', 'content' => 'b']],
    ]));

    expect($parsed['agent']['module_key'])->toBeNull()
        ->and($parsed['agent']['temperature'])->toBeNull()
        ->and($parsed['agent']['mask_rules'])->toBe(['email'])
        ->and($parsed['contexts'])->toHaveCount(1)
        ->and($parsed['warnings'])->toHaveCount(3);
});

test('the preview writes nothing and reports a clash with the agent of the same code', function () {
    $payload = json_encode(exported($this->agent));
    $before = AiAgent::count();

    $response = $this->actingAs($this->admin)->postJson(route('ai-agent.import.preview'), ['payload' => $payload])->assertOk();

    expect($response->json('conflict.id'))->toBe($this->agent->id)
        ->and($response->json('suggested_code'))->toBe('capa-helper-2')
        ->and($response->json('contexts'))->toHaveCount(2)
        ->and(AiAgent::count())->toBe($before);

    $this->postJson(route('ai-agent.import.preview'), ['payload' => 'bozuk'])->assertUnprocessable()->assertJsonValidationErrors('payload');
});

test('an import under a new code creates a switched-off agent with its memory and records it', function () {
    $payload = json_encode(exported($this->agent));

    $this->actingAs($this->admin)->post(route('ai-agent.import'), ['payload' => $payload, 'mode' => 'create', 'code' => 'capa-helper-2'])->assertRedirect();

    $copy = AiAgent::where('code', 'capa-helper-2')->firstOrFail();
    expect($copy->is_active)->toBeFalse()
        ->and($copy->is_protected)->toBeFalse()
        ->and($copy->ai_provider_id)->toBeNull()
        ->and($copy->system_instructions)->toBe('Kısa ve net yaz.')
        ->and($copy->allowed_roles ?? [])->toBe([])
        ->and($copy->contexts()->count())->toBe(2)
        ->and($copy->versions()->count())->toBe(1)
        ->and(AuditLog::where('event', 'agent_imported')->count())->toBe(1);

    // the same code again is refused
    $this->post(route('ai-agent.import'), ['payload' => $payload, 'mode' => 'create', 'code' => 'capa-helper-2'])->assertSessionHasErrors('code');
    expect(AiAgent::count())->toBe(2);
});

test('replacing takes the file content as a new version and keeps the installation settings', function () {
    $this->agent->update(['system_instructions' => 'ESKİ']);
    $data = exported($this->agent);
    $data['agent']['system_instructions'] = 'YENİ talimat';
    $data['contexts'] = [['type' => 'memory', 'title' => 'Tek', 'content' => 'x']];

    $this->actingAs($this->admin)->post(route('ai-agent.import'), ['payload' => json_encode($data), 'mode' => 'replace'])->assertRedirect();

    $agent = $this->agent->fresh();
    expect($agent->system_instructions)->toBe('YENİ talimat')
        ->and($agent->ai_provider_id)->toBe($this->provider->id)
        ->and($agent->allowed_roles)->toBe([1, 2])
        ->and($agent->fallbacks)->not->toBeEmpty()
        ->and($agent->contexts()->pluck('title')->all())->toBe(['Tek'])
        ->and($agent->versions()->latest('id')->first()->system_instructions)->toBe('YENİ talimat');
});

test('replacing needs the right to edit agents, and an agent that does not exist cannot be replaced', function () {
    $payload = json_encode(exported($this->agent));
    $creator = User::factory()->create();
    $creator->givePermissionTo('ai-agent.create');

    $this->actingAs($creator)->post(route('ai-agent.import'), ['payload' => $payload, 'mode' => 'replace'])->assertForbidden();

    $data = exported($this->agent);
    $data['agent']['code'] = 'yok';
    $this->actingAs($this->admin)->post(route('ai-agent.import'), ['payload' => json_encode($data), 'mode' => 'replace'])->assertSessionHasErrors('mode');
});

test('a local-only agent cannot be given an outside service on import', function () {
    $data = exported($this->agent);
    $data['agent']['code'] = 'gizli';
    $data['agent']['local_only'] = true;

    $this->actingAs($this->admin)->post(route('ai-agent.import'), ['payload' => json_encode($data), 'mode' => 'create', 'code' => 'gizli', 'ai_provider_id' => $this->provider->id])
        ->assertSessionHasErrors('ai_provider_id');

    $this->post(route('ai-agent.import'), ['payload' => json_encode($data), 'mode' => 'create', 'code' => 'gizli', 'ai_provider_id' => $this->local->id])->assertSessionHasNoErrors();
    expect(AiAgent::where('code', 'gizli')->first()->ai_provider_id)->toBe($this->local->id);
});

test('the ready-made templates go through the same preview and import', function () {
    $definition = DefaultAgentCatalog::DEFINITIONS[0];

    $response = $this->actingAs($this->admin)->postJson(route('ai-agent.import.preview'), ['template' => $definition['code']])->assertOk();
    expect($response->json('agent.name'))->toBe($definition['name']);

    $this->post(route('ai-agent.import'), ['template' => $definition['code'], 'mode' => 'create', 'code' => 'sablon-kopya'])->assertRedirect();
    expect(AiAgent::where('code', 'sablon-kopya')->value('name'))->toBe($definition['name']);

    $this->postJson(route('ai-agent.import.preview'), ['template' => 'yok'])->assertUnprocessable();
});

test('a person without the right to add agents cannot import or preview', function () {
    $user = User::factory()->create();
    $payload = json_encode(exported($this->agent));

    $this->actingAs($user)->postJson(route('ai-agent.import.preview'), ['payload' => $payload])->assertForbidden();
    $this->post(route('ai-agent.import'), ['payload' => $payload, 'mode' => 'create', 'code' => 'zz'])->assertForbidden();
    $this->get(route('ai-agent.export', $this->agent))->assertForbidden();
    Http::assertNothingSent();
});

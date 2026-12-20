<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AiRun;
use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\PersonalDataMasker;
use App\Services\Ai\PrivacyViolationException;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;

function privacyProvider(bool $local = true): AiProvider
{
    return AiProvider::create($local
        ? ['name' => 'Yerel Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm']
        : ['name' => 'Bulut', 'driver' => 'openai-compatible', 'base_url' => 'https://llm.example.com/v1', 'default_model' => 'm']);
}

function privacyAgent(array $attrs = [], ?AiProvider $provider = null): AiAgent
{
    return AiAgent::create($attrs + [
        'code' => 'privacy-agent', 'name' => 'Gizlilik Ajanı', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => ($provider ?? privacyProvider())->id, 'is_active' => true,
    ]);
}

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true, 'ai.resilience.retry_base_ms' => 0]);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Ayşe ayse@example.com 0532 123 45 67 ile görüştü. TC 10000000146.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
});

test('the masker hides each kind of identifying data and each rule can be switched off', function () {
    $masker = app(PersonalDataMasker::class);
    $text = "Mail: a.b@firma.com\nTel: 0532 123 45 67\nTC: 10000000146\nIBAN: TR33 0006 1005 1978 6457 8413 26\nLinkedin: https://linkedin.com/in/x\nDoğum tarihi: 12.03.1990\nİş: kalite";

    $all = $masker->mask($text);
    expect($all)->toContain('[E-POSTA]', '[TELEFON]', '[KİMLİK NO]', '[IBAN]', '[BAĞLANTI]', '[DOĞUM BİLGİSİ]', 'İş: kalite')
        ->not->toContain('a.b@firma.com', '10000000146', '6457', '1990');

    expect($masker->mask($text, ['email']))->toContain('[E-POSTA]', '0532 123 45 67', '10000000146')
        ->and($masker->maskNames('Ayşe Yılmaz ve ayse', ['Ayşe', 'Yılmaz']))->toBe('ADAY ADAY ve ADAY');
});

test('an agent with masking on never sends personal data to the model, an agent without sends the text as is', function () {
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'Öneri'], 'model' => 'm'], 200)]);
    $agent = privacyAgent(['mask_personal_data' => true, 'mask_rules' => ['email', 'phone']]);
    $service = app(AiSuggestionService::class);

    $service->suggest($agent, $this->capa, $this->admin, 'Yazan: ayse@example.com Tel 0532 123 45 67 TC 10000000146', 'Not: b@c.com', []);

    $sent = Http::recorded()->flatMap(fn ($pair) => collect($pair[0]->data()['messages'] ?? [])->pluck('content'))->implode("\n");
    // the chosen rules are applied; the rule that is off leaves the kimlik no alone
    expect($sent)->toContain('[E-POSTA]', '[TELEFON]', '10000000146')->not->toContain('ayse@example.com')->not->toContain('b@c.com');

    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'Öneri'], 'model' => 'm'], 200)]);
    $plain = privacyAgent(['code' => 'plain']);
    $service->suggest($plain, $this->capa, $this->admin, 'Yazan: ayse@example.com', null, []);
    expect(Http::recorded()->flatMap(fn ($pair) => collect($pair[0]->data()['messages'] ?? [])->pluck('content'))->implode("\n"))->toContain('ayse@example.com');
});

test('the personal-data module masks even when the agent setting is off, with every rule', function () {
    $agent = privacyAgent(['module_key' => 'job_application', 'mask_personal_data' => false, 'mask_rules' => ['email']]);

    expect($agent->masksPersonalData())->toBeTrue()->and($agent->maskRules())->toBe(['email']);
    expect(privacyAgent(['code' => 'x2', 'mask_rules' => null])->maskRules())->toBe(array_keys(PersonalDataMasker::RULES))
        ->and(privacyAgent(['code' => 'x3'])->masksPersonalData())->toBeFalse();
});

test('a local-only agent drops outside services from its chain and refuses to run on one, leaving an audit entry', function () {
    $outside = privacyProvider(local: false);
    $agent = privacyAgent(['local_only' => true], $outside);

    expect(fn () => app(AiSuggestionService::class)->suggest($agent, $this->capa, $this->admin, 'bağlam', null, []))
        ->toThrow(PrivacyViolationException::class, 'yalnızca yerel');
    Http::assertNothingSent();

    $entry = AuditLog::where('event', 'privacy_blocked')->firstOrFail();
    expect($entry->new_values['provider'])->toBe('Bulut')->and($entry->new_values['reason'])->toBe('local_only');

    // a backup outside the organization is never part of the chain
    $local = privacyProvider();
    $safe = privacyAgent(['code' => 'safe', 'local_only' => true, 'fallbacks' => [['ai_provider_id' => $outside->id, 'model' => 'm']]], $local);
    expect(collect($safe->serviceTargets())->pluck('provider.name')->all())->toBe(['Yerel Ollama']);
});

test('the lock cannot be saved on an agent with an outside service and the attempt is recorded', function () {
    $outside = privacyProvider(local: false);
    $local = privacyProvider();
    $agent = privacyAgent([], $local);
    $payload = fn (array $extra) => [
        'code' => 'privacy-agent', 'name' => 'Gizlilik Ajanı', 'system_instructions' => 'talimat', 'module_key' => 'capa',
        'ai_provider_id' => $local->id, 'local_only' => true, ...$extra,
    ];

    $this->actingAs($this->admin)->put(route('ai-agent.update', $agent), $payload(['ai_provider_id' => $outside->id]))->assertSessionHasErrors('local_only');
    $this->put(route('ai-agent.update', $agent), $payload(['fallbacks' => [['ai_provider_id' => $outside->id]]]))->assertSessionHasErrors('local_only');
    expect($agent->fresh()->local_only)->toBeFalse()
        ->and(AuditLog::where('event', 'privacy_blocked')->count())->toBe(2);

    $this->put(route('ai-agent.update', $agent), $payload(['mask_personal_data' => true, 'mask_rules' => ['email', 'phone']]))->assertSessionHasNoErrors();
    expect($agent->fresh())->local_only->toBeTrue()->mask_personal_data->toBeTrue()->mask_rules->toBe(['email', 'phone']);

    $this->put(route('ai-agent.update', $agent), $payload(['mask_rules' => ['sozde']]))->assertSessionHasErrors('mask_rules.0');
});

test('a local-only job application agent is refused even with the acknowledgement', function () {
    $agent = privacyAgent(['code' => 'job-application-analysis-assistant', 'module_key' => 'job_application', 'local_only' => true], privacyProvider(local: false));
    $application = JobApplication::factory()->create();

    $this->actingAs($this->admin)->postJson(route('job-application.ai-analysis.queue', $application), ['acknowledge_remote' => true])
        ->assertStatus(422)->assertJsonPath('message', fn ($m) => str_contains($m, 'yalnızca yerel'));
    expect(AiRun::count())->toBe(0)->and(AuditLog::where('event', 'privacy_blocked')->count())->toBe(1);
});

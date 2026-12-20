<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create(['name' => 'Yönetici']);
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->user = User::factory()->create(['name' => 'Ayşe Uzman']);
    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm']);
    $this->agent = AiAgent::create(['code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'talimat', 'ai_provider_id' => $this->provider->id, 'is_active' => true]);
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Öneri'], 'model' => 'm', 'prompt_eval_count' => 20, 'eval_count' => 10], 200)]);
});

test('a run is written to the audit log with who, agent, service and record but not the text', function () {
    $suggestion = app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->user, 'Gizli bağlam metni', 'özel not', []);

    $entry = AuditLog::where('event', 'ai_run')->firstOrFail();
    expect($entry->user_id)->toBe($this->user->id)
        ->and($entry->subject_id)->toBe($this->capa->id)->and($entry->subject_type)->toBe($this->capa->getMorphClass())
        ->and($entry->auditable_id)->toBe($suggestion->id)
        ->and($entry->new_values)->toMatchArray(['agent_id' => $this->agent->id, 'agent' => 'DÖF Asistanı', 'provider' => 'Yerel', 'model' => 'm', 'prompt_tokens' => 20, 'completion_tokens' => 10, 'prompt_stored' => false, 'record_label' => $this->capa->code])
        ->and(json_encode($entry->new_values, JSON_UNESCAPED_UNICODE))->not->toContain('Gizli bağlam')->not->toContain('özel not');
});

test('applying a suggestion to a field is audited, and so are memory changes and agent configuration', function () {
    $suggestion = app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->user, 'bağlam', null, []);

    $this->actingAs($this->user)->patchJson(route('ai-agent-suggestion.apply', $suggestion), ['field' => 'root_cause', 'edited' => true])->assertOk();
    $applied = AuditLog::where('event', 'ai_applied')->firstOrFail();
    expect($applied->user_id)->toBe($this->user->id)->and($applied->new_values)->toMatchArray(['field' => 'root_cause', 'edited' => true, 'agent_id' => $this->agent->id]);

    $this->agent->contexts()->create(['type' => 'memory', 'title' => 'Kural', 'content' => 'Gizli içerik', 'is_active' => true]);
    $note = AuditLog::where('event', 'context_changed')->firstOrFail();
    expect($note->new_values)->toMatchArray(['change' => 'created', 'type' => 'memory', 'title' => 'Kural'])
        ->and(json_encode($note->new_values))->not->toContain('Gizli içerik');

    $this->agent->update(['name' => 'Yeni Ad']);
    expect(AuditLog::where('event', 'updated')->where('auditable_type', $this->agent->getMorphClass())->exists())->toBeTrue();
});

test('a background run is recorded under the person who asked, not nobody', function () {
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response(json_encode(['message' => ['content' => 'Akış'], 'done' => false])."\n".json_encode(['done' => true, 'prompt_eval_count' => 5, 'eval_count' => 2, 'model' => 'm'])."\n", 200)]);
    $application = JobApplication::factory()->create();
    $this->agent->update(['code' => 'job-application-analysis-assistant', 'module_key' => 'job_application']);
    $this->user->givePermissionTo('job-application.view');

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $application))->assertStatus(202);
    auth()->logout();

    $entry = AuditLog::where('event', 'ai_run')->firstOrFail();
    expect($entry->user_id)->toBe($this->user->id)->and($entry->new_values['background'])->toBeTrue();
});

test('request texts are kept only when switched on, encrypted, shown only to system administrators and wiped after the retention period', function () {
    config(['ai.audit.store_prompts' => true]);
    $suggestion = app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->user, 'Merhaba bağlam', null, []);
    $entry = AuditLog::where('event', 'ai_run')->firstOrFail();

    expect($suggestion->fresh()->prompt_text)->toContain('Merhaba bağlam')->toContain('talimat')
        ->and($entry->new_values['prompt_stored'])->toBeTrue()
        ->and(DB::table('ai_agent_suggestions')->value('prompt_text'))->not->toContain('Merhaba');

    $manager = User::factory()->create();
    $manager->givePermissionTo(['ai-agent.view']);
    $this->actingAs($manager)->getJson(route('ai-audit.prompt', $entry))->assertForbidden();
    $this->actingAs($this->admin)->getJson(route('ai-audit.prompt', $entry))->assertOk()->assertJsonPath('prompt', fn ($p) => str_contains($p, 'Merhaba bağlam'));

    $this->artisan('ai:purge-prompts')->assertSuccessful();
    expect($suggestion->fresh()->prompt_text)->not->toBeNull();

    $this->travel(100)->days();
    $this->artisan('ai:purge-prompts')->assertSuccessful();
    expect($suggestion->fresh()->prompt_text)->toBeNull();
    $this->actingAs($this->admin)->getJson(route('ai-audit.prompt', $entry))->assertOk()->assertJsonPath('prompt', null);
});

test('the list filters by user, agent, module, event and date and hides prompts from non administrators', function () {
    app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->user, 'bağlam', null, []);
    app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->admin, 'bağlam', null, []);
    $other = AiAgent::create(['code' => 'baska', 'name' => 'Başka', 'system_instructions' => 'x', 'ai_provider_id' => $this->provider->id, 'is_active' => true]);

    $page = fn (array $q = []) => $this->actingAs($this->admin)->get(route('ai-audit.index', $q));
    $rows = fn ($response) => collect($response->viewData('page')['props']['entries']['data']);

    expect($rows($page(['event' => 'ai_run']))->count())->toBe(2)
        ->and($rows($page(['event' => 'ai_run', 'user_id' => $this->user->id]))->pluck('user')->all())->toBe(['Ayşe Uzman'])
        ->and($rows($page(['event' => 'ai_run', 'agent_id' => $this->agent->id]))->count())->toBe(2)
        ->and($rows($page(['event' => 'ai_run', 'agent_id' => $other->id]))->count())->toBe(0)
        ->and($rows($page(['event' => 'ai_run', 'module' => $this->capa->getMorphClass()]))->count())->toBe(2)
        ->and($rows($page(['event' => 'ai_run', 'module' => 'App\\Models\\Problem']))->count())->toBe(0)
        ->and($rows($page(['event' => 'ai_run', 'from' => now()->addDay()->toDateString()]))->count())->toBe(0);

    // configuration changes are part of the list too
    expect($rows($page())->pluck('event')->unique()->all())->toContain('ai_run', 'created');

    $this->get(route('ai-audit.index', ['from' => '2026-05-10', 'to' => '2026-05-01']))->assertSessionHasErrors('to');

    $employee = User::factory()->create();
    $employee->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->actingAs($employee)->get(route('ai-audit.index'))->assertForbidden();
});

test('the list can be exported as CSV with the same filters and without request texts', function () {
    config(['ai.audit.store_prompts' => true]);
    app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->user, 'Çok gizli bağlam', null, []);

    $response = $this->actingAs($this->admin)->get(route('ai-audit.export', ['event' => 'ai_run']));
    $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    $csv = $response->streamedContent();

    expect($csv)->toContain('Ayşe Uzman')->toContain('DÖF Asistanı')->toContain($this->capa->code)->not->toContain('Çok gizli');
});

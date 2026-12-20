<?php

use App\Models\AiAgent;
use App\Models\AiLimit;
use App\Models\AiProvider;
use App\Models\AiUsageEvent;
use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\Notification\NotificationMessage;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\QuotaExceededException;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;

function limitAgent(string $code = 'limit-agent', ?AiProvider $provider = null): AiAgent
{
    $provider ??= AiProvider::create(['name' => 'Bulut', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm1']);

    return AiAgent::create(['code' => $code, 'name' => "Ajan {$code}", 'module_key' => 'capa', 'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true]);
}

function limitAnswer(): void
{
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'm1', 'prompt_eval_count' => 10, 'eval_count' => 5], 200)]);
}

function usageRow(array $attrs = []): AiUsageEvent
{
    return AiUsageEvent::create($attrs + ['kind' => 'suggestion', 'status' => 'success', 'prompt_tokens' => 100, 'completion_tokens' => 50, 'estimated_cost' => 1, 'created_at' => now()]);
}

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true, 'ai.resilience.retry_base_ms' => 0, 'ai.resilience.retries' => 0]);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->user = User::factory()->create();
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
});

test('usage is counted per scope for the current month only', function () {
    $agent = limitAgent();
    usageRow(['ai_agent_id' => $agent->id, 'user_id' => $this->user->id, 'ai_provider_id' => $agent->ai_provider_id]);
    usageRow(['ai_agent_id' => $agent->id, 'user_id' => $this->admin->id]);
    usageRow(['status' => 'error', 'ai_agent_id' => $agent->id]);
    usageRow(['created_at' => now()->subMonths(2)->startOfMonth()]);

    expect(AiLimit::create(['scope' => 'global', 'max_requests' => 10])->used())->toBe(['requests' => 2, 'tokens' => 300, 'cost' => 2.0])
        ->and(AiLimit::create(['scope' => 'user', 'scope_id' => $this->user->id, 'max_requests' => 10])->used()['requests'])->toBe(1)
        ->and(AiLimit::create(['scope' => 'agent', 'scope_id' => $agent->id, 'max_requests' => 10])->used()['requests'])->toBe(2)
        ->and(AiLimit::create(['scope' => 'provider', 'scope_id' => $agent->ai_provider_id, 'max_requests' => 10])->used()['requests'])->toBe(1);
});

test('the ratio follows the tightest metric and a temporary raise lifts the ceiling until it ends', function () {
    usageRow();
    $limit = AiLimit::create(['scope' => 'global', 'max_requests' => 2, 'max_tokens' => 10000, 'warn_percent' => 40]);

    expect($limit->ratio())->toBe(0.5)->and($limit->state())->toBe('warn');

    usageRow();
    expect($limit->state())->toBe('full');

    $limit->update(['boost_percent' => 100, 'boost_until' => now()->addDay()]);
    expect($limit->fresh()->effective('requests'))->toEqual(4)->and($limit->fresh()->state())->toBe('warn');

    $limit->update(['boost_until' => now()->subMinute()]);
    expect($limit->fresh()->boosted())->toBeFalse()->and($limit->fresh()->effective('requests'))->toEqual(2);
});

test('a run is refused once a blocking limit is used up, with a plain message, and runs again after a raise', function () {
    $agent = limitAgent();
    limitAnswer();
    $limit = AiLimit::create(['scope' => 'user', 'scope_id' => $this->user->id, 'max_requests' => 1]);
    $service = app(AiSuggestionService::class);

    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);

    expect(fn () => $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []))
        ->toThrow(QuotaExceededException::class, 'limiti doldu');
    // the refusal is on record, the model was asked once only
    expect(AiUsageEvent::where('error_reason', 'quota')->count())->toBe(1);
    Http::assertSentCount(1);

    // someone else is not affected by the user's limit
    expect($service->suggest($agent, $this->capa, $this->admin, 'bağlam', null, []))->not->toBeNull();

    $limit->update(['boost_percent' => 100, 'boost_until' => now()->addHour()]);
    expect($service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []))->not->toBeNull();
});

test('a limit that only warns never blocks', function () {
    $agent = limitAgent();
    limitAnswer();
    AiLimit::create(['scope' => 'agent', 'scope_id' => $agent->id, 'max_requests' => 1, 'block_at_limit' => false]);
    $service = app(AiSuggestionService::class);

    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);
    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);

    expect(AiUsageEvent::where('status', 'success')->count())->toBe(2);
});

test('a service whose own limit is used up is skipped and the agents backup answers', function () {
    $main = AiProvider::create(['name' => 'Ana', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm1']);
    $backup = AiProvider::create(['name' => 'Yedek', 'driver' => 'ollama', 'base_url' => 'http://localhost:11435', 'default_model' => 'm2']);
    $agent = limitAgent('with-backup', $main);
    $agent->update(['fallbacks' => [['ai_provider_id' => $backup->id, 'model' => 'm2']]]);
    AiLimit::create(['scope' => 'provider', 'scope_id' => $main->id, 'max_requests' => 1]);
    usageRow(['ai_provider_id' => $main->id]);
    Http::swap(new Factory);
    Http::fake(['localhost:11435/*' => Http::response(['message' => ['content' => 'Yedekten'], 'model' => 'm2'], 200)]);

    $suggestion = app(AiSuggestionService::class)->suggest($agent->fresh(), $this->capa, $this->user, 'bağlam', null, []);

    expect($suggestion->response_text)->toBe('Yedekten')->and($suggestion->meta['failovers'][0]['provider'])->toBe('Ana');
});

test('the administrators are told once when a limit passes its warning point and once when it is reached', function () {
    $agent = limitAgent();
    limitAnswer();
    AiLimit::create(['scope' => 'global', 'max_requests' => 4, 'warn_percent' => 50]);
    $service = app(AiSuggestionService::class);

    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);
    expect(NotificationMessage::count())->toBe(0);

    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);
    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);
    expect(NotificationMessage::count())->toBe(1)->and(NotificationMessage::first()->title)->toContain('eşiğini geçti');

    $service->suggest($agent, $this->capa, $this->user, 'bağlam', null, []);
    expect(NotificationMessage::pluck('title')->all())->toHaveCount(2)->and(NotificationMessage::latest('id')->first()->title)->toContain('limiti doldu');
    expect(NotificationMessage::first()->recipients()->pluck('user_id')->all())->toContain($this->admin->id);
});

test('limits are managed by authorised roles only, validated, and raised only by a system administrator', function () {
    $employee = User::factory()->create();
    $employee->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->actingAs($employee)->get(route('ai-limit.index'))->assertForbidden();

    $this->actingAs($this->admin)->get(route('ai-limit.index'))->assertOk()->assertInertia(fn ($page) => $page->component('Setting/Ai/Limit/IndexPage')->where('canBoost', true));

    $this->post(route('ai-limit.store'), ['scope' => 'global', 'warn_percent' => 80])->assertSessionHasErrors('max_requests');
    $this->post(route('ai-limit.store'), ['scope' => 'agent', 'warn_percent' => 80, 'max_tokens' => 100])->assertSessionHasErrors('scope_id');
    $this->post(route('ai-limit.store'), ['scope' => 'user', 'scope_id' => 99999, 'warn_percent' => 80, 'max_tokens' => 100])->assertSessionHasErrors('scope_id');

    $this->post(route('ai-limit.store'), ['scope' => 'global', 'warn_percent' => 80, 'max_cost' => 25.5, 'block_at_limit' => true, 'is_active' => true])->assertSessionHasNoErrors();
    $limit = AiLimit::firstOrFail();
    expect($limit->max_cost)->toBe(25.5);
    $this->post(route('ai-limit.store'), ['scope' => 'global', 'warn_percent' => 80, 'max_cost' => 5])->assertSessionHasErrors('scope');

    $this->put(route('ai-limit.update', $limit), ['scope' => 'global', 'warn_percent' => 90, 'max_cost' => 30])->assertSessionHasNoErrors();
    expect($limit->fresh())->warn_percent->toBe(90);

    $this->post(route('ai-limit.boost', $limit), ['percent' => 50, 'hours' => 24])->assertSessionHasNoErrors();
    expect($limit->fresh()->boosted())->toBeTrue()->and(AuditLog::where('event', 'limit_boosted')->count())->toBe(1);
    $this->delete(route('ai-limit.boost.clear', $limit))->assertRedirect();
    expect($limit->fresh()->boosted())->toBeFalse();

    // a user who may edit limits but is not a system administrator cannot raise them
    $manager = User::factory()->create();
    $manager->givePermissionTo(['ai-agent.view', 'ai-agent.update']);
    $this->actingAs($manager)->post(route('ai-limit.boost', $limit), ['percent' => 50, 'hours' => 24])->assertForbidden();

    $this->actingAs($this->admin)->delete(route('ai-limit.destroy', $limit))->assertRedirect();
    expect(AiLimit::count())->toBe(0);
});

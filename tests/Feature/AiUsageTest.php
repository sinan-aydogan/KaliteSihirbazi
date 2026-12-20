<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AiUsageEvent;
use App\Models\Capa;
use App\Models\User;
use App\Services\Ai\AiPricing;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\AiUsageReport;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Ai\Exceptions\RateLimitedException;

function usageAgent(array $provider = [], array $agent = []): AiAgent
{
    $provider = AiProvider::create($provider + ['name' => 'Bulut', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm1']);

    return AiAgent::create($agent + [
        'code' => 'usage-agent', 'name' => 'Kullanım Ajanı', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
}

function usageAnswer(int $in = 1000, int $out = 500): void
{
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'm1', 'prompt_eval_count' => $in, 'eval_count' => $out], 200)]);
}

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true, 'ai.resilience.retry_base_ms' => 0, 'ai.resilience.retries' => 0]);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create(['name' => 'Yönetici']);
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
});

test('pricing: the model price wins over the service price, the built-in engine is free, no price is unknown', function () {
    $pricing = app(AiPricing::class);
    $priced = AiProvider::create(['name' => 'A', 'driver' => 'openai', 'price_input_per_million' => 2, 'price_output_per_million' => 6,
        'model_prices' => [['model' => 'Big', 'input' => 10, 'output' => 30]]]);

    expect($pricing->cost($priced, 'small', 1_000_000, 500_000))->toBe(5.0)
        ->and($pricing->cost($priced, 'big', 1_000_000, 500_000))->toBe(25.0)
        ->and($pricing->cost(AiProvider::create(['name' => 'B', 'driver' => 'openai']), 'x', 100, 100))->toBeNull()
        ->and($pricing->cost(AiProvider::create(['name' => 'Yerel', 'driver' => AiProvider::DRIVER_LOCAL]), 'x', 100, 100))->toBe(0.0);
});

test('every answered request leaves a usage record with tokens, time, user and the cost at that moment', function () {
    $agent = usageAgent(['price_input_per_million' => 3, 'price_output_per_million' => 15]);
    usageAnswer(1000, 500);

    app(AiSuggestionService::class)->suggest($agent, $this->capa, $this->admin, 'bağlam', null, []);

    $event = AiUsageEvent::firstOrFail();
    expect($event)->status->toBe('success')->kind->toBe('suggestion')->agent_name->toBe('Kullanım Ajanı')->provider_name->toBe('Bulut')
        ->user_id->toBe($this->admin->id)->module_key->toBe('capa')->prompt_tokens->toBe(1000)->completion_tokens->toBe(500)
        ->and($event->estimated_cost)->toBe(0.0105)
        ->and($event->duration_ms)->not->toBeNull();

    // a later price change does not rewrite history
    $agent->provider->update(['price_input_per_million' => 100]);
    expect($event->fresh()->estimated_cost)->toBe(0.0105);
});

test('a failed request is recorded with the kind of failure, and a stopped stream is not', function () {
    $agent = usageAgent();
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response('x', 429)]);
    $service = app(AiSuggestionService::class);

    expect(fn () => $service->suggest($agent, $this->capa, $this->admin, 'bağlam', null, []))->toThrow(RateLimitedException::class);
    expect(fn () => iterator_to_array($service->stream($agent, $this->capa, $this->admin, 'bağlam', null, []), false))->toThrow(RateLimitedException::class);

    expect(AiUsageEvent::where('status', 'error')->pluck('error_reason')->all())->toBe(['rate_limited', 'rate_limited'])
        ->and(AiUsageEvent::where('status', 'success')->count())->toBe(0);
});

test('test-area runs are counted as playground usage', function () {
    $agent = usageAgent();
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => Http::response(json_encode(['message' => ['content' => 'Akış'], 'done' => false])."\n".json_encode(['done' => true, 'prompt_eval_count' => 10, 'eval_count' => 5, 'model' => 'm1'])."\n", 200)]);

    iterator_to_array(app(AiSuggestionService::class)->playground($agent, 'bağlam', null), false);

    expect(AiUsageEvent::firstOrFail())->kind->toBe('playground')->status->toBe('success');
});

test('the report totals, groups and filters the records', function () {
    $mk = fn (array $a) => AiUsageEvent::create($a + ['kind' => 'suggestion', 'status' => 'success', 'agent_name' => 'A1', 'provider_name' => 'P', 'model' => 'm', 'user_id' => $this->admin->id, 'prompt_tokens' => 100, 'completion_tokens' => 50, 'duration_ms' => 2000, 'estimated_cost' => 0.5, 'created_at' => now()]);
    $mk(['created_at' => now()->subDays(2)]);
    $mk(['created_at' => now()->subDays(2), 'duration_ms' => 4000, 'estimated_cost' => null]);
    $mk(['status' => 'error', 'error_reason' => 'connection', 'prompt_tokens' => null, 'completion_tokens' => null, 'duration_ms' => null, 'estimated_cost' => null, 'agent_name' => 'A2']);
    $mk(['created_at' => now()->subDays(60)]);

    $report = app(AiUsageReport::class)->build(now()->subDays(10), now());

    expect($report['totals'])->toMatchArray(['requests' => 3, 'success' => 2, 'errors' => 1, 'success_rate' => 66.7, 'prompt_tokens' => 200, 'completion_tokens' => 100, 'cost' => 0.5, 'unpriced' => 1, 'avg_duration_ms' => 3000])
        ->and($report['series'])->toHaveCount(2)
        ->and(collect($report['by_agent'])->pluck('label')->sort()->values()->all())->toBe(['A1', 'A2'])
        ->and($report['by_user'][0]['label'])->toBe('Yönetici')
        ->and($report['currency'])->toBe('USD');

    $monthly = app(AiUsageReport::class)->build(now()->subDays(90), now(), 'month');
    expect($monthly['totals']['requests'])->toBe(4)->and(count($monthly['series']))->toBeGreaterThanOrEqual(2);
});

test('only authorised roles see the dashboard', function () {
    $employee = User::factory()->create();
    $employee->assignRole(RoleTemplates::defaultEmployeeRole());

    $this->actingAs($employee)->get(route('ai-usage.index'))->assertForbidden();

    $this->actingAs($this->admin)->get(route('ai-usage.index', ['from' => now()->subDays(5)->toDateString(), 'to' => now()->toDateString(), 'group' => 'day']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Setting/Ai/Usage/IndexPage')->where('filters.group', 'day')->has('report.totals'));

    $this->get(route('ai-usage.index', ['from' => '2026-05-10', 'to' => '2026-05-01']))->assertSessionHasErrors('to');
});

test('prices are saved with the service and a bad price is refused', function () {
    $provider = AiProvider::create(['name' => 'Bulut', 'driver' => 'openai', 'default_model' => 'g']);
    $payload = ['name' => 'Bulut', 'driver' => 'openai', 'default_model' => 'g', 'is_active' => true];

    $this->actingAs($this->admin)->put(route('ai-provider.update', $provider), $payload + [
        'price_input_per_million' => 2.5, 'price_output_per_million' => 10, 'model_prices' => [['model' => 'g-big', 'input' => 5, 'output' => 20]],
    ])->assertSessionHasNoErrors();
    expect($provider->fresh())->price_input_per_million->toEqual(2.5)->and($provider->fresh()->model_prices[0]['model'])->toBe('g-big');

    $this->put(route('ai-provider.update', $provider), $payload + ['price_input_per_million' => -1])->assertSessionHasErrors('price_input_per_million');
});

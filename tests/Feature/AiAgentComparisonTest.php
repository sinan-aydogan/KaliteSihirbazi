<?php

use App\Models\AiAgent;
use App\Models\AiAgentComparison;
use App\Models\AiProvider;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->provider = AiProvider::create([
        'name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true,
        'price_input_per_million' => 2, 'price_output_per_million' => 10,
    ]);
    $this->agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $this->provider->id, 'is_active' => true,
    ]);
    Http::swap(new Factory);
});

function side(string $key, string $label, array $extra = []): array
{
    return $extra + ['key' => $key, 'label' => $label, 'version' => null, 'model' => 'm', 'provider' => 'Yerel', 'prompt_tokens' => 10, 'completion_tokens' => 5, 'duration_ms' => 800, 'cost' => 0.0001];
}

it('puts the cost of a test run in its figures', function () {
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'm', 'done' => true, 'prompt_eval_count' => 1000000, 'eval_count' => 500000], 200)]);

    $body = $this->actingAs($this->admin)->post(route('ai-agent.playground', $this->agent->id), ['context_text' => 'metin'])->streamedContent();

    expect($body)->toContain('"cost":7')->and($body)->toContain('"currency"');
});

it('runs a side with a model other than the agent\'s own through the draft path', function () {
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Yanıt'], 'model' => 'baska-model', 'done' => true], 200)]);

    $this->actingAs($this->admin)->post(route('ai-agent.playground', $this->agent->id), [
        'context_text' => 'metin', 'draft' => ['system_instructions' => 'eski talimat', 'model' => 'baska-model'],
    ])->assertOk()->streamedContent();

    Http::assertSent(fn ($request) => ($request->data()['model'] ?? null) === 'baska-model' && str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'eski talimat'));
});

it('keeps the winner a person picked and tallies how each setup fared', function () {
    $post = fn (string $winner, array $a, array $b) => $this->actingAs($this->admin)->postJson(route('ai-agent.comparison.store', $this->agent->id), ['winner' => $winner, 'side_a' => $a, 'side_b' => $b]);

    $post('a', side('live', 'Canlı'), side('v1', 'v1', ['version' => 1]))->assertOk();
    $post('b', side('live', 'Canlı'), side('v1', 'v1', ['version' => 1]))->assertOk();
    $response = $post('b', side('live', 'Canlı'), side('v1', 'v1', ['version' => 1]))->assertOk();

    expect(AiAgentComparison::count())->toBe(3)->and(AiAgentComparison::first()->user_id)->toBe($this->admin->id);
    $response->assertJsonPath('total', 3)
        ->assertJsonPath('setups.0.key', 'v1')->assertJsonPath('setups.0.wins', 2)->assertJsonPath('setups.0.losses', 1)
        ->assertJsonPath('setups.1.key', 'live')->assertJsonPath('setups.1.wins', 1);

    $post('tie', side('live', 'Canlı'), side('v1', 'v1'))->assertJsonPath('setups.0.ties', 1);
});

it('validates the winner and the sides', function () {
    $this->actingAs($this->admin)->postJson(route('ai-agent.comparison.store', $this->agent->id), ['winner' => 'c', 'side_a' => side('a', 'A')])
        ->assertJsonValidationErrors(['winner', 'side_b']);
});

it('shows the tally on the agent page and keeps comparing to those who may update', function () {
    $this->agent->comparisons()->create(['side_a' => side('live', 'Canlı'), 'side_b' => side('draft', 'Taslak'), 'winner' => 'b', 'user_id' => $this->admin->id]);

    $this->actingAs($this->admin)->get(route('ai-agent.show', $this->agent->id))
        ->assertInertia(fn ($page) => $page->where('comparisonStats.total', 1)->where('comparisonStats.setups.0.key', 'draft'));

    $this->actingAs(User::factory()->create())->postJson(route('ai-agent.comparison.store', $this->agent->id), ['winner' => 'a', 'side_a' => side('a', 'A'), 'side_b' => side('b', 'B')])->assertForbidden();
});

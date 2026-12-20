<?php

use App\Jobs\RunAgentEvaluation;
use App\Models\AiAgent;
use App\Models\AiAgentEvalCase;
use App\Models\AiAgentEvalRun;
use App\Models\AiProvider;
use App\Models\Capa;
use App\Models\User;
use App\Services\Ai\Evaluation\CaseScorer;
use App\Services\Ai\Evaluation\EvaluationRunner;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);
    $this->agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $this->provider->id, 'is_active' => true,
    ]);
    $this->capa = Capa::create([
        'title' => 'Kalibrasyon hatası', 'type' => 'corrective', 'description' => 'Terazi kalibrasyonu geçmiş.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
    Http::swap(new Factory);
});

function evalCase(AiAgent $agent, array $attributes = []): AiAgentEvalCase
{
    return $agent->evalCases()->create($attributes + [
        'title' => 'Kalibrasyon', 'context_text' => 'Terazi kalibrasyonu geçmiş.', 'must_include' => ['kalibrasyon'], 'must_not_include' => ['kesinlikle'],
    ]);
}

function fakeAnswer(string $text): void
{
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => $text], 'model' => 'm', 'done' => true, 'prompt_eval_count' => 10, 'eval_count' => 5], 200)]);
}

it('scores an answer by phrases it must and must not contain and by length', function () {
    $case = new AiAgentEvalCase(['must_include' => ['KALİBRASYON', 'etiket'], 'must_not_include' => ['kesinlikle'], 'max_chars' => 50]);
    $scorer = new CaseScorer;

    $good = $scorer->rules($case, 'Kalibrasyon yapılır, etiket yapıştırılır.');
    expect($good['rules_ok'])->toBeTrue()->and($good['rule_score'])->toBe(100);

    $bad = $scorer->rules($case, 'Kesinlikle kalibrasyon yapılır; etiket vurgusu çok uzun bir açıklamayla birlikte verilmiştir.');
    expect($bad['rules_ok'])->toBeFalse()->and($bad['rule_score'])->toBe(50);

    expect($scorer->rules(new AiAgentEvalCase, 'her şey')['rule_score'])->toBe(100);
});

it('lets a judge lower the result but never rescue a broken rule', function () {
    $scorer = new CaseScorer;
    $rulesOk = ['checks' => [], 'rule_score' => 100, 'rules_ok' => true];
    $rulesBroken = ['checks' => [], 'rule_score' => 50, 'rules_ok' => false];

    expect($scorer->result($rulesOk, null))->toBe(['passed' => true, 'score' => 100])
        ->and($scorer->result($rulesOk, ['score' => 40, 'reason' => 'zayıf']))->toBe(['passed' => false, 'score' => 70])
        ->and($scorer->result($rulesBroken, ['score' => 100, 'reason' => 'iyi']))->toBe(['passed' => false, 'score' => 75]);
});

it('runs every active scenario and keeps the totals', function () {
    evalCase($this->agent);
    evalCase($this->agent, ['title' => 'Yasak', 'must_not_include' => ['kalibrasyon'], 'must_include' => null]);
    evalCase($this->agent, ['title' => 'Kapalı', 'is_active' => false]);
    fakeAnswer('Cihaz için kalibrasyon yapılmalı.');

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertRedirect();

    $run = AiAgentEvalRun::first();
    expect($run->status)->toBe('completed')
        ->and($run->total)->toBe(2)->and($run->passed)->toBe(1)
        ->and($run->score)->toBe(50.0)
        ->and($run->ai_agent_version_id)->not->toBeNull();

    $results = $run->results;
    expect($results->firstWhere('case_title', 'Kalibrasyon')->passed)->toBeTrue()
        ->and($results->firstWhere('case_title', 'Yasak')->passed)->toBeFalse()
        ->and($results->first()->response_text)->toContain('kalibrasyon')
        ->and($results->first()->prompt_tokens)->toBe(10);
});

it('uses a record of the agent module as the input', function () {
    evalCase($this->agent, ['context_text' => null, 'record_id' => $this->capa->id, 'must_include' => ['terazi'], 'must_not_include' => null]);
    fakeAnswer('Terazi kalibre edilmeli.');

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live']);

    Http::assertSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'Kalibrasyon hatası'));
    expect(AiAgentEvalRun::first()->passed)->toBe(1);
});

it('fails a scenario whose record is gone or whose service errors, not the whole run', function () {
    evalCase($this->agent, ['title' => 'Kayıp', 'context_text' => null, 'record_id' => 999999]);
    evalCase($this->agent);
    Http::fake(['localhost:11434/*' => Http::response(['error' => 'boom'], 500)]);

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live']);

    $run = AiAgentEvalRun::first();
    expect($run->status)->toBe('completed')->and($run->passed)->toBe(0)->and($run->total)->toBe(2);
    expect($run->results->every(fn ($r) => filled($r->error)))->toBeTrue();
});

it('evaluates the draft instead of the live agent and remembers which draft', function () {
    evalCase($this->agent);
    $this->agent->update(['draft' => ['system_instructions' => 'TASLAK-TALIMATI', 'model' => null, 'temperature' => null, 'top_p' => null, 'max_tokens' => null]]);
    fakeAnswer('Kalibrasyon.');

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'draft']);

    Http::assertSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'TASLAK-TALIMATI'));
    $run = AiAgentEvalRun::first();
    expect($run->target)->toBe('draft')->and($run->draft_hash)->toBe(EvaluationRunner::draftHash($this->agent->fresh()->draft));

    $page = $this->actingAs($this->admin)->get(route('ai-agent.show', $this->agent->id));
    $page->assertInertia(fn ($p) => $p->where('draftEval.total', 1)->where('draftEval.passed', 1)->has('evalRuns', 1)->has('evalCases', 1));

    // an edited draft is a different draft: not evaluated any more
    $this->agent->update(['draft' => ['system_instructions' => 'BAŞKA', 'model' => null, 'temperature' => null, 'top_p' => null, 'max_tokens' => null]]);
    $this->actingAs($this->admin)->get(route('ai-agent.show', $this->agent->id))->assertInertia(fn ($p) => $p->where('draftEval', null));
});

it('lets a model judge score the answer when asked', function () {
    evalCase($this->agent, ['judge_criteria' => 'Somut olmalı']);
    Http::fake(['localhost:11434/*' => Http::sequence()
        ->push(['message' => ['content' => 'Kalibrasyon yapılmalı.'], 'model' => 'm', 'done' => true], 200)
        ->push(['message' => ['content' => 'Değerlendirme: {"score": 40, "reason": "Somut değil"}'], 'model' => 'm', 'done' => true], 200)]);

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live', 'use_judge' => true]);

    $result = AiAgentEvalRun::first()->results->first();
    expect($result->passed)->toBeFalse()->and($result->score)->toBe(70)->and($result->judge['score'])->toBe(40)->and($result->judge['reason'])->toBe('Somut değil');
});

it('falls back to the rules when the judge answers nonsense', function () {
    evalCase($this->agent, ['judge_criteria' => 'Somut olmalı']);
    Http::fake(['localhost:11434/*' => Http::sequence()
        ->push(['message' => ['content' => 'Kalibrasyon yapılmalı.'], 'model' => 'm', 'done' => true], 200)
        ->push(['message' => ['content' => 'bilmiyorum'], 'model' => 'm', 'done' => true], 200)]);

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live', 'use_judge' => true]);

    $result = AiAgentEvalRun::first()->results->first();
    expect($result->passed)->toBeTrue()->and($result->judge)->toBeNull();
});

it('queues the run on a real queue and refuses a second one while it is active', function () {
    config(['queue.default' => 'database']);
    Queue::fake();
    evalCase($this->agent);

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertRedirect();
    Queue::assertPushed(RunAgentEvaluation::class);
    expect(AiAgentEvalRun::first()->status)->toBe('queued');

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertSessionHasErrors('target');
    expect(AiAgentEvalRun::count())->toBe(1);
});

it('closes runs that stopped without finishing', function () {
    $run = $this->agent->evalRuns()->create(['target' => 'live', 'status' => 'running']);
    AiAgentEvalRun::whereKey($run->id)->update(['updated_at' => now()->subHours(3)]);

    AiAgentEvalRun::closeLost();

    expect($run->fresh()->status)->toBe('failed')->and($run->fresh()->finished_at)->not->toBeNull();
});

it('refuses runs without scenarios, without a service or without a draft', function () {
    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertSessionHasErrors('target');

    evalCase($this->agent);
    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'draft'])->assertSessionHasErrors('target');

    $this->agent->update(['ai_provider_id' => null]);
    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertSessionHasErrors('target');
    expect(AiAgentEvalRun::count())->toBe(0);
});

it('manages scenarios and validates them', function () {
    $this->actingAs($this->admin)->post(route('ai-agent-eval-case.store', $this->agent->id), ['title' => 'Boş'])->assertSessionHasErrors('context_text');

    $this->actingAs($this->admin)->post(route('ai-agent-eval-case.store', $this->agent->id), [
        'title' => 'Yeni', 'context_text' => 'metin', 'must_include' => [' a ', '', 'b'], 'must_not_include' => [], 'max_chars' => 200,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $case = $this->agent->evalCases()->first();
    expect($case->must_include)->toBe(['a', 'b'])->and($case->must_not_include)->toBeNull()->and($case->is_active)->toBeTrue();

    $this->actingAs($this->admin)->put(route('ai-agent-eval-case.update', $case->id), ['title' => 'Değişti', 'context_text' => 'metin', 'is_active' => false])->assertRedirect();
    expect($case->fresh()->title)->toBe('Değişti')->and($case->fresh()->is_active)->toBeFalse();

    $this->actingAs($this->admin)->delete(route('ai-agent-eval-case.destroy', $case->id))->assertRedirect();
    expect($this->agent->evalCases()->count())->toBe(0);
});

it('keeps scenarios and results to those who may update agents', function () {
    $case = evalCase($this->agent);
    $run = $this->agent->evalRuns()->create(['target' => 'live', 'status' => 'completed']);
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('ai-agent-eval-case.store', $this->agent->id), ['title' => 'x', 'context_text' => 'y'])->assertForbidden();
    $this->actingAs($user)->delete(route('ai-agent-eval-case.destroy', $case->id))->assertForbidden();
    $this->actingAs($user)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertForbidden();
    $this->actingAs($user)->getJson(route('ai-agent-eval-run.show', $run->id))->assertForbidden();

    $this->actingAs($this->admin)->getJson(route('ai-agent-eval-run.show', $run->id))->assertOk()->assertJsonPath('run.id', $run->id);
});

it('adds example scenarios for the agent\'s kind of work, once', function () {
    $this->actingAs($this->admin)->post(route('ai-agent-eval-case.examples', $this->agent->id))->assertRedirect();
    $this->actingAs($this->admin)->post(route('ai-agent-eval-case.examples', $this->agent->id))->assertRedirect();

    $cases = $this->agent->evalCases;
    expect($cases)->toHaveCount(2)
        ->and($cases->every(fn ($case) => str_starts_with($case->title, 'Örnek:') && filled($case->context_text) && ! empty($case->must_include)))->toBeTrue();

    // and they run as they are
    fakeAnswer('Kök neden: kalibrasyon takibi yok; doğrulanmalı.');
    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $this->agent->id), ['target' => 'live'])->assertSessionHasNoErrors();
    expect(AiAgentEvalRun::first()->total)->toBe(2);
});

it('asks to acknowledge before scenarios of a personal-data agent go to an outside service', function () {
    $agent = AiAgent::create([
        'code' => 'job-application-analysis', 'name' => 'Analiz', 'module_key' => 'job_application', 'system_instructions' => 'talimat',
        'ai_provider_id' => AiProvider::create(['name' => 'Bulut', 'driver' => 'openai', 'api_key' => 'k', 'default_model' => 'm', 'is_active' => true])->id, 'is_active' => true,
    ]);
    $this->actingAs($this->admin)->post(route('ai-agent-eval-case.examples', $agent->id));
    expect($agent->evalCases)->toHaveCount(1);

    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $agent->id), ['target' => 'live'])->assertSessionHasErrors('target');
    expect(AiAgentEvalRun::count())->toBe(0);

    Http::fake(['*' => Http::response(['choices' => [['message' => ['content' => 'HACCP deneyimi var.'], 'finish_reason' => 'stop']], 'usage' => ['prompt_tokens' => 1, 'completion_tokens' => 1]], 200)]);
    config(['queue.default' => 'database']);
    Queue::fake();
    $this->actingAs($this->admin)->post(route('ai-agent-eval-run.start', $agent->id), ['target' => 'live', 'acknowledge_remote' => true])->assertSessionHasNoErrors();
    expect(AiAgentEvalRun::count())->toBe(1);
});

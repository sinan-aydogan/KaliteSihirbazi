<?php

use App\Jobs\RunJobApplicationAnalysis;
use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\AiRun;
use App\Models\AuditLog;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\Notification\NotificationMessage;
use App\Models\User;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\JobApplicationAnalysisRunner;
use App\Services\Ai\ServiceUnavailableException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

function bgAgent(): AiAgent
{
    $provider = AiProvider::create(['name' => 'Servis', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'llama3.1:8b']);

    return AiAgent::create([
        'code' => 'job-application-analysis-assistant', 'name' => 'İş Başvurusu Analiz Ajanı', 'module_key' => 'job_application',
        'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
}

function bgFake(string $answer = 'Ön değerlendirme tamam.'): void
{
    Http::swap(new Factory);
    Http::fake(['localhost:11434/api/chat' => function ($request) use ($answer) {
        return ($request->data()['stream'] ?? false)
            ? Http::response(json_encode(['message' => ['content' => $answer], 'done' => false])."\n".json_encode(['done' => true, 'prompt_eval_count' => 5, 'eval_count' => 7, 'model' => 'llama3.1:8b'])."\n", 200)
            : Http::response(['message' => ['content' => $answer], 'model' => 'llama3.1:8b'], 200);
    }]);
}

beforeEach(function () {
    Storage::fake('private_media');
    $this->user = User::factory()->create();
    AiAgent::withTrashed()->forceDelete();
    $this->application = JobApplication::factory()->create();
});

test('queuing answers at once and the run finishes with the stored analysis and a notification', function () {
    bgFake();
    bgAgent();

    $this->actingAs($this->user)
        ->postJson(route('job-application.ai-analysis.queue', $this->application), ['instruction_note' => 'Dikkat et.'])
        ->assertStatus(202)
        ->assertJsonPath('run.status', 'queued');

    // the sync queue of the test environment ran the job right after the answer
    $run = AiRun::firstOrFail();
    expect($run->status)->toBe(AiRun::SUCCEEDED)
        ->and($run->suggestion)->not->toBeNull()
        ->and($run->suggestion->response_text)->toBe('Ön değerlendirme tamam.')
        ->and($run->suggestion->suggestable_id)->toBe($this->application->id)
        ->and($run->suggestion->meta['background'])->toBeTrue()
        ->and($run->finished_at)->not->toBeNull();

    $message = NotificationMessage::firstOrFail();
    expect($message->title)->toBe('AI analizi tamamlandı')
        ->and($message->body)->toContain($this->application->code)
        ->and($message->body)->not->toContain($this->application->last_name)
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$this->user->id]);

    expect(AuditLog::where('event', 'ai_analysis')->count())->toBe(1);

    $this->actingAs($this->user)->getJson(route('job-application.ai-analysis.run', [$this->application, $run]))
        ->assertOk()->assertJsonPath('run.status', 'succeeded')->assertJsonPath('run.analysis_id', $run->ai_agent_suggestion_id);
});

test('a queued run waits for the worker and is described to the page', function () {
    Queue::fake();
    bgAgent();

    $run = $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $this->application))->assertStatus(202)->json('run');

    Queue::assertPushed(RunJobApplicationAnalysis::class, fn ($job) => $job->runId === $run['id']);
    $this->getJson(route('job-application.ai-analysis.active-run', $this->application))->assertOk()->assertJsonPath('run.id', $run['id'])->assertJsonPath('run.status', 'queued');
    expect(AiAgentSuggestion::count())->toBe(0);
});

test('a second analysis for the same application is refused while one is going on', function () {
    Queue::fake();
    bgAgent();

    $first = $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $this->application))->json('run');
    $this->postJson(route('job-application.ai-analysis.queue', $this->application))
        ->assertStatus(409)->assertJsonPath('run.id', $first['id']);

    expect(AiRun::count())->toBe(1);
});

test('queuing keeps the same KVKK rules as the live analysis', function () {
    Queue::fake();
    $agent = bgAgent();
    $agent->provider->update(['base_url' => 'https://llm.example.com', 'driver' => 'openai-compatible']);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $this->application))
        ->assertStatus(422)->assertJsonPath('requires_acknowledgement', true);
    expect(AiRun::count())->toBe(0);

    $this->postJson(route('job-application.ai-analysis.queue', $this->application), ['acknowledge_remote' => true])->assertStatus(202);
    expect(AiRun::firstOrFail()->params['acknowledge_remote'])->toBeTrue();
});

test('a run still waiting in the queue can be cancelled and the worker then skips it', function () {
    Queue::fake();
    bgAgent();
    $run = $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $this->application))->json('run');

    $this->postJson(route('job-application.ai-analysis.cancel', [$this->application, $run['id']]))
        ->assertOk()->assertJsonPath('run.status', 'cancelled');

    // the worker finds it closed: no model call is made
    bgFake();
    (new RunJobApplicationAnalysis($run['id']))->handle(app(JobApplicationAnalysisRunner::class));
    Http::assertNothingSent();
    expect(AiRun::find($run['id'])->status)->toBe(AiRun::CANCELLED)->and(AiAgentSuggestion::count())->toBe(0)->and(NotificationMessage::count())->toBe(0);
});

test('a run cancelled in the moment before the worker took it stops without calling the model', function () {
    bgFake();
    bgAgent();
    $run = AiRun::create([
        'kind' => 'job_application_analysis', 'subject_type' => $this->application->getMorphClass(), 'subject_id' => $this->application->id,
        'requested_by_id' => $this->user->id, 'params' => [], 'status' => AiRun::QUEUED, 'cancel_requested_at' => now(),
    ]);

    (new RunJobApplicationAnalysis($run->id))->handle(app(JobApplicationAnalysisRunner::class));

    Http::assertNothingSent();
    expect($run->fresh()->status)->toBe(AiRun::CANCELLED)->and(AiAgentSuggestion::count())->toBe(0)->and(NotificationMessage::count())->toBe(0);
});

test('a cancel request on a running run is shown as cancelling until the worker stops', function () {
    Queue::fake();
    bgAgent();
    $run = AiRun::create([
        'kind' => 'job_application_analysis', 'subject_type' => $this->application->getMorphClass(), 'subject_id' => $this->application->id,
        'requested_by_id' => $this->user->id, 'params' => [], 'status' => AiRun::RUNNING, 'started_at' => now(), 'heartbeat_at' => now(),
    ]);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.cancel', [$this->application, $run]))
        ->assertOk()->assertJsonPath('run.status', 'running')->assertJsonPath('run.cancelling', true);
    expect($run->fresh()->cancelRequested())->toBeTrue();
});

test('a failed run tells the person in plain words and keeps the service message for system administrators', function () {
    bgAgent();
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response('boom internal secret-host', 500)]);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $this->application))->assertStatus(202);

    $run = AiRun::firstOrFail();
    expect($run->status)->toBe(AiRun::FAILED)->and($run->error)->not->toBe('')->not->toContain('secret-host')->and($run->suggestion)->toBeNull();
    expect(NotificationMessage::firstOrFail()->title)->toBe('AI analizi tamamlanamadı');

    $this->getJson(route('job-application.ai-analysis.run', [$this->application, $run]))
        ->assertOk()->assertJsonPath('run.status', 'failed')->assertJsonPath('run.error_detail', null);

    $admin = User::factory()->create();
    $admin->assignRole(Role::firstOrCreate(['name' => 'Sistem Yöneticisi', 'guard_name' => 'web']));
    $this->actingAs($admin)->getJson(route('job-application.ai-analysis.run', [$this->application, $run]))
        ->assertOk()->assertJsonPath('run.error_detail', fn ($detail) => $detail !== null);
});

test('only the requester or a system administrator can see or cancel a run', function () {
    Queue::fake();
    bgAgent();
    $run = $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.queue', $this->application))->json('run');

    $other = User::factory()->create();
    $this->actingAs($other)->getJson(route('job-application.ai-analysis.run', [$this->application, $run['id']]))->assertNotFound();
    $this->postJson(route('job-application.ai-analysis.cancel', [$this->application, $run['id']]))->assertNotFound();
    $this->getJson(route('job-application.ai-analysis.active-run', $this->application))->assertJsonPath('run', null);

    // and a run of one application is not reachable through another
    $this->actingAs($this->user)->getJson(route('job-application.ai-analysis.run', [JobApplication::factory()->create(), $run['id']]))->assertNotFound();
});

test('runs that stopped showing signs of life are closed, live and queued ones are left alone', function () {
    $make = fn (array $attrs) => AiRun::create($attrs + [
        'kind' => 'job_application_analysis', 'subject_type' => $this->application->getMorphClass(), 'subject_id' => $this->application->id, 'requested_by_id' => $this->user->id,
    ]);
    $lost = $make(['status' => AiRun::RUNNING, 'started_at' => now()->subHour(), 'heartbeat_at' => now()->subMinutes(30)]);
    $alive = $make(['status' => AiRun::RUNNING, 'started_at' => now()->subHour(), 'heartbeat_at' => now()->subSeconds(5)]);
    $waiting = $make(['status' => AiRun::QUEUED]);

    expect(AiRun::closeLost())->toBe(1)
        ->and($lost->fresh()->status)->toBe(AiRun::FAILED)
        ->and($lost->fresh()->error)->toContain('yarıda kesildi')
        ->and($alive->fresh()->status)->toBe(AiRun::RUNNING)
        ->and($waiting->fresh()->status)->toBe(AiRun::QUEUED);

    // at start-up nothing can still be running: the command with --all closes the live one too
    $this->artisan('ai:close-lost-runs', ['--all' => true])->assertSuccessful();
    expect($alive->fresh()->status)->toBe(AiRun::FAILED)->and($waiting->fresh()->status)->toBe(AiRun::QUEUED);
});

test('the built-in engine is used by one request at a time, the others wait their turn or give up', function () {
    $provider = AiProvider::create(['name' => 'Yerel', 'driver' => AiProvider::DRIVER_LOCAL, 'default_model' => 'm']);
    $other = AiProvider::create(['name' => 'Ollama', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);
    $service = app(AiSuggestionService::class);
    $take = (new ReflectionMethod($service, 'takeEngineTurn'));

    // a service that is not the built-in engine never queues
    expect($take->invoke($service, ['provider' => $other]))->toBeNull();

    $first = $take->invoke($service, ['provider' => $provider]);
    expect($first)->not->toBeNull();

    // the engine is busy: a short wait ends as "service unavailable" (so the fallback can take over)
    $service->waitForEngine(1);
    expect(fn () => $take->invoke($service, ['provider' => $provider]))->toThrow(ServiceUnavailableException::class);

    // while waiting, a background run is able to show it is alive
    $beats = 0;
    $service->waitForEngine(1, function () use (&$beats) {
        $beats++;
    });
    try {
        $take->invoke($service, ['provider' => $provider]);
    } catch (ServiceUnavailableException) {
    }
    expect($beats)->toBeGreaterThan(0);

    $first->release();
    $service->waitForEngine(1);
    $second = $take->invoke($service, ['provider' => $provider]);
    expect($second)->not->toBeNull();
    $second->release();
});

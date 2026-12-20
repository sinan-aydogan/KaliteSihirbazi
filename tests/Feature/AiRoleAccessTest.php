<?php

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AiRun;
use App\Models\Capa;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\User;
use App\Services\Ai\AgentAccessException;
use App\Services\Ai\AiSuggestionService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    AiAgent::withTrashed()->forceDelete();
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');

    $this->qualityRole = Role::firstOrCreate(['name' => 'Kalite Uzmanı', 'guard_name' => 'web']);
    $this->qualityRole->givePermissionTo(['capa.view', 'capa.update', 'problem.view', 'problem.update']);
    $this->quality = User::factory()->create();
    $this->quality->assignRole($this->qualityRole);

    $this->otherRole = Role::firstOrCreate(['name' => 'Saha Personeli', 'guard_name' => 'web']);
    $this->otherRole->givePermissionTo(['capa.view', 'capa.update', 'problem.view', 'problem.update']);
    $this->staff = User::factory()->create();
    $this->staff->assignRole($this->otherRole);

    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm']);
    $this->agent = AiAgent::create([
        'code' => 'capa-solution-assistant', 'name' => 'DÖF Asistanı', 'module_key' => 'capa', 'system_instructions' => 'talimat',
        'ai_provider_id' => $this->provider->id, 'is_active' => true, 'allowed_roles' => [$this->qualityRole->id],
    ]);
    $this->capa = Capa::create([
        'title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'Hat durdu.',
        'opened_by_id' => $this->admin->id, 'responsible_id' => $this->admin->id, 'due_date' => now()->addWeek(),
    ]);
    Http::swap(new Factory);
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => 'Öneri'], 'model' => 'm'], 200)]);
});

test('an agent without roles is open to everyone, with roles only to those roles and the system administrator', function () {
    $open = new AiAgent(['allowed_roles' => []]);
    expect($open->isRunnableBy($this->staff))->toBeTrue()->and($open->isRunnableBy(null))->toBeTrue();

    expect($this->agent->isRunnableBy($this->quality))->toBeTrue()
        ->and($this->agent->isRunnableBy($this->staff))->toBeFalse()
        ->and($this->agent->isRunnableBy($this->admin))->toBeTrue()
        ->and($this->agent->isRunnableBy(null))->toBeFalse();
});

test('the server refuses a person whose roles do not allow the agent, on every way of running it', function () {
    $this->actingAs($this->staff)->postJson(route('capa.ai-suggestion', $this->capa))->assertForbidden();
    $this->postJson(route('capa.ai-suggestion.stream', $this->capa))->assertForbidden();
    Http::assertNothingSent();

    $this->actingAs($this->quality)->postJson(route('capa.ai-suggestion', $this->capa))->assertOk()->assertJsonPath('response_text', 'Öneri');

    // the service itself says no as well, so a background run or another caller cannot get around the controllers
    expect(fn () => app(AiSuggestionService::class)->suggest($this->agent, $this->capa, $this->staff, 'bağlam', null, []))
        ->toThrow(AgentAccessException::class, 'yetkiniz yok');
});

test('the AI button is left out of the page for a person who may not run the agent', function () {
    $this->actingAs($this->staff)->get(route('capa.show', $this->capa))
        ->assertOk()->assertInertia(fn (Assert $page) => $page->where('aiAllowed', false));

    $this->actingAs($this->quality)->get(route('capa.show', $this->capa))
        ->assertOk()->assertInertia(fn (Assert $page) => $page->where('aiAllowed', true));

    // a module without a set-up agent keeps its button (the dialog tells why it cannot run)
    AiAgent::query()->forceDelete();
    $this->actingAs($this->staff)->get(route('capa.show', $this->capa))->assertInertia(fn (Assert $page) => $page->where('aiAllowed', true));
});

test('the job application analysis follows the same rule', function () {
    $analysis = AiAgent::create([
        'code' => 'job-application-analysis-assistant', 'name' => 'İşe Alım', 'module_key' => 'job_application', 'system_instructions' => 'x',
        'ai_provider_id' => $this->provider->id, 'is_active' => true, 'allowed_roles' => [$this->qualityRole->id],
    ]);
    $application = JobApplication::factory()->create();
    $this->staff->givePermissionTo('job-application.view');

    $this->actingAs($this->staff)->postJson(route('job-application.ai-analysis.queue', $application))->assertForbidden();
    $this->postJson(route('job-application.ai-analysis', $application))->assertForbidden();
    expect(AiRun::count())->toBe(0);

    $this->actingAs($this->staff)->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page->where('aiAnalysis.allowed', false));
});

test('the roles are chosen on the agent form and must exist', function () {
    $payload = ['code' => 'rol-ajan', 'name' => 'Rol Ajan', 'system_instructions' => 'x', 'ai_provider_id' => $this->provider->id, 'module_key' => 'capa'];

    $this->actingAs($this->admin)->post(route('ai-agent.store'), $payload + ['allowed_roles' => [$this->otherRole->id]])->assertSessionHasNoErrors();
    expect(AiAgent::where('code', 'rol-ajan')->first()->allowed_roles)->toBe([$this->otherRole->id]);

    $this->post(route('ai-agent.store'), ['code' => 'rol-ajan-2'] + $payload + ['allowed_roles' => [999999]])->assertSessionHasErrors('allowed_roles.0');

    $this->get(route('ai-agent.index'))->assertInertia(fn (Assert $page) => $page->has('roles'));
});

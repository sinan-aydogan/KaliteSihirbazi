<?php

use App\Models\User;
use App\Services\Ai\Local\DetachedProcess;
use App\Services\Ai\Local\LlamaEngine;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\Process\Process;

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);

    $this->root = sys_get_temp_dir().'/ks-local-services-'.bin2hex(random_bytes(4));
    mkdir($this->root.'/engine', 0775, true);
    config(['ai.local.engine_path' => $this->root.'/engine']);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');

    $this->sleepers = [];
});

afterEach(function () {
    foreach ($this->sleepers as $process) {
        $process->stop(0);
    }
    foreach (glob($this->root.'/engine/*') ?: [] as $file) {
        @unlink($file);
    }
    @rmdir($this->root.'/engine');
    @rmdir($this->root);
});

/** A harmless long-running process standing in for a llama-server, registered the way the engine records its own. */
function fakeRunningServer(object $test, string $role, string $model): int
{
    $process = new Process(['sleep', '120']);
    $process->start();
    $test->sleepers[] = $process;

    file_put_contents(
        config('ai.local.engine_path').($role === LlamaEngine::EMBEDDING ? '/server-embedding.json' : '/server.json'),
        json_encode(['pid' => $process->getPid(), 'model' => $model, 'started_at' => time() - 90])
    );

    return $process->getPid();
}

it('lists the running model servers', function () {
    $chat = fakeRunningServer($this, LlamaEngine::CHAT, 'qwen-test');
    fakeRunningServer($this, LlamaEngine::EMBEDDING, 'bge-test');

    $services = $this->actingAs($this->admin)->getJson(route('local-services.index'))
        ->assertOk()->json('services');

    expect($services)->toHaveCount(2)
        ->and($services[0])->toMatchArray(['role' => 'chat', 'model' => 'qwen-test', 'pid' => $chat])
        ->and($services[1])->toMatchArray(['role' => 'embedding', 'model' => 'bge-test'])
        ->and($services[0]['started_at'])->toBeInt();
});

it('lists nothing when no server runs or its state is stale', function () {
    $this->actingAs($this->admin)->getJson(route('local-services.index'))->assertOk()->assertExactJson(['services' => []]);

    file_put_contents($this->root.'/engine/server.json', json_encode(['pid' => 999999, 'model' => 'gone', 'started_at' => time()]));
    $this->actingAs($this->admin)->getJson(route('local-services.index'))->assertOk()->assertExactJson(['services' => []]);
});

it('stops a single server and leaves the other one running', function () {
    $chat = fakeRunningServer($this, LlamaEngine::CHAT, 'qwen-test');
    $embedding = fakeRunningServer($this, LlamaEngine::EMBEDDING, 'bge-test');

    $response = $this->actingAs($this->admin)->deleteJson(route('local-services.stop', 'chat'))->assertOk();

    // the stand-in is our own child: reap it so it does not linger as a zombie that still "exists"
    $this->sleepers[0]->isRunning();

    expect($response->json('services'))->toHaveCount(1)
        ->and($response->json('services.0.role'))->toBe('embedding')
        ->and(app(DetachedProcess::class)->alive($chat))->toBeFalse()
        ->and(app(DetachedProcess::class)->alive($embedding))->toBeTrue();
});

it('rejects an unknown role', function () {
    $this->actingAs($this->admin)->deleteJson(route('local-services.stop', 'whatever'))->assertNotFound();
});

it('is closed to users without the permission and not offered to them', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->getJson(route('local-services.index'))->assertForbidden();
    $this->actingAs($user)->deleteJson(route('local-services.stop', 'chat'))->assertForbidden();

    $this->actingAs($user)->get(route('dashboard'))->assertInertia(fn ($page) => $page->where('localServices.visible', false));
    $this->actingAs($this->admin)->get(route('dashboard'))->assertInertia(fn ($page) => $page->where('localServices.visible', true));
});

it('lets a user with the AI services update permission in', function () {
    $user = User::factory()->create();
    $user->givePermissionTo('ai-provider.update');

    $this->actingAs($user)->getJson(route('local-services.index'))->assertOk();
});

<?php

use App\Models\Process\Process;
use App\Models\QualityObjective;
use App\Models\User;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
});

test('process cards link to each other and build the process map', function () {
    $sales = Process::create(['name' => 'Satış', 'process_type' => 'core', 'purpose' => 'Sipariş almak', 'sort_order' => 1]);
    $objective = QualityObjective::create(['title' => 'Zamanında teslim', 'indicator' => 'manual', 'unit' => '%', 'direction' => 'higher', 'target' => 95, 'frequency' => 'monthly', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31']);

    $this->actingAs($this->manager)->post(route('process.store'), [
        'name' => 'Üretim', 'process_type' => 'core', 'sort_order' => 2, 'purpose' => 'Ürünü şartlara uygun üretmek',
        'upstream_ids' => [$sales->id], 'downstream_ids' => [], 'objective_ids' => [$objective->id], 'risk_ids' => [], 'document_ids' => [], 'is_active' => true,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $production = Process::where('name', 'Üretim')->firstOrFail();
    expect($production->upstream_ids)->toBe([$sales->id])->and($production->objective_ids)->toBe([$objective->id]);

    // A process cannot be its own neighbour; unknown ids are refused
    $this->put(route('process.update', $production->id), [
        'name' => 'Üretim', 'process_type' => 'core', 'purpose' => 'x', 'upstream_ids' => [$sales->id, $production->id], 'downstream_ids' => [], 'objective_ids' => [], 'risk_ids' => [], 'document_ids' => [],
    ])->assertRedirect();
    expect($production->fresh()->upstream_ids)->toBe([$sales->id]);
    $this->put(route('process.update', $production->id), ['name' => 'Üretim', 'process_type' => 'core', 'purpose' => 'x', 'risk_ids' => [99999]])
        ->assertSessionHasErrors('risk_ids.0');

    $this->get(route('process.index'))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('extra.map.1.id', 'core')
        ->where('extra.map.1.items.0.name', 'Satış')
        ->where('extra.map.1.items.1.name', 'Üretim'));
});

test('employees can read process cards but not change them', function () {
    $worker = User::factory()->create();
    $worker->assignRole(RoleTemplates::defaultEmployeeRole());
    $process = Process::create(['name' => 'Satış', 'process_type' => 'core', 'purpose' => 'x']);

    $this->actingAs($worker)->get(route('process.show', $process->id))->assertOk();
    $this->post(route('process.store'), ['name' => 'X', 'process_type' => 'core', 'purpose' => 'x'])->assertForbidden();
});

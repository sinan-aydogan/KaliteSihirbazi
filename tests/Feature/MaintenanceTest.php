<?php

use App\Models\Machine;
use App\Models\Maintenance\MaintenancePlan;
use App\Models\Maintenance\MaintenanceRecord;
use App\Models\User;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->operator = User::factory()->create();
    $this->operator->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->tech = User::factory()->create();
    $this->tech->assignRole('Bakım Sorumlusu');
    $this->machine = Machine::factory()->create();
});

test('an operator reports a breakdown and maintenance closes it with downtime', function () {
    $this->actingAs($this->operator)->post(route('maintenance-record.store'), [
        'machine_id' => $this->machine->id, 'record_type' => 'breakdown', 'description' => 'Hidrolik kaçak',
        'started_at' => '2026-12-10T08:00', 'finished_at' => '2026-12-10T09:00', 'performed_by_id' => $this->operator->id,
    ])->assertRedirect();
    $record = MaintenanceRecord::firstOrFail();
    // Operators cannot close the breakdown themselves
    expect($record->status)->toBe('open')->and($record->finished_at)->toBeNull()->and($record->reported_by_id)->toBe($this->operator->id);

    $this->actingAs($this->tech)->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.maintenance-record', 1));
    $this->put(route('maintenance-record.update', $record->id), [
        'machine_id' => $this->machine->id, 'record_type' => 'breakdown', 'description' => 'Hidrolik kaçak', 'started_at' => '2026-12-10T08:00',
        'finished_at' => '2026-12-10T10:30', 'work_done' => 'Conta değişti', 'performed_by_id' => $this->tech->id,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $record->refresh();
    expect($record->status)->toBe('done')->and($record->downtime_minutes)->toBe(150);

    // The operator sees only their own reports
    MaintenanceRecord::create(['machine_id' => $this->machine->id, 'record_type' => 'planned', 'description' => 'Yağlama', 'started_at' => now()]);
    $this->actingAs($this->operator)->get(route('maintenance-record.index'))->assertInertia(fn (AssertableInertia $p) => $p->where('tableData.total', 1));
});

test('finishing a planned maintenance moves the plan forward', function () {
    $this->actingAs($this->tech)->post(route('maintenance-plan.store'), [
        'machine_id' => $this->machine->id, 'title' => 'Aylık yağlama', 'maintenance_type' => 'lubrication',
        'interval_value' => 1, 'interval_unit' => 'month', 'responsible_id' => $this->tech->id, 'is_active' => true,
    ])->assertRedirect();
    $plan = MaintenancePlan::firstOrFail();
    expect($plan->next_due_at->toDateString())->toBe(today()->toDateString());

    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.maintenance-plan', 1));

    $this->post(route('maintenance-record.store'), [
        'machine_id' => $this->machine->id, 'maintenance_plan_id' => $plan->id, 'record_type' => 'planned', 'description' => 'Aylık yağlama',
        'started_at' => '2026-12-31T08:00', 'finished_at' => '2026-12-31T08:30',
    ])->assertRedirect();

    $plan->refresh();
    expect($plan->last_done_at->toDateString())->toBe('2026-12-31')->and($plan->next_due_at->toDateString())->toBe('2027-01-31');
});

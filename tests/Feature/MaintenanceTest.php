<?php

use App\Models\HumanResources\Employee\Employee;
use App\Models\Machine;
use App\Models\Maintenance\MaintenancePlan;
use App\Models\Maintenance\MaintenanceRecord;
use App\Models\Maintenance\SparePart;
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
        'started_at' => '2026-12-10T08:00', 'finished_at' => '2026-12-10T09:00',
    ])->assertRedirect();
    $record = MaintenanceRecord::firstOrFail();
    // Operators cannot close the breakdown themselves
    expect($record->status)->toBe('open')->and($record->finished_at)->toBeNull()->and($record->reported_by_id)->toBe($this->operator->id);

    $this->actingAs($this->tech)->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.maintenance-record', 1));
    $this->put(route('maintenance-record.update', $record->id), [
        'machine_id' => $this->machine->id, 'record_type' => 'breakdown', 'description' => 'Hidrolik kaçak', 'started_at' => '2026-12-10T08:00',
        'finished_at' => '2026-12-10T10:30', 'work_done' => 'Conta değişti',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $record->refresh();
    expect($record->status)->toBe('done')->and($record->downtime_minutes)->toBe(150);

    // The operator sees only their own reports
    MaintenanceRecord::create(['machine_id' => $this->machine->id, 'record_type' => 'planned', 'description' => 'Yağlama', 'started_at' => now()]);
    $this->actingAs($this->operator)->get(route('maintenance-record.index'))->assertInertia(fn (AssertableInertia $p) => $p->where('tableData.total', 1));
});

test('a technician is assigned to a maintenance record', function () {
    $this->actingAs($this->tech)->post(route('maintenance-record.store'), [
        'machine_id' => $this->machine->id, 'record_type' => 'breakdown', 'description' => 'Motor sesi', 'started_at' => '2026-12-10T08:00',
    ])->assertRedirect();
    $record = MaintenanceRecord::firstOrFail();
    $department = \App\Models\Department::create(['code' => 'BKM', 'name' => 'Bakım']);
    $employee = Employee::factory()->create(['department_id' => $department->id]);

    $this->post(route('maintenance-record.action', ['id' => $record->id, 'action' => 'addtechnician']), [
        'employee_id' => $employee->id, 'role' => 'Sorumlu', 'spent_minutes' => 45,
    ])->assertSessionHasNoErrors();

    expect($record->technicians()->count())->toBe(1);
    $technician = $record->technicians()->first();
    expect($technician->employee_id)->toBe($employee->id)->and($technician->role)->toBe('Sorumlu')->and($technician->spent_minutes)->toBe(45);

    $this->post(route('maintenance-record.action', ['id' => $record->id, 'action' => 'removetechnician']), ['id' => $technician->id])
        ->assertSessionHasNoErrors();
    expect($record->technicians()->count())->toBe(0);
});

test('finishing a planned maintenance moves the plan forward and snapshots its checklist', function () {
    $this->actingAs($this->tech)->post(route('maintenance-plan.store'), [
        'machine_id' => $this->machine->id, 'title' => 'Aylık yağlama', 'maintenance_type' => 'lubrication',
        'interval_value' => 1, 'interval_unit' => 'month', 'responsible_id' => $this->tech->id, 'is_active' => true,
    ])->assertRedirect();
    $plan = MaintenancePlan::firstOrFail();
    expect($plan->next_due_at->toDateString())->toBe(today()->toDateString());

    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.maintenance-plan', 1));

    $this->post(route('maintenance-plan.action', ['id' => $plan->id, 'action' => 'additem']), [
        'description' => 'Yağ seviyesini kontrol et', 'result_type' => 'ok_nok', 'is_required' => true,
    ])->assertSessionHasNoErrors();
    $this->post(route('maintenance-plan.action', ['id' => $plan->id, 'action' => 'additem']), [
        'description' => 'Motor sıcaklığı', 'result_type' => 'measurement', 'expected_min' => 60, 'expected_max' => 90, 'unit' => '°C',
    ])->assertSessionHasNoErrors();
    expect($plan->checklistItems()->count())->toBe(2);

    $this->post(route('maintenance-record.store'), [
        'machine_id' => $this->machine->id, 'maintenance_plan_id' => $plan->id, 'record_type' => 'planned', 'description' => 'Aylık yağlama',
        'started_at' => '2026-12-31T08:00',
    ])->assertRedirect();
    $record = MaintenanceRecord::where('maintenance_plan_id', $plan->id)->firstOrFail();
    $results = $record->checklistResults()->orderBy('sort_order')->get();
    expect($results)->toHaveCount(2)
        ->and($results[0]->description)->toBe('Yağ seviyesini kontrol et')
        ->and($results[1]->result_type)->toBe('measurement')->and((float) $results[1]->expected_max)->toBe(90.0);

    $this->post(route('maintenance-record.action', ['id' => $record->id, 'action' => 'savechecklist']), [
        'results' => [
            ['id' => $results[0]->id, 'result' => 'ok'],
            ['id' => $results[1]->id, 'measurement_value' => 95, 'note' => 'Normalin üstünde'],
        ],
    ])->assertSessionHasNoErrors();
    $results[1]->refresh();
    expect($results[1]->isOutOfRange())->toBeTrue();

    $this->put(route('maintenance-record.update', $record->id), [
        'machine_id' => $this->machine->id, 'maintenance_plan_id' => $plan->id, 'record_type' => 'planned', 'description' => 'Aylık yağlama',
        'started_at' => '2026-12-31T08:00', 'finished_at' => '2026-12-31T08:30',
    ])->assertRedirect();

    $plan->refresh();
    expect($plan->last_done_at->toDateString())->toBe('2026-12-31')->and($plan->next_due_at->toDateString())->toBe('2027-01-31');
});

test('finishing a record with parts deducts stock once, and reversing a removed part restores it', function () {
    $part = SparePart::create(['name' => 'V Kayışı', 'unit' => 'Adet', 'stock_quantity' => 10]);

    $this->actingAs($this->tech)->post(route('maintenance-record.store'), [
        'machine_id' => $this->machine->id, 'record_type' => 'repair', 'description' => 'Kayış değişimi', 'started_at' => '2026-12-10T08:00',
    ])->assertRedirect();
    $record = MaintenanceRecord::firstOrFail();

    $this->post(route('maintenance-record.action', ['id' => $record->id, 'action' => 'addpart']), [
        'spare_part_id' => $part->id, 'quantity' => 2,
    ])->assertSessionHasNoErrors();
    expect($part->fresh()->stock_quantity)->toBe('10.000');

    $this->put(route('maintenance-record.update', $record->id), [
        'machine_id' => $this->machine->id, 'record_type' => 'repair', 'description' => 'Kayış değişimi',
        'started_at' => '2026-12-10T08:00', 'finished_at' => '2026-12-10T09:00',
    ])->assertRedirect();

    $record->refresh();
    expect($record->status)->toBe('done')->and($part->fresh()->stock_quantity)->toBe('8.000')->and($record->stock_deducted_at)->not->toBeNull();
    expect($record->totalCost())->toBe(0.0);

    // Saving again (already done) must not deduct a second time
    $this->put(route('maintenance-record.update', $record->id), [
        'machine_id' => $this->machine->id, 'record_type' => 'repair', 'description' => 'Kayış değişimi',
        'started_at' => '2026-12-10T08:00', 'finished_at' => '2026-12-10T09:00', 'labor_cost' => 150,
    ])->assertRedirect();
    expect($part->fresh()->stock_quantity)->toBe('8.000');

    $row = $record->parts()->firstOrFail();
    $this->post(route('maintenance-record.action', ['id' => $record->id, 'action' => 'removepart']), ['id' => $row->id])
        ->assertSessionHasNoErrors();
    expect($part->fresh()->stock_quantity)->toBe('10.000');
});

test('spare parts are a managed master data with permission checks', function () {
    $this->actingAs($this->tech)->post(route('spare-part.store'), [
        'name' => 'Rulman 6204', 'unit' => 'Adet', 'stock_quantity' => 5, 'critical_stock_level' => 2, 'is_active' => true,
    ])->assertRedirect();
    $part = SparePart::firstOrFail();
    expect($part->code)->toStartWith('YP-');

    $this->actingAs($this->operator)->get(route('spare-part.index'))->assertForbidden();
});

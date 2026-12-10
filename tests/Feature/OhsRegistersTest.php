<?php

use App\Models\HumanResources\Employee\Employee;
use App\Models\Ohs\EmergencyDrill;
use App\Models\Ohs\HealthExamination;
use App\Models\Ohs\OhsIncident;
use App\Models\Ohs\OhsRiskAssessment;
use App\Models\Ohs\PpeAssignment;
use App\Models\User;
use App\Registers\Ohs\OhsIncidentRegister;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);

    $this->officer = User::factory()->create();
    $this->officer->assignRole('İSG Uzmanı');

    $this->employee = Employee::factory()->create(['department_id' => null, 'name' => 'Ali Usta']);
    $this->worker = User::factory()->create(['accountable_type' => $this->employee->getMorphClass(), 'accountable_id' => $this->employee->id]);
    $this->worker->assignRole(RoleTemplates::defaultEmployeeRole());
});

test('an employee reports a near miss but cannot fill in the investigation', function () {
    $this->actingAs($this->worker)->post(route('ohs-incident.store'), [
        'type' => 'near_miss',
        'title' => 'Forklift yaya yolunda',
        'occurred_at' => '2026-12-09T10:30',
        'description' => 'Forklift yaya yoluna girdi',
        'severity' => 'fatal',
        'status' => 'closed',
    ])->assertRedirect();

    $incident = OhsIncident::firstOrFail();
    expect($incident->reported_by_id)->toBe($this->worker->id)
        ->and($incident->severity)->toBeNull()
        ->and($incident->status)->toBe('reported')
        ->and($incident->code)->toStartWith('OLY-');

    // The employee sees only their own reports and cannot investigate
    $other = OhsIncident::create(['type' => 'accident', 'title' => 'Başkası', 'occurred_at' => now(), 'description' => 'x']);
    $this->get(route('ohs-incident.index'))->assertInertia(fn (AssertableInertia $p) => $p->has('tableData.data', 1)->where('register.can.update', false));
    $this->get(route('ohs-incident.show', $other->id))->assertNotFound();
    $this->put(route('ohs-incident.update', $incident->id), ['type' => 'near_miss'])->assertForbidden();

    // The OHS officer sees the new report on their start page
    $this->actingAs($this->officer)->get(route('dashboard'))
        ->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.ohs-incident', 3));
});

test('assigning an investigator starts the investigation and an accident waits for the SGK notice', function () {
    $incident = OhsIncident::create(['type' => 'accident', 'title' => 'El kesilmesi', 'occurred_at' => '2026-12-11 08:00:00', 'description' => 'x']);

    $this->actingAs($this->officer)->put(route('ohs-incident.update', $incident->id), [
        'type' => 'accident', 'title' => 'El kesilmesi', 'occurred_at' => '2026-12-11T08:00', 'description' => 'x',
        'investigator_id' => $this->officer->id, 'status' => 'reported', 'severity' => 'first_aid',
    ])->assertRedirect();

    expect($incident->fresh()->status)->toBe('investigating')
        // Friday accident: Monday, Tuesday, Wednesday
        ->and(OhsIncidentRegister::sgkDeadline(Carbon::parse('2026-12-11 08:00'))->toDateString())->toBe('2026-12-16');
});

test('Fine-Kinney score and level are computed, with the residual risk', function () {
    $this->actingAs($this->officer)->post(route('ohs-risk-assessment.store'), [
        'activity' => 'Pres', 'hazard' => 'Koruyucusuz pres', 'risk' => 'Uzuv kaybı',
        'probability' => 3, 'frequency' => 6, 'severity' => 15, 'status' => 'open',
        'residual_probability' => 0.5, 'residual_frequency' => 6, 'residual_severity' => 15,
    ])->assertRedirect();

    $risk = OhsRiskAssessment::firstOrFail();
    expect($risk->score)->toBe(270.0)->and($risk->level)->toBe('high')
        ->and($risk->residual_score)->toBe(45.0)->and($risk->residual_level)->toBe('possible');
});

test('PPE and health records are private to the employee and dates are computed', function () {
    $this->actingAs($this->officer)->post(route('ppe.store'), [
        'employee_id' => $this->employee->id, 'ppe_type' => 'safety_shoes', 'quantity' => 1, 'issued_at' => '2026-01-10', 'replacement_months' => 12,
    ])->assertRedirect();
    $this->post(route('health-examination.store'), [
        'employee_id' => $this->employee->id, 'type' => 'periodic', 'examined_at' => '2026-03-01', 'hazard_class' => 'medium', 'result' => 'fit',
    ])->assertRedirect();

    expect(PpeAssignment::firstOrFail()->next_replacement_date->toDateString())->toBe('2027-01-10')
        ->and(HealthExamination::firstOrFail()->next_exam_date->toDateString())->toBe('2029-03-01');

    $stranger = Employee::factory()->create(['department_id' => null]);
    PpeAssignment::create(['employee_id' => $stranger->id, 'ppe_type' => 'gloves', 'quantity' => 2, 'issued_at' => '2026-01-10']);

    $this->actingAs($this->worker)->get(route('ppe.index'))->assertInertia(fn (AssertableInertia $p) => $p->has('tableData.data', 1));
    $this->get(route('health-examination.index'))->assertInertia(fn (AssertableInertia $p) => $p->has('tableData.data', 1));
    $this->post(route('ppe.store'), ['employee_id' => $this->employee->id, 'ppe_type' => 'gloves', 'quantity' => 1, 'issued_at' => '2026-01-10'])->assertForbidden();
});

test('a performed drill is closed and the next one is proposed a year later', function () {
    $this->actingAs($this->officer)->post(route('emergency-drill.store'), [
        'title' => 'Yangın tahliye', 'type' => 'fire', 'planned_date' => '2026-11-01', 'status' => 'planned', 'performed_at' => '2026-11-03', 'result' => 'needs_improvement',
    ])->assertRedirect();

    $drill = EmergencyDrill::firstOrFail();
    expect($drill->status)->toBe('done')->and($drill->next_drill_date->toDateString())->toBe('2027-11-03');
});

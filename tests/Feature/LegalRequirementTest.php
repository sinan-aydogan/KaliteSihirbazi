<?php

use App\Models\Capa;
use App\Models\Compliance\LegalRequirement;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $this->user = User::factory()->create();
});

test('a legal requirement is recorded with a code, audited, and its next evaluation is computed', function () {
    $this->actingAs($this->user)->post(route('legal-requirement.store'), [
        'title' => 'İş Sağlığı ve Güvenliği Kanunu',
        'scope' => 'ohs',
        'type' => 'law',
        'reference' => '6331',
        'compliance_status' => 'compliant',
        'last_evaluated_at' => '2026-03-15',
        'evaluation_interval_months' => 6,
        'owner_id' => $this->user->id,
        'is_active' => true,
    ])->assertRedirect();

    $requirement = LegalRequirement::firstOrFail();
    expect($requirement->code)->toBe('YAS-'.now()->year.'-001')
        ->and($requirement->next_evaluation_date->toDateString())->toBe('2026-09-15')
        ->and($requirement->auditLogs()->count())->toBeGreaterThan(0);

    $this->get(route('legal-requirement.index'))->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Register/IndexPage')->has('tableData.data', 1)->where('register.key', 'legal-requirement'));
    $this->get(route('legal-requirement.show', $requirement->id))->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Register/ShowPage')->has('extra.capas', 0));
});

test('validation rejects unknown options', function () {
    $this->actingAs($this->user)->post(route('legal-requirement.store'), [
        'title' => 'X', 'scope' => 'space', 'type' => 'law', 'compliance_status' => 'compliant', 'evaluation_interval_months' => 12,
    ])->assertSessionHasErrors('scope');
});

test('a CAPA can be opened from a non-compliant requirement', function () {
    $requirement = LegalRequirement::create(['title' => 'Atık Yönetimi Yönetmeliği', 'scope' => 'environment', 'type' => 'regulation', 'compliance_status' => 'non_compliant', 'evaluation_interval_months' => 12]);

    $this->actingAs($this->user)->post(route('legal-requirement.capa', $requirement->id), [
        'title' => 'Atık beyanı yapılmamış', 'type' => 'corrective', 'responsible_id' => $this->user->id, 'due_date' => today()->addDays(10)->toDateString(),
    ])->assertRedirect();

    $capa = Capa::firstOrFail();
    expect($capa->source_id)->toBe($requirement->id);
    $this->get(route('legal-requirement.show', $requirement->id))
        ->assertInertia(fn (AssertableInertia $page) => $page->has('extra.capas', 1));
});

test('requirements due for evaluation reach the owner\'s start page', function () {
    LegalRequirement::create(['title' => 'Çevre izni', 'scope' => 'environment', 'type' => 'permit', 'compliance_status' => 'compliant',
        'evaluation_interval_months' => 12, 'owner_id' => $this->user->id, 'valid_until' => today()->addDays(10), 'next_evaluation_date' => today()->addYear()]);

    $this->actingAs($this->user)->get(route('dashboard'))
        ->assertInertia(fn (AssertableInertia $page) => $page->has('myWork.items', 1)->where('myWork.items.0.type', 'legal-requirement')->where('myWork.items.0.label', 'Yasal Şart'));
});

test('the register is closed to users without the permission', function () {
    config(['permission_modules.enforced' => true]);
    $this->actingAs($this->user)->get(route('legal-requirement.index'))->assertForbidden();
});

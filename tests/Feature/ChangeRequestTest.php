<?php

use App\Models\Change\ChangeRequest;
use App\Models\User;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->worker = User::factory()->create();
    $this->worker->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
    $this->approver = User::factory()->create();
    $this->approver->assignRole(RoleTemplates::defaultEmployeeRole());
});

test('a change goes from request to approval, implementation and verification', function () {
    $this->actingAs($this->worker)->post(route('change-request.store'), [
        'title' => 'Boya tedarikçisi değişikliği', 'change_type' => 'material', 'scope' => 'integrated', 'priority' => 'normal',
        'reason' => 'Maliyet', 'description' => 'X boyadan Y boyaya geçiş', 'approver_id' => $this->worker->id, 'status' => 'closed',
    ])->assertRedirect();
    $change = ChangeRequest::firstOrFail();
    expect($change->status)->toBe('requested')->and($change->approver_id)->toBeNull()->and($change->requested_by_id)->toBe($this->worker->id);

    // The worker may not move it on
    $this->post(route('change-request.action', ['id' => $change->id, 'action' => 'submit']))->assertForbidden();

    $this->actingAs($this->manager)->put(route('change-request.update', $change->id), [
        'title' => $change->title, 'change_type' => 'material', 'scope' => 'integrated', 'priority' => 'normal', 'reason' => 'Maliyet', 'description' => 'x',
        'owner_id' => $this->manager->id, 'approver_id' => $this->approver->id, 'implementer_id' => $this->worker->id,
        'impact_environment' => 'VOC değeri düşük, olumlu', 'customer_approval_required' => true,
    ])->assertRedirect();
    expect($change->fresh()->status)->toBe('analysis');
    $this->post(route('change-request.action', ['id' => $change->id, 'action' => 'submit']))->assertRedirect();
    expect($change->fresh()->status)->toBe('awaiting_approval');

    // The approver sees it on the start page and decides; rejection needs a reason
    $this->actingAs($this->approver)->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.change-request', 1));
    $this->get(route('change-request.show', $change->id))->assertInertia(fn (AssertableInertia $p) => $p->where('extra.allowedActions', ['decide']));
    $this->post(route('change-request.action', ['id' => $change->id, 'action' => 'decide']), ['decision' => 'rejected'])->assertSessionHasErrors('decision_note');
    $this->post(route('change-request.action', ['id' => $change->id, 'action' => 'decide']), ['decision' => 'approved'])->assertRedirect();
    expect($change->fresh()->status)->toBe('approved');

    $this->actingAs($this->worker)->post(route('change-request.action', ['id' => $change->id, 'action' => 'implemented']), ['implemented_at' => '2026-12-11'])->assertRedirect();
    $this->actingAs($this->manager)->post(route('change-request.action', ['id' => $change->id, 'action' => 'verify']), ['verification_note' => 'İlk 3 parti uygun'])->assertRedirect();

    $change->refresh();
    expect($change->status)->toBe('closed')->and($change->verified_at)->not->toBeNull();
});

test('a change cannot be submitted without an owner and approver', function () {
    $change = ChangeRequest::create(['title' => 'X', 'change_type' => 'process', 'scope' => 'quality', 'reason' => 'r', 'description' => 'd', 'status' => 'requested']);

    $this->actingAs($this->manager)->post(route('change-request.action', ['id' => $change->id, 'action' => 'submit']))
        ->assertSessionHas('message.type', 'danger');
    expect($change->fresh()->status)->toBe('requested');
});

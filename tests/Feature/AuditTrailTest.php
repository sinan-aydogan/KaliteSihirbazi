<?php

use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\Problem;
use App\Models\User;
use App\Support\Audit\AuditContext;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\Models\Role;

function auditProblem(User $author): Problem
{
    return Problem::create([
        'title' => 'Yanlış ürün etiketi',
        'description' => 'Sevkiyatta yanlış ürün etiketi kullanıldı.',
        'problem_source_type_id' => problemSourceTypeId('internal_observation'),
        'severity' => 'medium',
        'detected_by_id' => $author->id,
        'detected_date' => '2026-12-01',
    ]);
}

test('changes record who changed which fields from what to what, and nothing when nothing changed', function () {
    $user = User::factory()->create(['name' => 'Ayşe Kalite']);
    $this->actingAs($user);
    $problem = auditProblem($user);

    $logs = fn () => AuditLog::where('auditable_type', Problem::class);
    $created = $logs()->sole();
    expect($created->event)->toBe('created')
        ->and($created->user_id)->toBe($user->id)
        ->and($created->user_name)->toBe('Ayşe Kalite')
        ->and($created->new_values['title'])->toBe('Yanlış ürün etiketi')
        ->and($created->new_values)->not->toHaveKey('created_at');

    $problem->update(['severity' => 'high', 'title' => 'Yanlış ürün etiketi']);
    $updated = $logs()->latest('id')->first();
    expect($updated->event)->toBe('updated')
        ->and($updated->old_values)->toBe(['severity' => 'medium'])
        ->and($updated->new_values)->toBe(['severity' => 'high']);

    $problem->update(['severity' => 'high']);
    expect($logs()->count())->toBe(2);
});

test('a record history shows readable labels and includes its child records', function () {
    $user = User::factory()->create(['name' => 'Ayşe Kalite']);
    $responsible = User::factory()->create(['name' => 'Mehmet Üretim']);
    $this->actingAs($user);
    $capa = Capa::create([
        'title' => 'Etiket kontrolü', 'type' => 'corrective', 'description' => 'x',
        'opened_by_id' => $user->id, 'responsible_id' => $user->id, 'due_date' => now()->addWeek(),
    ]);

    $this->post(route('capa-action.store', $capa), [
        'description' => 'Etiket şablonu güncellenecek', 'responsible_id' => $responsible->id, 'due_date' => now()->addDays(3)->toDateString(),
    ])->assertSessionHasNoErrors();
    $capa->refresh()->update(['status' => 'in_progress']);

    $response = $this->getJson(route('audit-trail.show', ['model' => 'capa', 'id' => $capa->id]))->assertOk();
    $entries = collect($response->json('data'));

    $statusChange = $entries->firstWhere('event', 'updated');
    expect($statusChange['user'])->toBe('Ayşe Kalite')
        ->and(collect($statusChange['changes'])->firstWhere('field', 'status'))->toMatchArray([
            'label' => 'Durum', 'old' => 'Aksiyon Planlandı', 'new' => 'Devam Ediyor',
        ]);

    $action = $entries->first(fn ($e) => $e['model'] === 'capa-action' && $e['event'] === 'created');
    expect($action['is_child'])->toBeTrue()
        ->and($action['model_label'])->toBe('DÖF Aksiyonu')
        ->and(collect($action['changes'])->firstWhere('field', 'responsible_id')['new'])->toBe('Mehmet Üretim');
});

test('a reason sent with the request is stored with the change', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $problem = auditProblem($user);

    $this->post(route('problem.immediate-action', $problem), [
        'immediate_action' => 'Parti karantinaya alındı',
        'audit_reason' => 'Müşteri talebi üzerine',
    ])->assertSessionHasNoErrors();

    expect(AuditLog::latest('id')->first()->reason)->toBe('Müşteri talebi üzerine');
});

test('audit entries cannot be changed or deleted, and seeding can run without auditing', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    auditProblem($user);
    $log = AuditLog::where('auditable_type', Problem::class)->sole();

    expect(fn () => $log->update(['event' => 'x']))->toThrow(LogicException::class)
        ->and(fn () => $log->delete())->toThrow(LogicException::class);

    AuditContext::withoutAuditing(fn () => auditProblem($user));
    expect(AuditLog::where('auditable_type', Problem::class)->count())->toBe(1);
});

test('role permission and user role changes are recorded', function () {
    $this->seed(PermissionSeeder::class);
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $this->post(route('role.store'), ['name' => 'Denetçi', 'permissions' => ['audit.view']])->assertSessionHasNoErrors();
    $role = Role::findByName('Denetçi');
    $this->put(route('role.update', $role), ['name' => 'Denetçi', 'permissions' => ['audit.view', 'audit.update']]);

    $roleLog = AuditLog::where('auditable_type', Role::class)->latest('id')->first();
    expect($roleLog->event)->toBe('updated')
        ->and($roleLog->old_values)->toBe(['permissions' => ['audit.view']])
        ->and($roleLog->new_values)->toBe(['permissions' => ['audit.update', 'audit.view']]);

    $other = User::factory()->create();
    $this->put(route('user-management.update-roles', $other), ['roles' => ['Denetçi']]);
    $userLog = AuditLog::where('event', 'roles_updated')->sole();
    expect($userLog->auditable_id)->toBe($other->id)
        ->and($userLog->new_values)->toBe(['roles' => ['Denetçi']]);
});

test('reading a history needs the record module or the audit trail permission', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);

    $author = User::factory()->create();
    $this->actingAs($author);
    $problem = auditProblem($author);

    $outsider = User::factory()->create();
    $this->actingAs($outsider)->getJson(route('audit-trail.show', ['model' => 'problem', 'id' => $problem->id]))->assertForbidden();
    $this->get(route('audit-trail.index'))->assertForbidden();

    $outsider->givePermissionTo('problem.view');
    $this->getJson(route('audit-trail.show', ['model' => 'problem', 'id' => $problem->id]))->assertOk()->assertJsonCount(1, 'data');

    $auditor = User::factory()->create();
    $auditor->givePermissionTo('audit-trail.view');
    $this->actingAs($auditor)->get(route('audit-trail.index', ['model' => 'problem']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Setting/AuditTrail/IndexPage')->where('logs.total', 1));

    $this->getJson(route('audit-trail.show', ['model' => 'unknown', 'id' => 1]))->assertNotFound();
});

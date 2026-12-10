<?php

use App\Enums\CapaActionStatus;
use App\Models\Capa;
use App\Models\CapaAction;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

test('the dashboard lists the work waiting on the user, overdue first', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $capa = Capa::create(['title' => 'Etiket hatası', 'type' => 'corrective', 'description' => 'x', 'opened_by_id' => $other->id, 'responsible_id' => $user->id, 'due_date' => today()->addDays(5)]);
    CapaAction::create(['capa_id' => $capa->id, 'description' => 'Geciken aksiyon', 'responsible_id' => $user->id, 'due_date' => today()->subDay(), 'status' => CapaActionStatus::Pending]);
    CapaAction::create(['capa_id' => $capa->id, 'description' => 'Biten aksiyon', 'responsible_id' => $user->id, 'due_date' => today()->subDay(), 'status' => CapaActionStatus::Done]);
    CapaAction::create(['capa_id' => $capa->id, 'description' => 'Başkasının aksiyonu', 'responsible_id' => $other->id, 'due_date' => today(), 'status' => CapaActionStatus::Pending]);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Dashboard')
            ->has('myWork.items', 2)
            ->where('myWork.items.0.title', 'Geciken aksiyon')
            ->where('myWork.items.0.overdue', true)
            ->where('myWork.items.1.type', 'capa')
            ->where('myWork.counts.capa_action', 1)
        );
});

test('summary tiles and quick actions follow the user permissions', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);

    $employee = User::factory()->create();
    $employee->assignRole('Çalışan');

    $this->actingAs($employee)->get(route('dashboard'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('summary', [])
            ->where('quickActions', fn ($actions) => collect($actions)->pluck('label')->contains('Kaizen önerisi ver')
                && ! collect($actions)->pluck('label')->contains('Uygunsuzluk bildir'))
        );

    $manager = User::factory()->create();
    $manager->assignRole('Kalite Yöneticisi');
    $this->actingAs($manager)->get(route('dashboard'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('summary', fn ($tiles) => collect($tiles)->pluck('key')->contains('capas')));
});

test('department managers are asked to evaluate training effectiveness after 30 days', function () {
    $manager = User::factory()->create();
    $managerEmployee = \App\Models\HumanResources\Employee\Employee::factory()->create(['department_id' => null]);
    $manager->accountable()->associate($managerEmployee)->save();
    $department = \App\Models\Department::create(['code' => 'URT', 'name' => 'Üretim', 'type' => 'main', 'employee_id' => $managerEmployee->id]);

    $staff = collect(range(1, 2))->map(function () use ($department) {
        $u = User::factory()->create();
        $u->accountable()->associate(\App\Models\HumanResources\Employee\Employee::factory()->create(['department_id' => $department->id]))->save();

        return $u;
    });
    $outsider = User::factory()->create();

    $old = \App\Models\HumanResources\Education\Education::factory()->create(['name' => 'Forklift', 'performed_date' => today()->subDays(40), 'is_completed' => true]);
    $recent = \App\Models\HumanResources\Education\Education::factory()->create(['name' => 'Yeni', 'performed_date' => today()->subDays(5), 'is_completed' => true]);
    foreach ($staff as $u) {
        $old->participations()->create(['user_id' => $u->id, 'is_attend' => true]);
        $recent->participations()->create(['user_id' => $u->id, 'is_attend' => true]);
    }
    $old->participations()->create(['user_id' => $outsider->id, 'is_attend' => true]);

    $this->actingAs($manager)->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('myWork.counts.training_effectiveness', 1)
        ->where('myWork.items.0.title', 'Forklift')
        ->where('myWork.items.0.reason', 'Eğitim etkinliğini değerlendirin (2 kişi)'));

    \App\Models\HumanResources\Education\EducationParticipation::query()->update(['effectiveness_rating' => 'effective']);
    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->missing('myWork.counts.training_effectiveness'));
});

test('a department manager with read access can evaluate only their own staff', function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $manager = User::factory()->create();
    $manager->assignRole('Birim Yöneticisi');
    $managerEmployee = \App\Models\HumanResources\Employee\Employee::factory()->create(['department_id' => null]);
    $manager->accountable()->associate($managerEmployee)->save();
    $department = \App\Models\Department::create(['code' => 'URT', 'name' => 'Üretim', 'type' => 'main', 'employee_id' => $managerEmployee->id]);
    $mine = User::factory()->create();
    $mine->accountable()->associate(\App\Models\HumanResources\Employee\Employee::factory()->create(['department_id' => $department->id]))->save();
    $other = User::factory()->create();

    $education = \App\Models\HumanResources\Education\Education::factory()->create(['performed_date' => today()->subDays(40), 'is_completed' => true]);
    $education->participations()->create(['user_id' => $mine->id, 'is_attend' => true]);
    $education->participations()->create(['user_id' => $other->id, 'is_attend' => true]);

    $this->actingAs($manager)->get(route('education.show', $education))
        ->assertInertia(fn (AssertableInertia $p) => $p->where('evaluableUserIds', [$mine->id]));

    $this->put(route('education.evaluate-effectiveness', [$education, $mine]), ['effectiveness_rating' => 'effective', 'effectiveness_note' => 'İşe yansıdı'])
        ->assertSessionHasNoErrors();
    $this->put(route('education.evaluate-effectiveness', [$education, $other]), ['effectiveness_rating' => 'effective'])->assertForbidden();
    $this->put(route('education.update-participant', [$education, $mine]), ['is_attend' => false, 'status' => false])->assertForbidden();

    $row = $education->participations()->where('user_id', $mine->id)->sole();
    expect($row->effectiveness_rating)->toBe(\App\Enums\RiskControlEffectiveness::Effective)
        ->and($row->effectiveness_evaluated_by_id)->toBe($manager->id)
        ->and($row->is_attend)->toBeTrue();
});

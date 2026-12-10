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

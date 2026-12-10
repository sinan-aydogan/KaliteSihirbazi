<?php

use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use App\Services\Account\EmployeeAccountService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
});

function makeEmployee(array $attributes = []): Employee
{
    return Employee::factory()->create([
        'code' => 'S'.fake()->unique()->numberBetween(1000, 9999),
        'name' => 'Ayşe Yılmaz',
        'status' => 'working',
        'department_id' => null,
        'contact_info' => ['work' => ['email' => null], 'personal' => ['email' => null]],
        ...$attributes,
    ]);
}

test('ready-made roles are created with their template permissions', function () {
    expect(Role::findByName('Çalışan')->hasPermissionTo('document.view'))->toBeTrue()
        ->and(Role::findByName('Çalışan')->hasPermissionTo('document.update'))->toBeFalse()
        ->and(Role::findByName('Birim Yöneticisi')->hasPermissionTo('capa.update'))->toBeTrue();
});

test('an account opened from the employee card uses the default role and a temporary password', function () {
    $admin = User::factory()->create();
    $employee = makeEmployee();

    $this->actingAs($admin)->post(route('employee.account.store', $employee), ['username' => $employee->code])
        ->assertSessionHas('message.type', 'success')
        ->assertSessionHas('accountCredentials');

    $user = $employee->fresh()->account;
    expect($user->username)->toBe($employee->code)
        ->and($user->email)->toBeNull()
        ->and($user->must_change_password)->toBeTrue()
        ->and($user->hasRole('Çalışan'))->toBeTrue()
        ->and($employee->fresh()->has_account)->toBeTrue();

    $password = session('accountCredentials')[0]['password'];
    expect(Hash::check($password, $user->password))->toBeTrue();
});

test('a second account for the same employee is refused', function () {
    $employee = makeEmployee();
    app(EmployeeAccountService::class)->open($employee, null, $employee->code);

    $this->actingAs(User::factory()->create())->post(route('employee.account.store', $employee), ['username' => 'baska'])
        ->assertSessionHas('message.type', 'danger');
});

test('employees sign in with their username and must change the temporary password', function () {
    $employee = makeEmployee();
    $result = app(EmployeeAccountService::class)->open($employee, null, $employee->code);

    $this->post('/login', ['email' => strtolower($employee->code), 'password' => $result['password']]);
    $this->assertAuthenticatedAs($result['user']);

    $this->get(route('dashboard'))->assertRedirect(route('password.change'));

    $this->put(route('password.change.update'), ['password' => $result['password'], 'password_confirmation' => $result['password']])
        ->assertSessionHasErrors('password');

    $this->put(route('password.change.update'), ['password' => 'YeniParola2026!', 'password_confirmation' => 'YeniParola2026!'])
        ->assertRedirect(route('dashboard'));

    expect($result['user']->fresh()->must_change_password)->toBeFalse()
        ->and($result['user']->fresh()->last_login_at)->not->toBeNull();
    $this->get(route('dashboard'))->assertOk();
});

test('a passive account cannot sign in and is signed out on its next request', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();

    $active = User::factory()->create();
    $this->actingAs($active);
    $active->forceFill(['is_active' => false])->save();
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('an employee who leaves loses access', function () {
    $employee = makeEmployee();
    $user = app(EmployeeAccountService::class)->open($employee, null, $employee->code)['user'];

    $employee->update(['status' => 'left', 'leaving_date' => now()->toDateString()]);
    app(EmployeeAccountService::class)->employeeStatusChanged($employee);

    expect($user->fresh()->is_active)->toBeFalse();
});

test('accounts can be opened in bulk for employees without one', function () {
    $withEmail = makeEmployee(['contact_info' => ['work' => ['email' => 'mehmet@firma.com']]]);
    $withoutEmail = makeEmployee();
    makeEmployee(['status' => 'left']);

    $this->actingAs(User::factory()->create())
        ->post(route('user-management.open-accounts'), ['employee_ids' => [$withEmail->id, $withoutEmail->id]])
        ->assertSessionHas('message.type', 'success');

    expect(session('accountCredentials'))->toHaveCount(2)
        ->and($withEmail->fresh()->account->email)->toBe('mehmet@firma.com')
        ->and($withoutEmail->fresh()->account->username)->toBe($withoutEmail->code);
});

test('the last active system administrator cannot be switched off, nor your own account', function () {
    $admin = User::factory()->create();
    $admin->assignRole('Sistem Yöneticisi');

    $this->actingAs($admin)->put(route('user-management.update-active', $admin), ['active' => false])
        ->assertSessionHas('message.type', 'danger');
    expect($admin->fresh()->is_active)->toBeTrue();
});

test('resetting a password gives a new temporary password', function () {
    $user = User::factory()->create();

    $this->actingAs(User::factory()->create())->post(route('user-management.reset-password', $user))
        ->assertSessionHas('accountCredentials');

    expect($user->fresh()->must_change_password)->toBeTrue()
        ->and(Hash::check(session('accountCredentials')[0]['password'], $user->fresh()->password))->toBeTrue();
});

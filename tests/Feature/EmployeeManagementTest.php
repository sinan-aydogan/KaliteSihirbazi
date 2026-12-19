<?php

use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

test('authenticated user can open the employee index page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('employee.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Modules/HumanResources/Employee/IndexPage', false)
            ->has('tableData')
            ->has('departments'));
});

test('employee index serializes account avatar data', function () {
    $department = Department::factory()->create([
        'code' => 'HR',
        'name' => 'Human Resources',
    ]);
    $employee = Employee::factory()->create(['department_id' => $department->id]);
    User::factory()->create([
        'accountable_id' => $employee->id,
        'accountable_type' => Employee::class,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('employee.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('tableData.data.0.account.accountable_id', $employee->id)
            ->has('tableData.data.0.account.profile_photo_url'));
});

test('employee detail tabs return their inertia pages', function (string $routeName, string $component) {
    $department = Department::factory()->create([
        'code' => 'OPS',
        'name' => 'Operations',
    ]);
    $employee = Employee::factory()->create(['department_id' => $department->id]);

    $this->actingAs(User::factory()->create())
        ->get(route($routeName, $employee))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component($component, false)
            ->where('employee.id', $employee->id));
})->with([
    ['employee-time-off.index', 'Modules/HumanResources/Employee/Pages/TimeOff'],
    ['employee-debt.index', 'Modules/HumanResources/Employee/Pages/Debt'],
    ['employee-education.index', 'Modules/HumanResources/Employee/Pages/Education'],
]);

test('legacy employee detail route redirects to personal information', function () {
    $employee = Employee::factory()->create(['department_id' => null]);

    $this->actingAs(User::factory()->create())
        ->get(route('employee.show', $employee))
        ->assertRedirect(route('employee-personal-info.index', $employee));
});

test('job description index renders records without a department', function () {
    JobDescription::create([
        'code' => 'JD-001',
        'name' => 'Unassigned Role',
        'staff_type' => 'white',
        'department_id' => null,
        'responsibilities' => [],
        'powers' => [],
        'requirements' => [],
        'skills' => [],
        'working_conditions' => [],
        'working_tools' => [],
        'working_hours' => [],
        'overtime_status' => [],
        'travel_status' => [],
        'status' => true,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('job-description.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Modules/HumanResources/JobDescription/IndexPage', false)
            ->has('tableData.data', 1));
});

test('deleted job description route is available', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('job-description.deleted'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Modules/HumanResources/JobDescription/DeletedPage', false)
            ->has('tableData.data'));
});

function archivableEmployee(): Employee
{
    return Employee::factory()->create([
        'department_id' => Department::create(['code' => 'D'.fake()->unique()->numerify('####'), 'name' => 'Birim', 'type' => 'main'])->id,
    ]);
}

function systemAdministrator(): User
{
    Role::findOrCreate('Sistem Yöneticisi');

    return User::factory()->create()->assignRole('Sistem Yöneticisi');
}

test('deleting an employee only archives them: the record and every link stay', function () {
    $department = Department::create(['code' => 'URT', 'name' => 'Üretim', 'type' => 'main']);
    $employee = Employee::factory()->create(['department_id' => $department->id]);
    $department->update(['employee_id' => $employee->id]);
    DB::table('devices')->insert(['code' => 'CIH-1', 'name' => 'Cihaz', 'responsible_id' => $employee->id, 'created_at' => now(), 'updated_at' => now()]);

    $this->actingAs(User::factory()->create())->delete(route('employee.destroy', $employee))
        ->assertRedirect(route('employee.index'))
        ->assertSessionHas('message.type', 'success');

    expect(Employee::find($employee->id))->toBeNull()
        ->and(Employee::withTrashed()->find($employee->id)?->trashed())->toBeTrue()
        ->and($department->fresh()->employee_id)->toBe($employee->id)
        ->and(DB::table('devices')->where('responsible_id', $employee->id)->count())->toBe(1);
});

test('archiving an employee closes their login account', function () {
    $employee = archivableEmployee();
    $account = User::factory()->create(['accountable_id' => $employee->id, 'accountable_type' => $employee->getMorphClass(), 'is_active' => true]);

    $this->actingAs(User::factory()->create())->delete(route('employee.destroy', $employee))
        ->assertSessionHas('message.type', 'success');

    expect(Employee::find($employee->id))->toBeNull()
        ->and($account->fresh()->is_active)->toBeFalse();
});

test('you cannot archive the employee behind your own account or the last active system administrator', function () {
    $admin = systemAdministrator();
    $employee = archivableEmployee();
    $admin->forceFill(['accountable_id' => $employee->id, 'accountable_type' => $employee->getMorphClass()])->save();

    $this->actingAs($admin)->delete(route('employee.destroy', $employee))->assertSessionHas('message.type', 'danger');

    $other = systemAdministrator();
    $adminEmployee = archivableEmployee();
    $admin->forceFill(['accountable_id' => null, 'accountable_type' => null])->save();
    $admin->update(['is_active' => false]);
    $other->forceFill(['accountable_id' => $adminEmployee->id, 'accountable_type' => $adminEmployee->getMorphClass()])->save();

    $this->actingAs(User::factory()->create())->delete(route('employee.destroy', $adminEmployee))->assertSessionHas('message.type', 'danger');

    expect(Employee::find($employee->id))->not->toBeNull()
        ->and(Employee::find($adminEmployee->id))->not->toBeNull();
});

test('an archived employee is listed in the deleted items and can be restored', function () {
    $employee = archivableEmployee();
    $employee->delete();

    $this->actingAs(User::factory()->create())->get(route('employee.deleted'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Modules/HumanResources/Employee/DeletedPage', false)
            ->where('tableData.total', 1)
            ->where('canPermanentDelete', false));

    $this->actingAs(User::factory()->create())->get(route('employee.restore', $employee->id))
        ->assertRedirect(route('employee.index'));

    expect(Employee::find($employee->id))->not->toBeNull();
});

test('only a system administrator can delete an employee permanently', function () {
    $employee = archivableEmployee();
    $employee->delete();

    $this->actingAs(User::factory()->create())->delete(route('employee.permanent-delete', $employee->id))->assertForbidden();
    expect(Employee::withTrashed()->find($employee->id))->not->toBeNull();

    $this->actingAs(systemAdministrator())->get(route('employee.deleted'))
        ->assertInertia(fn (Assert $page) => $page->where('canPermanentDelete', true));

    $this->actingAs(systemAdministrator())->delete(route('employee.permanent-delete', $employee->id))
        ->assertRedirect(route('employee.deleted'))
        ->assertSessionHas('message.type', 'danger');

    expect(Employee::withTrashed()->find($employee->id))->toBeNull();
});

test('permanent deletion needs the employee archived first', function () {
    $employee = archivableEmployee();

    $this->actingAs(systemAdministrator())->delete(route('employee.permanent-delete', $employee->id))
        ->assertSessionHas('message.type', 'danger');

    expect(Employee::find($employee->id))->not->toBeNull();
});

test('permanent deletion is refused while a user account or records still depend on the employee', function () {
    $withAccount = archivableEmployee();
    User::factory()->create(['accountable_id' => $withAccount->id, 'accountable_type' => $withAccount->getMorphClass()]);
    $withAccount->delete();

    $withDevice = archivableEmployee();
    DB::table('devices')->insert(['code' => 'CIH-2', 'name' => 'Cihaz', 'responsible_id' => $withDevice->id, 'created_at' => now(), 'updated_at' => now()]);
    $withDevice->delete();

    $admin = systemAdministrator();
    $this->actingAs($admin)->delete(route('employee.permanent-delete', $withAccount->id))->assertSessionHas('message.type', 'danger');
    $this->actingAs($admin)->delete(route('employee.permanent-delete', $withDevice->id))
        ->assertSessionHas('message.content', fn (string $m) => str_contains($m, 'zimmetli cihaz'));

    expect(Employee::withTrashed()->whereKey([$withAccount->id, $withDevice->id])->count())->toBe(2);
});

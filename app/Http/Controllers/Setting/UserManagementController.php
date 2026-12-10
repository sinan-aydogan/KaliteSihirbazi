<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use App\Services\Account\EmployeeAccountService;
use App\Support\RoleTemplates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function __construct(private readonly EmployeeAccountService $accounts) {}

    public function index(): Response
    {
        return Inertia::render('Setting/User/IndexPage', [
            'users' => User::query()
                ->with(['roles:id,name', 'accountable'])
                ->orderBy('name')
                ->get()
                ->map(function (User $user) {
                    $employee = $user->accountable instanceof Employee ? $user->accountable : null;

                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'username' => $user->username,
                        'is_active' => $user->is_active,
                        'must_change_password' => $user->must_change_password,
                        'last_login_at' => $user->last_login_at?->toIso8601String(),
                        'employee' => $employee ? ['id' => $employee->id, 'code' => $employee->code, 'status' => $employee->status] : null,
                        'roles' => $user->roles->pluck('name'),
                    ];
                }),
            'roles' => Role::query()->orderBy('name')->pluck('name'),
            'roleTemplates' => collect(RoleTemplates::all())->map(fn ($t, $name) => ['name' => $name, 'description' => $t['description']])->values(),
            'employeesWithoutAccount' => $this->accounts->employeesWithoutAccount()->map(fn (Employee $e) => [
                'id' => $e->id,
                'code' => $e->code,
                'name' => $e->name,
                'department' => $e->department?->name,
                'email' => EmployeeAccountService::emailOf($e),
            ]),
            'defaultRole' => RoleTemplates::defaultEmployeeRole(),
        ]);
    }

    public function updateRoles(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'roles' => ['array'],
            'roles.*' => [Rule::exists(Role::class, 'name')],
        ]);

        $before = $user->roles()->orderBy('name')->pluck('name')->all();
        $user->syncRoles($data['roles']);
        $after = $user->roles()->orderBy('name')->pluck('name')->all();

        if ($before !== $after) {
            AuditLog::record($user, 'roles_updated', ['roles' => $before], ['roles' => $after]);
        }

        return back(303);
    }

    public function updateActive(Request $request, User $user): RedirectResponse
    {
        $active = $request->validate(['active' => ['required', 'boolean']])['active'];

        if (! $active && $user->is($request->user())) {
            return $this->fail('Kendi hesabınızı pasif yapamazsınız.');
        }
        if (! $active && $user->hasRole('Sistem Yöneticisi')
            && User::role('Sistem Yöneticisi')->where('is_active', true)->count() <= 1) {
            return $this->fail('Son aktif sistem yöneticisi pasif yapılamaz.');
        }

        $this->accounts->setActive($user, (bool) $active);
        session()->flash('message', ['type' => 'success', 'content' => $active ? "{$user->name} hesabı aktif edildi." : "{$user->name} hesabı pasif yapıldı; oturumları kapatıldı."]);

        return back(303);
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $password = $this->accounts->resetPassword($user);
        session()->flash('accountCredentials', [[
            'employee' => $user->name,
            'login' => $user->username ?? $user->email,
            'password' => $password,
        ]]);

        return back(303);
    }

    /** Open accounts for the chosen employees (username = employee code). */
    public function openAccounts(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['integer', Rule::exists(Employee::class, 'id')],
        ])['employee_ids'];

        $employees = $this->accounts->employeesWithoutAccount()->whereIn('id', $ids)->values();
        $opened = $this->accounts->openMany($employees);

        session()->flash('accountCredentials', $opened);
        session()->flash('message', ['type' => 'success', 'content' => count($opened).' kullanıcı hesabı açıldı.']);

        return back(303);
    }

    private function fail(string $message): RedirectResponse
    {
        session()->flash('message', ['type' => 'danger', 'content' => $message]);

        return back(303);
    }
}

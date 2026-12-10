<?php

namespace App\Http\Controllers\HumanResources\Employee;

use App\Http\Controllers\Controller;
use App\Models\HumanResources\Employee\Employee;
use App\Services\Account\EmployeeAccountService;
use App\Support\ModulePermission;
use App\Support\RoleTemplates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Spatie\Permission\Models\Role;

/** Opening a user account from the employee card. */
class EmployeeAccountController extends Controller
{
    public function index(Request $request, Employee $employee): Response
    {
        $account = $employee->account()->with('roles:id,name')->first();

        return Inertia::render('Modules/HumanResources/Employee/Pages/Account', [
            'employee' => $employee->loadMissing('account', 'department'),
            'userAccount' => $account ? [
                'id' => $account->id,
                'username' => $account->username,
                'email' => $account->email,
                'is_active' => $account->is_active,
                'must_change_password' => $account->must_change_password,
                'last_login_at' => $account->last_login_at?->toIso8601String(),
                'roles' => $account->roles->pluck('name'),
            ] : null,
            'suggested' => [
                'username' => $employee->code,
                'email' => EmployeeAccountService::emailOf($employee),
            ],
            'roles' => Role::query()->orderBy('name')->pluck('name'),
            'roleTemplates' => collect(RoleTemplates::all())->map(fn ($t, $name) => ['name' => $name, 'description' => $t['description']])->values(),
            'defaultRole' => RoleTemplates::defaultEmployeeRole(),
            'canManage' => ModulePermission::allows($request->user(), 'user', 'update'),
        ]);
    }

    public function store(Request $request, Employee $employee, EmployeeAccountService $accounts): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', 'required_without:email'],
            'email' => ['nullable', 'email', 'max:255', 'required_without:username'],
            'roles' => ['array'],
            'roles.*' => [Rule::exists(Role::class, 'name')],
        ], [
            'username.regex' => 'Kullanıcı adında yalnızca harf, rakam, nokta, tire ve alt çizgi kullanılabilir.',
            'username.required_without' => 'E-posta ya da kullanıcı adından en az biri gerekli.',
            'email.required_without' => 'E-posta ya da kullanıcı adından en az biri gerekli.',
        ]);

        try {
            $result = $accounts->open($employee, $data['email'] ?? null, $data['username'] ?? null, $data['roles'] ?? null);
        } catch (RuntimeException $e) {
            session()->flash('message', ['type' => 'danger', 'content' => $e->getMessage()]);

            return back(303);
        }

        session()->flash('accountCredentials', [[
            'employee' => $result['user']->name,
            'login' => $result['user']->username ?? $result['user']->email,
            'password' => $result['password'],
        ]]);
        session()->flash('message', ['type' => 'success', 'content' => 'Kullanıcı hesabı açıldı.']);

        return back(303);
    }
}

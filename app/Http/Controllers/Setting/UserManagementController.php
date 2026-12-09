<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Setting/User/IndexPage', [
            'users' => User::query()
                ->with('roles:id,name')
                ->orderBy('name')
                ->get(['id', 'name', 'email'])
                ->map(fn (User $user) => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->roles->pluck('name'),
                ]),
            'roles' => Role::query()->orderBy('name')->pluck('name'),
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
}

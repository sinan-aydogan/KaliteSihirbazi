<?php

namespace App\Services\Account;

use App\Models\AuditLog;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use App\Support\RoleTemplates;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Spatie\Permission\Models\Role;

/**
 * User accounts for employees. Accounts are opened by an administrator with
 * a temporary password that must be changed on first sign-in; staff without
 * e-mail sign in with their employee code as username.
 */
class EmployeeAccountService
{
    /** Employee statuses that mean the person no longer works here. */
    public const LEFT_STATUSES = ['left', 'retired', 'fired'];

    /**
     * Open an account for the employee.
     *
     * @param  list<string>|null  $roles  null = the default employee role
     * @return array{user: User, password: string}
     */
    public function open(Employee $employee, ?string $email, ?string $username, ?array $roles = null, ?string $password = null): array
    {
        if ($employee->account()->exists()) {
            throw new RuntimeException('Bu çalışanın zaten bir kullanıcı hesabı var.');
        }

        $email = $email ? Str::lower(trim($email)) : null;
        $username = $username ? trim($username) : null;
        if (! $email && ! $username) {
            throw new RuntimeException('Giriş için e-posta ya da kullanıcı adı gerekli.');
        }
        if ($email && User::query()->where('email', $email)->exists()) {
            throw new RuntimeException("{$email} adresi başka bir hesapta kullanılıyor.");
        }
        if ($username && User::query()->whereRaw('lower(username) = ?', [Str::lower($username)])->exists()) {
            throw new RuntimeException("{$username} kullanıcı adı başka bir hesapta kullanılıyor.");
        }

        $roles ??= [RoleTemplates::defaultEmployeeRole()];
        $password ??= self::temporaryPassword();

        $user = DB::transaction(function () use ($employee, $email, $username, $roles, $password) {
            $user = new User([
                'name' => $employee->name ?: $employee->code,
                'username' => $username,
                'email' => $email,
                'password' => Hash::make($password),
                'is_active' => true,
                'must_change_password' => true,
            ]);
            $user->email_verified_at = now();
            $user->accountable()->associate($employee);
            $user->save();

            $user->syncRoles(Role::query()->whereIn('name', $roles)->pluck('name')->all());
            $employee->forceFill(['has_account' => true])->save();

            AuditLog::record($employee, 'account_opened', null, [
                'user' => $user->name,
                'login' => $username ?? $email,
                'roles' => $roles,
            ]);

            return $user;
        });

        return ['user' => $user, 'password' => $password];
    }

    /**
     * Open accounts for every working employee without one, using the
     * employee code as username and the work (else personal) e-mail.
     *
     * @param  Collection<int, Employee>|null  $employees
     * @return list<array{employee: string, login: string, password: string}>
     */
    public function openMany(?Collection $employees = null): array
    {
        $employees ??= $this->employeesWithoutAccount();
        $opened = [];

        foreach ($employees as $employee) {
            $email = self::emailOf($employee);
            if ($email && User::query()->where('email', $email)->exists()) {
                $email = null;
            }
            try {
                $result = $this->open($employee, $email, $employee->code);
            } catch (RuntimeException) {
                continue;
            }
            $opened[] = [
                'employee' => $employee->name ?: $employee->code,
                'login' => $employee->code,
                'password' => $result['password'],
            ];
        }

        return $opened;
    }

    /** @return Collection<int, Employee> */
    public function employeesWithoutAccount(): Collection
    {
        return Employee::query()
            ->whereDoesntHave('account')
            ->where(fn ($q) => $q->whereNull('status')->orWhereNotIn('status', self::LEFT_STATUSES))
            ->with('department:id,name')
            ->orderBy('name')
            ->get();
    }

    public function setActive(User $user, bool $active): void
    {
        if ($user->is_active === $active) {
            return;
        }

        $user->forceFill(['is_active' => $active])->save();
        if (! $active) {
            $this->endSessions($user);
        }
    }

    /** New temporary password that must be changed at the next sign-in. */
    public function resetPassword(User $user): string
    {
        $password = self::temporaryPassword();
        $user->forceFill([
            'password' => Hash::make($password),
            'must_change_password' => true,
        ])->save();
        $this->endSessions($user);
        AuditLog::record($user, 'password_reset');

        return $password;
    }

    /** Close the account of an employee who left. */
    public function employeeStatusChanged(Employee $employee): void
    {
        $account = $employee->account;
        if ($account && in_array($employee->status, self::LEFT_STATUSES, true)) {
            $this->setActive($account, false);
        }
    }

    public static function emailOf(Employee $employee): ?string
    {
        $contact = (array) $employee->contact_info;
        foreach ([$contact['work']['email'] ?? null, $contact['personal']['email'] ?? null] as $email) {
            if (is_string($email) && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                return Str::lower(trim($email));
            }
        }

        return null;
    }

    /** Easy to read out or write down: no look-alike characters. */
    public static function temporaryPassword(): string
    {
        $letters = 'abcdefghjkmnpqrstuvwxyz';
        $digits = '23456789';
        $password = '';
        for ($i = 0; $i < 4; $i++) {
            $password .= $letters[random_int(0, strlen($letters) - 1)];
        }
        for ($i = 0; $i < 4; $i++) {
            $password .= $digits[random_int(0, strlen($digits) - 1)];
        }

        return ucfirst($password);
    }

    private function endSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
        $user->forceFill(['remember_token' => Str::random(60)])->save();
    }
}

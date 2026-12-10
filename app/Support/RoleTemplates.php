<?php

namespace App\Support;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Ready-made roles from config/role_templates.php.
 */
class RoleTemplates
{
    /** @return array<string, array{description: string, modules: array<string, list<string>>}> */
    public static function all(): array
    {
        return config('role_templates.roles', []);
    }

    public static function defaultEmployeeRole(): string
    {
        return (string) config('role_templates.default_employee_role', 'Çalışan');
    }

    /**
     * The template's permission names that exist (modules of later releases
     * are skipped until their migration seeds them).
     *
     * @return list<string>
     */
    public static function permissionsFor(string $role): array
    {
        $names = [];
        foreach (self::all()[$role]['modules'] ?? [] as $module => $actions) {
            foreach ($actions as $action) {
                $names[] = "{$module}.{$action}";
            }
        }

        $existing = Permission::query()->whereIn('name', $names)->pluck('name')->all();

        return array_values(array_intersect($names, $existing));
    }

    /**
     * Create the template roles. A role that already has permissions is left
     * alone, so what an administrator changed in the role matrix stays.
     */
    public static function install(): void
    {
        foreach (array_keys(self::all()) as $name) {
            $role = Role::findOrCreate($name);
            if ($role->permissions()->doesntExist()) {
                $role->givePermissionTo(self::permissionsFor($name));
            }
        }
        self::flushCache();
    }

    /**
     * Give the permissions of newly added modules to every template role
     * that lists them (used by the migration that introduces a module).
     *
     * @param  list<string>  $modules
     */
    public static function grantModules(array $modules): void
    {
        foreach (self::all() as $name => $template) {
            $names = [];
            foreach ($modules as $module) {
                foreach ($template['modules'][$module] ?? [] as $action) {
                    $names[] = "{$module}.{$action}";
                }
            }
            if ($names === []) {
                continue;
            }
            $existing = Permission::query()->whereIn('name', $names)->pluck('name')->all();
            Role::findOrCreate($name)->givePermissionTo($existing);
        }
        self::flushCache();
    }

    private static function flushCache(): void
    {
        app()['cache']->forget(config('permission.cache.key'));
    }
}

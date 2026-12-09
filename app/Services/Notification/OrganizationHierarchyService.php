<?php

namespace App\Services\Notification;

use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * "Who works under whom", derived from the department tree: a user manages
 * the departments whose manager (departments.employee_id) is their employee
 * record, plus every sub-department below them. Their subordinates are the
 * users linked to employees of those departments.
 */
class OrganizationHierarchyService
{
    /** @return Collection<int, int> department ids the user manages (incl. sub-departments) */
    public function managedDepartmentIds(User $user): Collection
    {
        $employee = $user->accountable;

        if (! $employee instanceof Employee) {
            return collect();
        }

        $roots = Department::where('employee_id', $employee->id)->pluck('id');

        return $this->withDescendants($roots);
    }

    /** @return Collection<int, int> */
    public function withDescendants(Collection $departmentIds): Collection
    {
        $all = $departmentIds->values();
        $frontier = $departmentIds;

        // Breadth-first walk; the visited check guards against cycles in bad data
        while ($frontier->isNotEmpty()) {
            $children = Department::whereIn('department_id', $frontier)
                ->whereNotIn('id', $all)
                ->pluck('id');

            $all = $all->merge($children);
            $frontier = $children;
        }

        return $all->unique()->values();
    }

    /** @return Collection<int, int> user ids of everyone in the given departments */
    public function userIdsInDepartments(Collection $departmentIds): Collection
    {
        if ($departmentIds->isEmpty()) {
            return collect();
        }

        $employeeIds = Employee::whereIn('department_id', $departmentIds)->pluck('id');

        return User::where('accountable_type', (new Employee)->getMorphClass())
            ->whereIn('accountable_id', $employeeIds)
            ->pluck('id');
    }

    /** @return Collection<int, int> user ids the given user manages (excluding themself) */
    public function subordinateUserIds(User $user): Collection
    {
        return $this->userIdsInDepartments($this->managedDepartmentIds($user))
            ->reject(fn (int $id) => $id === $user->id)
            ->values();
    }
}

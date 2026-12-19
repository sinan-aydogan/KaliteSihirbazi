<?php

namespace App\Http\Controllers\HumanResources\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use App\Services\Account\EmployeeAccountService;
use App\Support\TableFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return Inertia::render('Modules/HumanResources/Employee/IndexPage', [
            'tableData' => $this->tableFilter(Employee::with('account:id,accountable_id,accountable_type,name', 'department:id,name'), [
                'employeeName' => function (Builder $query, string $comparator, mixed $value): void {
                    $query->where(function (Builder $names) use ($comparator, $value): void {
                        TableFilter::applyValue($names, $names->qualifyColumn('name'), $comparator, $value);
                        $names->orWhereHas('account', function (Builder $account) use ($comparator, $value): void {
                            TableFilter::applyValue($account, $account->qualifyColumn('name'), $comparator, $value);
                        });
                    });
                },
                'department_id' => ['relation' => 'department', 'column' => 'name'],
            ])->latest('id')->paginate(10)->withQueryString(),
            'departments' => Department::all(['id', 'name']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function store(StoreEmployeeRequest $request)
    {
        try {
            $employee = Employee::create($request->validated());

            session()->flash('message', [
                'type' => 'success',
                'content' => __('messages.employee.created', ['employee' => $employee->name]),
            ]);

            return redirect()->back()->with([
                'employee' => $employee,
            ]);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'content' => __('messages.employee.creation_failed'),
            ]);

            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Employee $employee)
    {
        return redirect()->route('employee-personal-info.index', $employee);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return RedirectResponse
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        try {
            $employee->update($request->validated());
            // Someone who left loses access
            app(EmployeeAccountService::class)->employeeStatusChanged($employee);

            if ($employee->account && $request->name) {
                $employee->account->name = $request->name;
                $employee->push();
            }

            session()->flash('message', [
                'type' => 'success',
                'content' => __('messages.employee.updated', ['employee' => $employee->employeeName]),
            ]);

            return redirect()->back()->with([
                'employee' => $employee,
            ]);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'content' => __('messages.employee.update_failed'),
            ]);

            return redirect()->back();
        }

    }

    /**
     * Records that stop an employee from being erased for good: their foreign keys forbid it
     * (RESTRICT / NO ACTION), so the database would refuse. Links the schema defines as
     * CASCADE / SET NULL (interviewer entries, health and PPE records, department manager ...)
     * are removed or cleared together with the employee, as designed.
     *
     * @var array<string, array{0: string, 1: string}> label => [table, column]
     */
    private const DELETE_BLOCKERS = [
        'zimmetli cihaz (sorumlu)' => ['devices', 'responsible_id'],
        'zimmetli makine (sorumlu)' => ['machines', 'responsible_id'],
        'bakım kaydında teknisyen' => ['maintenance_record_technicians', 'employee_id'],
        'görev tanımı ataması yapan (atayan)' => ['job_description_assignments', 'appointer_id'],
    ];

    /** The role that may erase an employee for good (the same one Gate::before treats as all-powerful). */
    public const SUPER_ADMIN_ROLE = 'Sistem Yöneticisi';

    /**
     * Archived employees (the "silinen öğeler" list).
     */
    public function deleted()
    {
        return Inertia::render('Modules/HumanResources/Employee/DeletedPage', [
            'tableData' => $this->tableFilter(Employee::onlyTrashed()->with('department:id,name'), [
                'department_id' => ['relation' => 'department', 'column' => 'name'],
            ])->latest('deleted_at')->paginate(10)->withQueryString(),
            'canPermanentDelete' => $this->canPermanentDelete(),
        ]);
    }

    /**
     * Archive the employee: the record, its history and every link stay in place and can be
     * brought back. A login account is closed (the same as for someone who left), it is
     * not reopened by a restore.
     *
     * @return RedirectResponse
     */
    public function destroy(Employee $employee)
    {
        $name = $employee->employeeName;
        $account = $employee->account;

        // the same two guards as closing an account from user management
        if ($account && $account->is(request()->user())) {
            return $this->deleteRefused(__('messages.employee.deleteOwnAccount', ['employee' => $name]));
        }
        if ($account && $account->is_active && $account->hasRole(self::SUPER_ADMIN_ROLE)
            && User::role(self::SUPER_ADMIN_ROLE)->where('is_active', true)->count() <= 1) {
            return $this->deleteRefused(__('messages.employee.deleteLastAdmin', ['employee' => $name]));
        }

        DB::transaction(function () use ($employee): void {
            if ($account = $employee->account) {
                app(EmployeeAccountService::class)->setActive($account, false);
            }
            $employee->delete();
        });

        session()->flash('message', ['type' => 'success', 'content' => __('messages.employee.deleted', ['employee' => $name])]);

        return redirect()->route('employee.index');
    }

    public function restore(Employee $employee)
    {
        $employee->restore();

        session()->flash('message', ['type' => 'info', 'content' => __('messages.employee.restored', ['employee' => $employee->employeeName])]);

        return redirect()->route('employee.index');
    }

    /**
     * Erase an archived employee for good. Only the system administrator role may do this;
     * everyone else can only archive.
     *
     * @return RedirectResponse
     */
    public function permanentDestroy(Employee $employee)
    {
        abort_unless($this->canPermanentDelete(), 403);

        $name = $employee->employeeName;

        if (! $employee->trashed()) {
            return $this->deleteRefused(__('messages.employee.permanentNeedsArchive', ['employee' => $name]));
        }

        if ($employee->account()->exists()) {
            return $this->deleteRefused(__('messages.employee.deleteHasAccount', ['employee' => $name]));
        }

        $blocking = [];
        foreach (self::DELETE_BLOCKERS as $label => [$table, $column]) {
            $count = DB::table($table)->where($column, $employee->id)->count();
            if ($count > 0) {
                $blocking[] = "{$label}: {$count}";
            }
        }
        if ($blocking !== []) {
            return $this->deleteRefused(__('messages.employee.deleteBlocked', ['employee' => $name, 'records' => implode(', ', $blocking)]));
        }

        try {
            $employee->forceDelete();
        } catch (QueryException) {
            // a link nobody listed above: refuse cleanly instead of a server error
            return $this->deleteRefused(__('messages.employee.deleteFailed', ['employee' => $name]));
        }

        session()->flash('message', ['type' => 'danger', 'content' => __('messages.employee.permanentDeleted', ['employee' => $name])]);

        return redirect()->route('employee.deleted');
    }

    private function canPermanentDelete(): bool
    {
        return (bool) request()->user()?->isSystemAdministrator();
    }

    private function deleteRefused(string $message): RedirectResponse
    {
        session()->flash('message', ['type' => 'danger', 'content' => $message]);

        return redirect()->back();
    }
}

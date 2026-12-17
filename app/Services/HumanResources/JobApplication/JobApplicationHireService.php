<?php

namespace App\Services\HumanResources\JobApplication;

use App\Enums\JobApplicationStatus;
use App\Models\AuditLog;
use App\Models\HumanResources\Employee\Employee;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * "İşe Alım Yapıldı": opens the employee record from the candidate's data.
 * Sensitive data (phone, e-mail) is decrypted only to be copied into the
 * employee's contact info; the TCKN and address are not copied.
 */
class JobApplicationHireService
{
    /**
     * Why this candidate must not be hired as a new employee: the T.C. kimlik no is already
     * an employee's code (the app's employee identifier), or an earlier application with the
     * same T.C. no was already hired. Null when nothing stands in the way.
     */
    public function conflictFor(JobApplication $application): ?string
    {
        $nationalId = trim((string) $application->national_id);
        if ($nationalId === '') {
            return null;
        }

        $employee = Employee::where('code', $nationalId)->first();
        if ($employee) {
            return "Bu T.C. kimlik numarasıyla kayıtlı bir çalışan zaten var: {$employee->employeeName} ({$employee->code}). Aynı kişi için ikinci bir çalışan kaydı açılamaz.";
        }

        $hired = JobApplication::withTrashed()
            ->whereKeyNot($application->id)
            ->where('national_id_hash', $application->national_id_hash)
            ->whereNotNull('hired_employee_id')
            ->first();
        if ($hired) {
            return "Bu T.C. kimlik numarasıyla daha önce işe alınmış bir başvuru var: {$hired->code}. Aynı kişi için ikinci bir çalışan kaydı açılamaz.";
        }

        return null;
    }

    /**
     * @param  array{code: string, department_id?: ?int, employment_date?: ?string, employment_type?: ?string}  $data
     */
    public function hire(JobApplication $application, array $data, User $by): Employee
    {
        if ($application->hired_employee_id) {
            throw ValidationException::withMessages(['outcome' => __('messages.jobApplication.alreadyHired')]);
        }

        if ($conflict = $this->conflictFor($application)) {
            throw ValidationException::withMessages(['hire.national_id' => $conflict]);
        }

        return DB::transaction(function () use ($application, $data) {
            $employee = Employee::create([
                'code' => $data['code'],
                'name' => $application->full_name,
                'department_id' => $data['department_id'] ?? $application->department_id,
                'employment_type' => $data['employment_type'] ?? null,
                'employment_date' => $data['employment_date'] ?? now()->toDateString(),
                'birthday' => $application->birth_date,
                'status' => 'working',
                'contact_info' => [
                    'work' => ['email' => null, 'phone' => null],
                    'personal' => ['email' => $application->email, 'phone' => $application->phone],
                    'emergencyContacts' => [],
                ],
            ]);

            $application->update([
                'status' => JobApplicationStatus::Hired,
                'hired_employee_id' => $employee->id,
            ]);

            AuditLog::record($application, 'hired', null, ['employee_id' => $employee->id, 'employee_code' => $employee->code]);

            return $employee;
        });
    }
}

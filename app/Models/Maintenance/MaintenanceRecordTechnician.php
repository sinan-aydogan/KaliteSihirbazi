<?php

namespace App\Models\Maintenance;

use App\Models\HumanResources\Employee\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A technician who worked on a maintenance record.
 *
 * @property int $maintenance_record_id
 * @property int $employee_id
 * @property ?string $role
 * @property ?int $spent_minutes
 */
class MaintenanceRecordTechnician extends Model
{
    protected $fillable = ['maintenance_record_id', 'employee_id', 'role', 'spent_minutes'];

    /** @return BelongsTo<MaintenanceRecord, $this> */
    public function maintenanceRecord(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRecord::class);
    }

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}

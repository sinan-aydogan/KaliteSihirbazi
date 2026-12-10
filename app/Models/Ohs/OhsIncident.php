<?php

namespace App\Models\Ohs;

use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $type
 * @property string $title
 * @property string $status
 * @property ?string $severity
 * @property ?int $investigator_id
 * @property ?int $reported_by_id
 * @property ?int $employee_id
 * @property Carbon $occurred_at
 * @property ?Carbon $sgk_notified_at
 * @property ?Carbon $investigation_due
 * @property ?Carbon $closed_at
 */
class OhsIncident extends RegisterRecord
{
    protected $table = 'ohs_incidents';

    protected static ?string $codePrefix = 'OLY';

    protected $casts = [
        'occurred_at' => 'datetime',
        'sgk_notified_at' => 'date',
        'investigation_due' => 'date',
        'closed_at' => 'date',
        'lost_days' => 'integer',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /** @return BelongsTo<User, $this> */
    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    /** @return BelongsTo<User, $this> */
    public function investigator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'investigator_id');
    }
}

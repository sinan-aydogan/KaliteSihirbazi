<?php

namespace App\Models\Ohs;

use App\Models\HumanResources\Employee\Employee;
use App\Models\RegisterRecord;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $employee_id
 * @property string $type
 * @property string $result
 * @property ?string $hazard_class
 * @property Carbon $examined_at
 * @property ?Carbon $next_exam_date
 */
class HealthExamination extends RegisterRecord
{
    protected $table = 'health_examinations';

    protected static ?string $codePrefix = 'SM';

    protected $casts = [
        'examined_at' => 'date',
        'next_exam_date' => 'date',
    ];

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

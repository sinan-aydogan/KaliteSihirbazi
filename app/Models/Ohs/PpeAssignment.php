<?php

namespace App\Models\Ohs;

use App\Models\HumanResources\Employee\Employee;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $employee_id
 * @property string $ppe_type
 * @property ?int $issued_by_id
 * @property Carbon $issued_at
 * @property ?int $replacement_months
 * @property ?Carbon $next_replacement_date
 * @property ?Carbon $returned_at
 */
class PpeAssignment extends RegisterRecord
{
    protected $table = 'ppe_assignments';

    protected static ?string $codePrefix = 'KKD';

    protected $casts = [
        'issued_at' => 'date',
        'next_replacement_date' => 'date',
        'returned_at' => 'date',
        'acknowledged' => 'boolean',
        'quantity' => 'integer',
        'replacement_months' => 'integer',
    ];

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /** @return BelongsTo<User, $this> */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_id');
    }
}

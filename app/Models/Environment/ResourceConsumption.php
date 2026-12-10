<?php

namespace App\Models\Environment;

use App\Models\Department;
use App\Models\RegisterRecord;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $period
 * @property string $resource
 * @property float $quantity
 * @property string $unit
 * @property ?float $cost
 */
class ResourceConsumption extends RegisterRecord
{
    protected $table = 'resource_consumptions';

    protected static ?string $codePrefix = 'TKT';

    protected $casts = [
        'period' => 'date',
        'quantity' => 'float',
        'cost' => 'float',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}

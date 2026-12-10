<?php

namespace App\Models\Environment;

use App\Models\Department;
use App\Models\RegisterRecord;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $waste_code
 * @property string $waste_name
 * @property string $category
 * @property bool $hazardous
 * @property float $quantity
 * @property string $unit
 * @property Carbon $stored_at
 * @property ?Carbon $disposed_at
 */
class WasteRecord extends RegisterRecord
{
    protected $table = 'waste_records';

    protected static ?string $codePrefix = 'ATK';

    protected $casts = [
        'stored_at' => 'date',
        'disposed_at' => 'date',
        'hazardous' => 'boolean',
        'quantity' => 'float',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}

<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One control point of a maintenance plan's checklist template (sortable,
 * either a plain ok/nok point or a measurement with an expected range).
 *
 * @property int $maintenance_plan_id
 * @property int $sort_order
 * @property string $description
 * @property string $result_type
 * @property ?float $expected_min
 * @property ?float $expected_max
 * @property ?string $unit
 * @property bool $is_required
 */
class MaintenanceChecklistItem extends Model
{
    protected $fillable = [
        'maintenance_plan_id', 'sort_order', 'description', 'result_type',
        'expected_min', 'expected_max', 'unit', 'is_required',
    ];

    protected $casts = [
        'expected_min' => 'decimal:3',
        'expected_max' => 'decimal:3',
        'is_required' => 'boolean',
    ];

    /** @return BelongsTo<MaintenancePlan, $this> */
    public function maintenancePlan(): BelongsTo
    {
        return $this->belongsTo(MaintenancePlan::class);
    }
}

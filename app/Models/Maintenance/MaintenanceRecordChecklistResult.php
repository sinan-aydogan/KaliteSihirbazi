<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A checklist row copied from the plan onto a specific maintenance record
 * (snapshot of description/type/range so a later plan edit never changes a
 * past record), plus the technician's result for it.
 *
 * @property int $maintenance_record_id
 * @property ?int $maintenance_checklist_item_id
 * @property int $sort_order
 * @property string $description
 * @property string $result_type
 * @property ?float $expected_min
 * @property ?float $expected_max
 * @property ?string $unit
 * @property ?string $result
 * @property ?float $measurement_value
 * @property ?string $note
 */
class MaintenanceRecordChecklistResult extends Model
{
    protected $fillable = [
        'maintenance_record_id', 'maintenance_checklist_item_id', 'sort_order', 'description', 'result_type',
        'expected_min', 'expected_max', 'unit', 'result', 'measurement_value', 'note',
    ];

    protected $casts = [
        'expected_min' => 'decimal:3',
        'expected_max' => 'decimal:3',
        'measurement_value' => 'decimal:3',
    ];

    /** @return BelongsTo<MaintenanceRecord, $this> */
    public function maintenanceRecord(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRecord::class);
    }

    /** @return BelongsTo<MaintenanceChecklistItem, $this> */
    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(MaintenanceChecklistItem::class, 'maintenance_checklist_item_id');
    }

    /** Out of the expected range (measurement points only) */
    public function isOutOfRange(): bool
    {
        if ($this->result_type !== 'measurement' || $this->measurement_value === null) {
            return false;
        }

        return ($this->expected_min !== null && $this->measurement_value < $this->expected_min)
            || ($this->expected_max !== null && $this->measurement_value > $this->expected_max);
    }
}

<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A spare part used on a maintenance record, with the unit price at the
 * time it was used (kept even if the part's price later changes).
 *
 * @property int $maintenance_record_id
 * @property int $spare_part_id
 * @property float $quantity
 * @property ?float $unit_cost
 */
class MaintenanceRecordPart extends Model
{
    protected $fillable = ['maintenance_record_id', 'spare_part_id', 'quantity', 'unit_cost'];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
    ];

    /** @return BelongsTo<MaintenanceRecord, $this> */
    public function maintenanceRecord(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRecord::class);
    }

    /** @return BelongsTo<SparePart, $this> */
    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }

    public function totalCost(): float
    {
        return (float) $this->quantity * (float) ($this->unit_cost ?? 0);
    }
}

<?php

namespace App\Models\Maintenance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One stock change of a spare part: a purchase receipt ("in", with the
 * price paid then) or a usage on a maintenance record ("out", with the
 * part's cost at that moment).
 *
 * @property int $spare_part_id
 * @property string $type
 * @property float $quantity
 * @property ?float $unit_cost
 * @property ?float $total_cost
 * @property float $balance_after
 * @property ?int $maintenance_record_part_id
 * @property ?string $note
 * @property ?int $moved_by_id
 * @property Carbon $moved_at
 */
class SparePartStockMovement extends Model
{
    public const TYPES = [
        ['id' => 'in', 'label' => 'Giriş', 'color' => 'green'],
        ['id' => 'out', 'label' => 'Çıkış', 'color' => 'red'],
    ];

    protected $fillable = [
        'spare_part_id', 'type', 'quantity', 'unit_cost', 'total_cost',
        'balance_after', 'maintenance_record_part_id', 'note', 'moved_by_id', 'moved_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'balance_after' => 'decimal:3',
        'moved_at' => 'datetime',
    ];

    /** @return BelongsTo<SparePart, $this> */
    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }

    /** @return BelongsTo<MaintenanceRecordPart, $this> */
    public function maintenanceRecordPart(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRecordPart::class);
    }

    /** @return BelongsTo<User, $this> */
    public function movedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moved_by_id');
    }
}

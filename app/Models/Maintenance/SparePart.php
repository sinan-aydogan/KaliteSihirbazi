<?php

namespace App\Models\Maintenance;

use App\Models\RegisterRecord;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $code
 * @property string $name
 * @property string $unit
 * @property float $stock_quantity
 * @property ?float $critical_stock_level
 * @property ?float $unit_cost
 * @property bool $track_cost
 * @property ?int $supplier_id
 * @property bool $is_active
 */
class SparePart extends RegisterRecord
{
    use SoftDeletes;

    protected static ?string $codePrefix = 'YP';

    protected $casts = [
        'stock_quantity' => 'decimal:3',
        'critical_stock_level' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'track_cost' => 'boolean',
        'is_active' => 'boolean',
    ];

    /** @return BelongsTo<Supplier, $this> */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** @return HasMany<SparePartStockMovement, $this> */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(SparePartStockMovement::class)->latest('moved_at')->latest('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereNotNull('critical_stock_level')->whereColumn('stock_quantity', '<=', 'critical_stock_level');
    }
}

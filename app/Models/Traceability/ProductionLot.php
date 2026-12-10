<?php

namespace App\Models\Traceability;

use App\Models\Machine;
use App\Models\RegisterRecord;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $lot_number
 * @property string $title
 * @property string $lot_type
 * @property string $status
 * @property ?string $quantity
 * @property ?string $unit
 * @property ?Carbon $lot_date
 * @property ?Carbon $expiry_date
 * @property ?string $supplier_lot
 */
class ProductionLot extends RegisterRecord
{
    protected $table = 'production_lots';

    protected static ?string $codePrefix = 'LOT';

    protected $casts = [
        'lot_date' => 'date',
        'expiry_date' => 'date',
    ];

    /** @return BelongsTo<Supplier, $this> */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** @return BelongsTo<Machine, $this> */
    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    /** @return HasMany<ProductionLotInput, $this> lots this one was made from */
    public function inputs(): HasMany
    {
        return $this->hasMany(ProductionLotInput::class, 'production_lot_id');
    }

    /** @return HasMany<ProductionLotInput, $this> lots this one went into */
    public function usages(): HasMany
    {
        return $this->hasMany(ProductionLotInput::class, 'input_lot_id');
    }

    /** @return HasMany<ProductionLotShipment, $this> */
    public function shipments(): HasMany
    {
        return $this->hasMany(ProductionLotShipment::class, 'production_lot_id');
    }
}

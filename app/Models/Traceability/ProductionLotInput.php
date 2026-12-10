<?php

namespace App\Models\Traceability;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $production_lot_id
 * @property int $input_lot_id
 * @property ?string $quantity
 * @property-read ProductionLot $lot
 * @property-read ProductionLot $inputLot
 */
class ProductionLotInput extends Model
{
    use Auditable;

    protected $fillable = ['production_lot_id', 'input_lot_id', 'quantity'];

    /** @return BelongsTo<ProductionLot, $this> */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(ProductionLot::class, 'production_lot_id');
    }

    /** @return BelongsTo<ProductionLot, $this> */
    public function inputLot(): BelongsTo
    {
        return $this->belongsTo(ProductionLot::class, 'input_lot_id');
    }
}

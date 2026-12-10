<?php

namespace App\Models\Traceability;

use App\Models\Concerns\Auditable;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $production_lot_id
 * @property int $customer_id
 * @property ?string $quantity
 * @property Carbon $shipped_at
 * @property ?string $reference
 * @property-read ProductionLot $lot
 * @property-read Customer $customer
 */
class ProductionLotShipment extends Model
{
    use Auditable;

    protected $fillable = ['production_lot_id', 'customer_id', 'quantity', 'shipped_at', 'reference'];

    protected $casts = ['shipped_at' => 'date'];

    /** @return BelongsTo<ProductionLot, $this> */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(ProductionLot::class, 'production_lot_id');
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}

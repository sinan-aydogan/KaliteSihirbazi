<?php

namespace App\Services\Traceability;

use App\Models\Traceability\ProductionLot;
use App\Models\Traceability\ProductionLotInput;

/** Walks the lot genealogy: back to the raw materials, forward to the customers. */
class LotTraceService
{
    /**
     * Every lot behind (or ahead of) the given one, each once at its nearest
     * level, in breadth-first order.
     *
     * @return array<int, int> lot id => level, the lot itself not included
     */
    public function related(int $lotId, bool $forward): array
    {
        [$from, $to] = $forward ? ['input_lot_id', 'production_lot_id'] : ['production_lot_id', 'input_lot_id'];
        $levels = [];
        $front = [$lotId];
        for ($level = 1; $front !== []; $level++) {
            $next = [];
            foreach (ProductionLotInput::whereIn($from, $front)->pluck($to) as $id) {
                $id = (int) $id;
                if ($id !== $lotId && ! isset($levels[$id])) {
                    $levels[$id] = $level;
                    $next[] = $id;
                }
            }
            $front = $next;
        }

        return $levels;
    }

    /** Quantity of the lot not yet used or shipped; null when the lot has no quantity */
    public function remaining(ProductionLot $lot): ?float
    {
        return $lot->quantity === null ? null
            : round((float) $lot->quantity - (float) $lot->usages()->sum('quantity') - (float) $lot->shipments()->sum('quantity'), 3);
    }
}

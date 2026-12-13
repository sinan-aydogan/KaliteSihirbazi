<?php

namespace App\Services\Maintenance;

use App\Models\Maintenance\MaintenanceRecordPart;
use App\Models\Maintenance\SparePart;
use App\Models\Maintenance\SparePartStockMovement;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * Every stock change of a spare part goes through here, so it always leaves
 * a ledger row (App\Models\Maintenance\SparePartStockMovement) instead of
 * only mutating stock_quantity. A stock receipt ("in") also updates the
 * part's cost basis to a quantity-weighted average of the price paid, when
 * the part has cost tracking enabled.
 */
class SparePartStockService
{
    public function stockIn(SparePart $part, float $quantity, ?float $unitCost, ?string $note, User $user, ?Carbon $movedAt = null): SparePartStockMovement
    {
        $previousQuantity = (float) $part->stock_quantity;
        $previousCost = (float) ($part->unit_cost ?? 0);
        $newQuantity = $previousQuantity + $quantity;

        $newCost = $part->unit_cost;
        if ($part->track_cost && $unitCost !== null) {
            $newCost = $newQuantity > 0
                ? round((($previousQuantity * $previousCost) + ($quantity * $unitCost)) / $newQuantity, 2)
                : $unitCost;
        }

        $part->update(['stock_quantity' => $newQuantity, 'unit_cost' => $newCost]);

        return $part->stockMovements()->create([
            'type' => 'in',
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'total_cost' => $unitCost !== null ? round($quantity * $unitCost, 2) : null,
            'balance_after' => $newQuantity,
            'note' => $note,
            'moved_by_id' => $user->id,
            'moved_at' => $movedAt ?? now(),
        ]);
    }

    public function recordUsage(MaintenanceRecordPart $recordPart, User $user): SparePartStockMovement
    {
        $part = $recordPart->sparePart;
        $quantity = (float) $recordPart->quantity;
        $unitCost = $recordPart->unit_cost;
        $newQuantity = (float) $part->stock_quantity - $quantity;

        $part->update(['stock_quantity' => $newQuantity]);

        return $part->stockMovements()->create([
            'type' => 'out',
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'total_cost' => $unitCost !== null ? round($quantity * (float) $unitCost, 2) : null,
            'balance_after' => $newQuantity,
            'maintenance_record_part_id' => $recordPart->id,
            'moved_by_id' => $user->id,
            'moved_at' => now(),
        ]);
    }

    /** Undoes the usage movement of a record part (the part row is removed right after by the caller). */
    public function reverseUsage(MaintenanceRecordPart $recordPart): void
    {
        $movement = SparePartStockMovement::where('maintenance_record_part_id', $recordPart->id)->first();
        if (! $movement) {
            return;
        }

        $recordPart->sparePart?->increment('stock_quantity', (float) $movement->quantity);
        $movement->delete();
    }

    /**
     * Cost and consumption at a glance, meant as a purchasing aid: the stock's
     * money value today, how much has been used lately, and (from a 12-month
     * average) roughly how many months the stock on hand will last.
     *
     * @return array{average_unit_cost: ?float, total_stock_value: ?float, usage_last_30_days: float, usage_last_12_months: float, avg_monthly_usage: float, months_of_stock_left: ?float, reorder_suggested: bool}
     */
    public function usageSummary(SparePart $part): array
    {
        $usage30Days = (float) $part->stockMovements()->where('type', 'out')->where('moved_at', '>=', now()->subDays(30))->sum('quantity');
        $usage12Months = (float) $part->stockMovements()->where('type', 'out')->where('moved_at', '>=', now()->subDays(365))->sum('quantity');
        $avgMonthlyUsage = round($usage12Months / 12, 3);

        $stock = (float) $part->stock_quantity;
        $unitCost = $part->unit_cost !== null ? (float) $part->unit_cost : null;
        $monthsOfStockLeft = $avgMonthlyUsage > 0 ? round($stock / $avgMonthlyUsage, 1) : null;

        return [
            'average_unit_cost' => $unitCost,
            'total_stock_value' => $unitCost !== null ? round($stock * $unitCost, 2) : null,
            'usage_last_30_days' => $usage30Days,
            'usage_last_12_months' => $usage12Months,
            'avg_monthly_usage' => $avgMonthlyUsage,
            'months_of_stock_left' => $monthsOfStockLeft,
            'reorder_suggested' => $monthsOfStockLeft !== null && $monthsOfStockLeft <= 2,
        ];
    }
}

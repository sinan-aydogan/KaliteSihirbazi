<?php

namespace App\Services\Quality;

use App\Enums\CapaStatus;
use App\Enums\Quality\QualityIndicator;
use App\Enums\QualityForm\MeasurementStatus;
use App\Models\Capa;
use App\Models\ContinuousImprovement\KaizenSuggestion;
use App\Models\CustomerComplaint;
use App\Models\HumanResources\Education\Education;
use App\Models\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTask;
use App\Models\Problem;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\SupplierEvaluation;
use Carbon\CarbonInterface;

/**
 * Computes a quality indicator for a period from the records the system
 * already holds. A rate with nothing to divide by has no value (null),
 * rather than counting as 0 % or 100 %.
 */
class QualityIndicatorCalculator
{
    private const CLOSED_CAPA = [CapaStatus::ClosedEffective, CapaStatus::ClosedIneffective];

    public function value(QualityIndicator $indicator, CarbonInterface $from, CarbonInterface $to): ?float
    {
        $from = $from->copy()->startOfDay();
        $to = $to->copy()->endOfDay();
        $dates = [$from->toDateString(), $to->toDateString()];
        $range = [$from, $to];

        return match ($indicator) {
            QualityIndicator::Manual => null,

            QualityIndicator::ComplaintCount => (float) CustomerComplaint::whereBetween('received_date', $dates)->count(),

            QualityIndicator::ComplaintOnTimeResponseRate => $this->rate(
                CustomerComplaint::whereBetween('received_date', $dates)->whereNotNull('response_due_date')->get(['response_due_date', 'first_response_at']),
                fn ($c) => $c->first_response_at !== null && $c->first_response_at->lte($c->response_due_date->copy()->endOfDay()),
            ),

            QualityIndicator::NonconformityCount => (float) Problem::whereBetween('detected_date', $dates)->count(),

            QualityIndicator::SupplierNonconformityCount => (float) Problem::whereBetween('detected_date', $dates)->whereNotNull('supplier_id')->count(),

            QualityIndicator::AuditFindingCount => (float) Problem::whereBetween('detected_date', $dates)->whereNotNull('audit_id')->count(),

            QualityIndicator::CapaOnTimeClosureRate => $this->rate(
                Capa::whereBetween('closed_at', $range)->whereIn('status', self::CLOSED_CAPA)->get(['due_date', 'closed_at']),
                fn ($c) => $c->due_date === null || $c->closed_at->lte($c->due_date->copy()->endOfDay()),
            ),

            QualityIndicator::CapaEffectivenessRate => $this->rate(
                Capa::whereBetween('closed_at', $range)->whereIn('status', self::CLOSED_CAPA)->get(['status']),
                fn ($c) => $c->status === CapaStatus::ClosedEffective,
            ),

            // Open at the end of the period and past their due date by then
            QualityIndicator::OverdueCapaCount => (float) Capa::where('created_at', '<=', $to)
                ->whereDate('due_date', '<', $to->toDateString())
                ->where(fn ($q) => $q->whereNull('closed_at')->orWhere('closed_at', '>', $to))
                ->count(),

            QualityIndicator::ProductConformityRate => $this->rate(
                QualityMeasurement::whereBetween('measured_at', $range)->get(['status']),
                fn ($m) => $m->status === MeasurementStatus::Ok,
            ),

            QualityIndicator::CalibrationOnTimeRate => $this->rate(
                MeasurementDeviceCalibrationTask::whereBetween('planned_date', $dates)->get(['planned_date', 'accomplished_date', 'status']),
                fn ($t) => $t->status && $t->accomplished_date !== null && $t->accomplished_date->lte($t->planned_date),
            ),

            QualityIndicator::TrainingCompletionRate => $this->rate(
                Education::whereBetween('planned_date', $dates)->where('is_cancelled', false)->get(['is_completed']),
                fn ($e) => (bool) $e->is_completed,
            ),

            QualityIndicator::SupplierAverageScore => ($avg = SupplierEvaluation::whereBetween('evaluated_at', $dates)->avg('total_score')) === null
                ? null
                : round((float) $avg, 2),

            QualityIndicator::KaizenSuggestionCount => (float) KaizenSuggestion::whereBetween('created_at', $range)->count(),
        };
    }

    /**
     * @param  iterable<mixed>  $items
     * @param  callable(mixed): bool  $passes
     */
    private function rate(iterable $items, callable $passes): ?float
    {
        $items = collect($items);
        if ($items->isEmpty()) {
            return null;
        }

        return round($items->filter($passes)->count() / $items->count() * 100, 2);
    }
}

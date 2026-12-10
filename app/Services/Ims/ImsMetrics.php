<?php

namespace App\Services\Ims;

use App\Enums\Compliance\ComplianceStatus;
use App\Models\Compliance\LegalRequirement;
use App\Models\Context\ContextIssue;
use App\Models\Context\InterestedParty;
use App\Models\Customer\CustomerSurvey;
use App\Models\Environment\EnvironmentalAspect;
use App\Models\Environment\ResourceConsumption;
use App\Models\Environment\WasteRecord;
use App\Models\Ohs\EmergencyDrill;
use App\Models\Ohs\HealthExamination;
use App\Models\Ohs\OhsIncident;
use App\Models\Ohs\OhsRiskAssessment;
use App\Models\Ohs\PpeAssignment;
use App\Registers\Context\ContextIssueRegister;
use App\Registers\Customer\CustomerSurveyRegister;
use App\Registers\Environment\ResourceConsumptionRegister;
use App\Registers\Environment\WasteRecordRegister;
use App\Registers\Ohs\OhsIncidentRegister;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Figures of the OHS and environment parts of the integrated management
 * system, for objectives (indicators) and the management review.
 */
class ImsMetrics
{
    private const MASS_UNITS = ['kg' => 1, 'ton' => 1000];

    private const RECOVERY = ['recycling', 'recovery'];

    /** @return list<string> */
    private function dates(CarbonInterface $from, CarbonInterface $to): array
    {
        return [$from->toDateString(), $to->toDateString()];
    }

    public function incidentCount(string $type, CarbonInterface $from, CarbonInterface $to): int
    {
        return OhsIncident::where('type', $type)->whereBetween('occurred_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])->count();
    }

    public function lostDays(CarbonInterface $from, CarbonInterface $to): int
    {
        return (int) OhsIncident::whereBetween('occurred_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])->sum('lost_days');
    }

    /** Open risks at high or intolerable level (residual level when assessed) */
    public function highOhsRiskCount(): int
    {
        return OhsRiskAssessment::where('status', '!=', 'done')->get(['level', 'residual_level'])
            ->filter(fn (OhsRiskAssessment $r) => in_array($r->residual_level ?? $r->level, ['high', 'very_high'], true))
            ->count();
    }

    /** Waste in kg handed over or stored in the period (kg and ton entries) */
    public function wasteKg(CarbonInterface $from, CarbonInterface $to, ?bool $hazardous = null): float
    {
        return round($this->wasteIn($from, $to, $hazardous)->sum(fn (WasteRecord $w) => $w->quantity * self::MASS_UNITS[$w->unit]), 3);
    }

    /** Share of the handed-over waste mass that was recycled or recovered */
    public function recycledRate(CarbonInterface $from, CarbonInterface $to): ?float
    {
        $disposed = WasteRecord::whereBetween('disposed_at', $this->dates($from, $to))->whereIn('unit', array_keys(self::MASS_UNITS))->get();
        $total = $disposed->sum(fn (WasteRecord $w) => $w->quantity * self::MASS_UNITS[$w->unit]);
        if ($total <= 0) {
            return null;
        }
        $recovered = $disposed->filter(fn (WasteRecord $w) => in_array($w->getAttribute('disposal_method'), self::RECOVERY, true))
            ->sum(fn (WasteRecord $w) => $w->quantity * self::MASS_UNITS[$w->unit]);

        return round($recovered / $total * 100, 2);
    }

    public function consumption(string $resource, CarbonInterface $from, CarbonInterface $to): ?float
    {
        $records = ResourceConsumption::where('resource', $resource)->whereBetween('period', [$from->copy()->startOfMonth()->toDateString(), $to->toDateString()]);

        return $records->exists() ? round((float) $records->sum('quantity'), 3) : null;
    }

    /** Share of the evaluated, applicable active requirements that are compliant */
    public function legalComplianceRate(): ?float
    {
        $evaluated = LegalRequirement::where('is_active', true)
            ->whereNotIn('compliance_status', [ComplianceStatus::NotEvaluated->value, ComplianceStatus::NotApplicable->value])
            ->pluck('compliance_status');
        if ($evaluated->isEmpty()) {
            return null;
        }

        return round($evaluated->filter(fn ($s) => $s === ComplianceStatus::Compliant)->count() / $evaluated->count() * 100, 2);
    }

    /** @return array<string, mixed> */
    public function legalSummary(): array
    {
        $active = LegalRequirement::where('is_active', true)->get(['scope', 'compliance_status', 'next_evaluation_date', 'valid_until']);

        return [
            'requirements' => $active->count(),
            'compliance_rate' => $this->legalComplianceRate(),
            'non_compliant' => $active->filter(fn (LegalRequirement $r) => $r->compliance_status === ComplianceStatus::NonCompliant)->count(),
            'partial' => $active->filter(fn (LegalRequirement $r) => $r->compliance_status === ComplianceStatus::Partial)->count(),
            'not_evaluated' => $active->filter(fn (LegalRequirement $r) => $r->compliance_status === ComplianceStatus::NotEvaluated)->count(),
            'evaluations_overdue' => $active->filter(fn (LegalRequirement $r) => (bool) $r->next_evaluation_date?->lt(today()))->count(),
            'permits_expiring' => $active->filter(fn (LegalRequirement $r) => (bool) $r->valid_until?->lte(today()->addDays(90)))->count(),
            'by_scope' => $active->groupBy(fn (LegalRequirement $r) => $r->scope->label())->map->count()->all(),
        ];
    }

    /** @return array<string, mixed> */
    public function ohsSummary(CarbonInterface $from, CarbonInterface $to): array
    {
        $incidents = OhsIncident::whereBetween('occurred_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])->get();
        $types = array_column(OhsIncidentRegister::TYPES, 'label', 'id');
        $accidents = $incidents->where('type', 'accident');

        return [
            'accidents' => $accidents->count(),
            'near_misses' => $incidents->where('type', 'near_miss')->count(),
            'lost_days' => (int) $incidents->sum('lost_days'),
            'sgk_late' => $accidents->filter(function (OhsIncident $i) {
                $deadline = OhsIncidentRegister::sgkDeadline($i->occurred_at);

                return $i->sgk_notified_at ? $i->sgk_notified_at->gt($deadline) : $deadline->lt(today());
            })->count(),
            'open_investigations' => OhsIncident::where('status', '!=', 'closed')->count(),
            'high_risks' => $this->highOhsRiskCount(),
            'risk_measures_overdue' => OhsRiskAssessment::where('status', '!=', 'done')->whereDate('due_date', '<', today())->count(),
            'drills_done' => EmergencyDrill::where('status', 'done')->whereBetween('performed_at', $this->dates($from, $to))->count(),
            'drills_overdue' => EmergencyDrill::where('status', 'planned')->whereDate('planned_date', '<', today())->count(),
            'health_exams_overdue' => HealthExamination::whereDate('next_exam_date', '<', today())
                ->whereNotExists(fn ($q) => $q->from('health_examinations as later')
                    ->whereColumn('later.employee_id', 'health_examinations.employee_id')
                    ->whereColumn('later.examined_at', '>', 'health_examinations.examined_at'))
                ->count(),
            'ppe_replacements_overdue' => PpeAssignment::whereNull('returned_at')->whereDate('next_replacement_date', '<', today())->count(),
            'incidents_by_type' => $incidents->groupBy(fn (OhsIncident $i) => $types[$i->type] ?? $i->type)->map->count()->all(),
        ];
    }

    /** @return array<string, mixed> */
    public function environmentSummary(CarbonInterface $from, CarbonInterface $to): array
    {
        $resources = collect(ResourceConsumptionRegister::RESOURCES);
        $consumption = [];
        foreach ($resources as $resource) {
            $value = $this->consumption($resource['id'], $from, $to);
            if ($value !== null) {
                $consumption["{$resource['label']} ({$resource['unit']})"] = $value;
            }
        }

        return [
            'significant_aspects' => EnvironmentalAspect::where('significant', true)->count(),
            'aspects_open_controls' => EnvironmentalAspect::where('significant', true)->where('status', 'open')->count(),
            'waste_kg' => $this->wasteKg($from, $to),
            'hazardous_waste_kg' => $this->wasteKg($from, $to, true),
            'recycled_rate' => $this->recycledRate($from, $to),
            'hazardous_storage_overdue' => WasteRecord::where('hazardous', true)->whereNull('disposed_at')
                ->whereDate('stored_at', '<', today()->subMonthsNoOverflow(WasteRecordRegister::HAZARDOUS_STORAGE_MONTHS))->count(),
            'consumption' => $consumption,
        ];
    }

    /**
     * Context issues and interested parties for the review (9.3.2 b):
     * what is in force and what changed in the period.
     *
     * @return array<string, mixed>
     */
    public function contextSummary(CarbonInterface $from, CarbonInterface $to): array
    {
        $range = [$from->copy()->startOfDay(), $to->copy()->endOfDay()];
        $issues = ContextIssue::where('is_active', true)->get(['swot', 'impact']);
        $swot = array_column(ContextIssueRegister::SWOT, 'label', 'id');

        return [
            'active_issues' => $issues->count(),
            'high_impact_issues' => $issues->where('impact', 'high')->count(),
            'issues_added' => ContextIssue::whereBetween('created_at', $range)->count(),
            'issues_changed' => ContextIssue::whereBetween('updated_at', $range)->whereColumn('updated_at', '>', 'created_at')->count(),
            'interested_parties' => InterestedParty::where('is_active', true)->count(),
            'parties_added' => InterestedParty::whereBetween('created_at', $range)->count(),
            'compliance_obligations' => InterestedParty::where('is_active', true)->where('compliance_obligation', true)->count(),
            'issues_by_swot' => $issues->groupBy(fn (ContextIssue $i) => $swot[$i->swot] ?? $i->swot)->map->count()->all(),
        ];
    }

    /**
     * Customer satisfaction in the period: criterion averages, overall
     * average (mean of the answers' averages) and NPS (% promoters − % detractors).
     *
     * @return array<string, mixed>
     */
    public function surveySummary(CarbonInterface $from, CarbonInterface $to): array
    {
        $surveys = CustomerSurvey::whereDate('survey_date', '>=', $from->toDateString())->whereDate('survey_date', '<=', $to->toDateString())->get();
        $avg = fn ($values) => ($values = $values->filter(fn ($v) => $v !== null))->isEmpty() ? null : round((float) $values->avg(), 2);
        $nps = $surveys->whereNotNull('nps_group');

        return [
            'count' => $surveys->count(),
            'average' => $avg($surveys->pluck('average')),
            'nps' => $nps->isEmpty() ? null : (int) round(($nps->where('nps_group', 'promoter')->count() - $nps->where('nps_group', 'detractor')->count()) / $nps->count() * 100),
            'nps_responses' => $nps->count(),
            'criteria' => collect(CustomerSurveyRegister::CRITERIA)->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'average' => $avg($surveys->pluck('score_'.$key))])->values()->all(),
        ];
    }

    /** @return Collection<int, WasteRecord> */
    private function wasteIn(CarbonInterface $from, CarbonInterface $to, ?bool $hazardous): Collection
    {
        return WasteRecord::whereBetween('stored_at', $this->dates($from, $to))
            ->whereIn('unit', array_keys(self::MASS_UNITS))
            ->when($hazardous !== null, fn ($q) => $q->where('hazardous', $hazardous))
            ->get();
    }
}

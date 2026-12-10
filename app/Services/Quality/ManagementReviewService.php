<?php

namespace App\Services\Quality;

use App\Enums\AuditStatus;
use App\Enums\CapaStatus;
use App\Enums\CapaType;
use App\Enums\NonconformityDisposition;
use App\Enums\ProblemStatus;
use App\Enums\Quality\ManagementReviewStatus;
use App\Enums\Quality\ObjectiveStatus;
use App\Enums\Quality\QualityIndicator;
use App\Enums\Quality\ReviewDecisionStatus;
use App\Enums\RiskStatus;
use App\Enums\Supplier\SupplierApprovalStatus;
use App\Models\Audit;
use App\Models\Capa;
use App\Models\CapaSourceType;
use App\Models\ContinuousImprovement\FiveSAudit;
use App\Models\ContinuousImprovement\GembaWalk;
use App\Models\ContinuousImprovement\KaizenSuggestion;
use App\Models\CustomerComplaint;
use App\Models\HumanResources\Education\Education;
use App\Models\ManagementReview;
use App\Models\ManagementReviewDecision;
use App\Models\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTask;
use App\Models\Problem;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\QualityObjective;
use App\Models\Risk;
use App\Models\Supplier;
use App\Models\SupplierEvaluation;
use App\Models\User;
use App\Services\Capa\CapaWorkflowService;
use App\Services\Ims\ImsMetrics;
use Carbon\CarbonImmutable;
use RuntimeException;

/**
 * Management review (ISO 9001 9.3). The 9.3.2 inputs that live in the system
 * are collected for the review period and kept as a snapshot, so the minutes
 * still show what was discussed after the underlying records change.
 */
class ManagementReviewService
{
    /** Input sections in the order of ISO 9001 9.3.2; the ones not listed in collect() (resources) are written by hand. */
    public const SECTIONS = [
        'previous_actions', 'context_changes', 'customer', 'objectives', 'process_conformity',
        'nonconformity_capa', 'monitoring', 'audits', 'suppliers', 'resources', 'training', 'risks', 'improvement',
        // Integrated system: ISO 45001 / 14001 9.3 inputs
        'legal_compliance', 'ohs', 'environment',
    ];

    public function __construct(
        private readonly QualityIndicatorCalculator $calculator,
        private readonly QualityObjectiveService $objectives,
        private readonly CapaWorkflowService $capaWorkflow,
        private readonly ImsMetrics $ims,
    ) {}

    /** Collects the inputs again; only while the review is being prepared. */
    public function collect(ManagementReview $review): ManagementReview
    {
        $this->assertDraft($review);

        $from = CarbonImmutable::parse($review->period_start)->startOfDay();
        $to = CarbonImmutable::parse($review->period_end)->endOfDay();

        $review->update([
            'inputs' => [
                'previous_actions' => $this->previousActions($review),
                'context_changes' => $this->ims->contextSummary($from, $to),
                'customer' => $this->customer($from, $to),
                'objectives' => $this->objectiveResults($from, $to),
                'process_conformity' => $this->processConformity($from, $to),
                'nonconformity_capa' => $this->nonconformityCapa($from, $to),
                'monitoring' => $this->monitoring($from, $to),
                'audits' => $this->audits($from, $to),
                'suppliers' => $this->suppliers($from, $to),
                'risks' => $this->risks($from, $to),
                'improvement' => $this->improvement($from, $to),
                'training' => $this->training($from, $to),
                'legal_compliance' => $this->ims->legalSummary(),
                'ohs' => $this->ims->ohsSummary($from, $to),
                'environment' => $this->ims->environmentSummary($from, $to),
            ],
            'inputs_collected_at' => now(),
        ]);

        return $review;
    }

    /** Freezes the review: inputs, notes and conclusion can no longer change. */
    public function complete(ManagementReview $review, User $user): ManagementReview
    {
        $this->assertDraft($review);
        if (! $review->inputs) {
            throw new RuntimeException('Tamamlamadan önce girdiler toplanmalıdır.');
        }
        if (! trim((string) $review->conclusion)) {
            throw new RuntimeException('Tamamlamadan önce toplantının sonucu yazılmalıdır.');
        }

        $review->update([
            'status' => ManagementReviewStatus::Completed,
            'completed_at' => now(),
            'completed_by_id' => $user->id,
        ]);

        return $review;
    }

    /**
     * Turns a decision into a CAPA when it needs root-cause work.
     *
     * @param  array{title: string, due_date?: ?string}  $data
     */
    public function decisionToCapa(ManagementReviewDecision $decision, array $data, User $author): Capa
    {
        if ($decision->capa_id) {
            throw new RuntimeException('Bu karar için zaten bir DÖF açılmış.');
        }
        if (! $decision->responsible_id) {
            throw new RuntimeException('DÖF açmak için karara bir sorumlu atanmalıdır.');
        }

        $capa = $this->capaWorkflow->create([
            'title' => $data['title'],
            'description' => "{$decision->review->code} yönetimin gözden geçirmesi kararı: {$decision->description}",
            'type' => CapaType::Preventive,
            'capa_source_type_id' => CapaSourceType::where('key', 'internal')->value('id'),
            'responsible_id' => $decision->responsible_id,
            'due_date' => ($data['due_date'] ?? null) ?: $decision->due_date,
        ], $author);

        $decision->update(['capa_id' => $capa->id]);

        return $capa;
    }

    public function assertDraft(ManagementReview $review): void
    {
        if ($review->isCompleted()) {
            throw new RuntimeException('Tamamlanmış bir gözden geçirme değiştirilemez.');
        }
    }

    /* ---------- 9.3.2 a) status of actions from previous reviews ---------- */

    /** @return array<string, mixed> */
    private function previousActions(ManagementReview $review): array
    {
        $decisions = ManagementReviewDecision::with(['review:id,code,review_date', 'responsible:id,name'])
            ->whereHas('review', fn ($q) => $q->where('id', '!=', $review->id)->whereDate('review_date', '<', $review->review_date))
            ->where(fn ($q) => $q->where('status', ReviewDecisionStatus::Open)->orWhere('completed_at', '>=', $review->period_start))
            ->orderBy('due_date')
            ->get();

        return [
            'total' => $decisions->count(),
            'completed' => $decisions->where('status', ReviewDecisionStatus::Completed)->count(),
            'open' => $decisions->where('status', ReviewDecisionStatus::Open)->count(),
            'overdue' => $decisions->filter(fn ($d) => $d->status === ReviewDecisionStatus::Open && $d->due_date?->isPast())->count(),
            'items' => $decisions->take(50)->map(fn ($d) => [
                'review' => $d->review?->code,
                'description' => $d->description,
                'responsible' => $d->responsible?->name,
                'due_date' => $d->due_date?->toDateString(),
                'status' => $d->status->label(),
            ])->values()->all(),
        ];
    }

    /* ---------- 9.3.2 c1) customer satisfaction and feedback ---------- */

    /** @return array<string, mixed> */
    private function customer(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $complaints = CustomerComplaint::whereBetween('received_date', [$from->toDateString(), $to->toDateString()])->get(['status', 'severity']);

        return [
            'received' => $complaints->count(),
            'open' => CustomerComplaint::whereNotIn('status', ['resolved', 'closed'])->count(),
            'by_severity' => $complaints->groupBy(fn (CustomerComplaint $c) => $c->severity->label())->map->count()->all(),
            'on_time_response_rate' => $this->calculator->value(QualityIndicator::ComplaintOnTimeResponseRate, $from, $to),
            'survey_count' => ($survey = $this->ims->surveySummary($from, $to))['count'],
            'satisfaction_average' => $survey['average'],
            'nps' => $survey['nps'],
        ];
    }

    /* ---------- 9.3.2 c2) quality objectives ---------- */

    /** @return array<int, array<string, mixed>> */
    private function objectiveResults(CarbonImmutable $from, CarbonImmutable $to): array
    {
        return QualityObjective::with('measurements')
            ->where('status', '!=', ObjectiveStatus::Cancelled)
            ->whereDate('start_date', '<=', $to)
            ->whereDate('end_date', '>=', $from)
            ->orderBy('code')
            ->get()
            ->map(function (QualityObjective $o) use ($from, $to) {
                $inPeriod = $o->measurements->filter(fn ($m) => $m->period_start->lte($to) && $m->period_end->gte($from));
                $latest = $inPeriod->sortBy('period_start')->last();

                return [
                    'code' => $o->code,
                    'title' => $o->title,
                    'target' => $this->objectives->format($o, (float) $o->target),
                    'direction' => $o->direction,
                    'latest' => $latest ? $this->objectives->format($o, (float) $latest->value) : null,
                    'achieved_periods' => $inPeriod->where('achieved', true)->count(),
                    'measured_periods' => $inPeriod->count(),
                    'status' => $o->status->label(),
                ];
            })
            ->values()
            ->all();
    }

    /* ---------- 9.3.2 c3) process performance and product conformity ---------- */

    /** @return array<string, mixed> */
    private function processConformity(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $dispositions = Problem::whereBetween('detected_date', [$from->toDateString(), $to->toDateString()])
            ->whereNotNull('disposition')->get(['disposition']);

        return [
            'measurements' => QualityMeasurement::whereBetween('measured_at', [$from, $to])->count(),
            'conformity_rate' => $this->calculator->value(QualityIndicator::ProductConformityRate, $from, $to),
            'by_disposition' => $dispositions->groupBy(fn ($p) => $p->disposition instanceof NonconformityDisposition ? $p->disposition->label() : (string) $p->disposition)->map->count()->all(),
        ];
    }

    /* ---------- 9.3.2 c4) nonconformities and corrective actions ---------- */

    /** @return array<string, mixed> */
    private function nonconformityCapa(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $closedCapas = Capa::whereBetween('closed_at', [$from, $to])->get(['status']);

        return [
            'problems_opened' => Problem::whereBetween('detected_date', [$from->toDateString(), $to->toDateString()])->count(),
            'problems_open' => Problem::whereNotIn('status', [ProblemStatus::Closed, ProblemStatus::ClosedWithoutCapa])->count(),
            'capas_opened' => Capa::whereBetween('created_at', [$from, $to])->count(),
            'capas_closed' => $closedCapas->count(),
            'capas_effective' => $closedCapas->where('status', CapaStatus::ClosedEffective)->count(),
            'effectiveness_rate' => $this->calculator->value(QualityIndicator::CapaEffectivenessRate, $from, $to),
            'on_time_closure_rate' => $this->calculator->value(QualityIndicator::CapaOnTimeClosureRate, $from, $to),
            'overdue_open' => $this->calculator->value(QualityIndicator::OverdueCapaCount, $from, $to),
        ];
    }

    /* ---------- 9.3.2 c5) monitoring and measuring results (calibration) ---------- */

    /** @return array<string, mixed> */
    private function monitoring(CarbonImmutable $from, CarbonImmutable $to): array
    {
        return [
            'calibrations_planned' => MeasurementDeviceCalibrationTask::whereBetween('planned_date', [$from->toDateString(), $to->toDateString()])->count(),
            'calibration_on_time_rate' => $this->calculator->value(QualityIndicator::CalibrationOnTimeRate, $from, $to),
            'calibrations_overdue' => MeasurementDeviceCalibrationTask::where('status', false)->whereDate('planned_date', '<', today())->count(),
        ];
    }

    /* ---------- 9.3.2 c6) audit results ---------- */

    /** @return array<string, mixed> */
    private function audits(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $audits = Audit::where('status', AuditStatus::Completed)
            ->whereBetween('actual_date', [$from->toDateString(), $to->toDateString()])
            ->get(['result']);

        return [
            'completed' => $audits->count(),
            'by_result' => $audits->groupBy(fn ($a) => $a->result?->label() ?? '-')->map->count()->all(),
            'findings' => $this->calculator->value(QualityIndicator::AuditFindingCount, $from, $to),
            'planned_next' => Audit::where('status', AuditStatus::Planned)->whereDate('planned_date', '>', $to)->count(),
        ];
    }

    /* ---------- 9.3.2 c7) performance of external providers ---------- */

    /** @return array<string, mixed> */
    private function suppliers(CarbonImmutable $from, CarbonImmutable $to): array
    {
        return [
            'by_status' => collect(SupplierApprovalStatus::cases())
                ->mapWithKeys(fn ($s) => [$s->label() => Supplier::where('is_active', true)->where('approval_status', $s)->count()])
                ->all(),
            'evaluations' => SupplierEvaluation::whereBetween('evaluated_at', [$from->toDateString(), $to->toDateString()])->count(),
            'average_score' => $this->calculator->value(QualityIndicator::SupplierAverageScore, $from, $to),
            'nonconformities' => $this->calculator->value(QualityIndicator::SupplierNonconformityCount, $from, $to),
            'scars_opened' => Capa::whereNotNull('supplier_id')->whereBetween('created_at', [$from, $to])->count(),
        ];
    }

    /* ---------- 9.3.2 e) actions taken to address risks and opportunities ---------- */

    /** @return array<string, mixed> */
    private function risks(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $open = Risk::where('status', '!=', RiskStatus::Closed)->get(['initial_level', 'residual_level', 'next_review_date']);

        return [
            'open' => $open->count(),
            'by_level' => $open->groupBy(fn (Risk $r) => ($r->residual_level ?? $r->initial_level)->label())->map->count()->all(),
            'reviews_overdue' => $open->filter(fn (Risk $r): bool => (bool) $r->next_review_date?->lt(today()))->count(),
            'realized' => Problem::whereNotNull('risk_id')->whereBetween('detected_date', [$from->toDateString(), $to->toDateString()])->count(),
        ];
    }

    /* ---------- 9.3.2 f) opportunities for improvement ---------- */

    /** @return array<string, mixed> */
    private function improvement(CarbonImmutable $from, CarbonImmutable $to): array
    {
        return [
            'kaizen_submitted' => KaizenSuggestion::whereBetween('created_at', [$from, $to])->count(),
            'kaizen_implemented' => KaizenSuggestion::whereIn('status', ['implemented', 'closed'])->whereBetween('updated_at', [$from, $to])->count(),
            'five_s_audits' => FiveSAudit::whereBetween('audit_date', [$from->toDateString(), $to->toDateString()])->count(),
            'gemba_walks' => GembaWalk::whereBetween('walk_date', [$from->toDateString(), $to->toDateString()])->count(),
        ];
    }

    /* ---------- competence (7.2), supports the resources input ---------- */

    /** @return array<string, mixed> */
    private function training(CarbonImmutable $from, CarbonImmutable $to): array
    {
        return [
            'planned' => Education::whereBetween('planned_date', [$from->toDateString(), $to->toDateString()])->where('is_cancelled', false)->count(),
            'completion_rate' => $this->calculator->value(QualityIndicator::TrainingCompletionRate, $from, $to),
        ];
    }
}

<?php

namespace App\Services\Supplier;

use App\Enums\CapaStatus;
use App\Enums\CapaType;
use App\Enums\NonconformityDisposition;
use App\Enums\Supplier\SupplierApprovalStatus;
use App\Models\Capa;
use App\Models\CapaSourceType;
use App\Models\CustomerComplaint;
use App\Models\Problem;
use App\Models\Supplier;
use App\Models\SupplierEvaluation;
use App\Models\SupplierEvaluationCriterion;
use App\Models\User;
use App\Services\Capa\CapaWorkflowService;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Supplier evaluation and the approved supplier list (ISO 9001 8.4).
 *
 * Scores are 1–5 per weighted criterion; the total is scaled to 0–100.
 * Grades: A ≥ 85, B ≥ 70, C ≥ 50, D below. A and B suggest "approved",
 * C "conditional", D "rejected"; the evaluator may decide otherwise.
 */
class SupplierEvaluationService
{
    public function __construct(private readonly CapaWorkflowService $capaWorkflow) {}

    /**
     * Facts from the system for the evaluated period, shown next to the
     * scores so the evaluator does not have to look them up.
     *
     * @return array{nonconformities: int, returns: int, complaints: int, scars_total: int, scars_open: int}
     */
    public function metrics(Supplier $supplier, CarbonInterface $from, CarbonInterface $to): array
    {
        $range = [$from->copy()->startOfDay(), $to->copy()->endOfDay()];
        $problems = Problem::where('supplier_id', $supplier->id)->whereBetween('created_at', $range);
        $scars = Capa::where('supplier_id', $supplier->id)->whereBetween('created_at', $range);

        return [
            'nonconformities' => (clone $problems)->count(),
            'returns' => (clone $problems)->where('disposition', NonconformityDisposition::ReturnToSupplier->value)->count(),
            'complaints' => CustomerComplaint::where('supplier_id', $supplier->id)->whereBetween('created_at', $range)->count(),
            'scars_total' => (clone $scars)->count(),
            'scars_open' => Capa::where('supplier_id', $supplier->id)
                ->whereNotIn('status', [CapaStatus::ClosedEffective->value, CapaStatus::ClosedIneffective->value])
                ->count(),
        ];
    }

    /**
     * @param  array{period_start: string, period_end: string, evaluated_at: string, scores: list<array{criterion_id: int, score: int, note?: ?string}>, decision?: ?string, notes?: ?string}  $data
     */
    public function evaluate(Supplier $supplier, array $data, User $evaluator): SupplierEvaluation
    {
        $criteria = SupplierEvaluationCriterion::whereIn('id', array_column($data['scores'], 'criterion_id'))->get()->keyBy('id');
        $rows = collect($data['scores'])
            ->filter(fn (array $s) => $criteria->has($s['criterion_id']))
            ->map(fn (array $s) => [
                'criterion' => $criteria[$s['criterion_id']],
                'score' => max(1, min(5, (int) $s['score'])),
                'note' => $s['note'] ?? null,
            ])
            ->values();

        $weightSum = $rows->sum(fn (array $r) => $r['criterion']->weight);
        if ($rows->isEmpty() || $weightSum <= 0) {
            throw new RuntimeException('Değerlendirme için en az bir kriter puanlanmalıdır.');
        }

        $total = round($rows->sum(fn (array $r) => $r['criterion']->weight * $r['score']) / $weightSum * 20, 2);
        $grade = self::grade($total);
        $decision = isset($data['decision']) && $data['decision'] !== ''
            ? SupplierApprovalStatus::from($data['decision'])
            : self::suggestedDecision($grade);

        $from = Carbon::parse($data['period_start']);
        $to = Carbon::parse($data['period_end']);
        $evaluatedAt = Carbon::parse($data['evaluated_at']);

        return DB::transaction(function () use ($supplier, $data, $evaluator, $rows, $total, $grade, $decision, $from, $to, $evaluatedAt) {
            $evaluation = SupplierEvaluation::create([
                'supplier_id' => $supplier->id,
                'period_start' => $from,
                'period_end' => $to,
                'evaluated_at' => $evaluatedAt,
                'evaluator_id' => $evaluator->id,
                'total_score' => $total,
                'grade' => $grade,
                'decision' => $decision,
                'metrics' => $this->metrics($supplier, $from, $to),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($rows as $row) {
                $evaluation->scores()->create([
                    'supplier_evaluation_criterion_id' => $row['criterion']->id,
                    'criterion_name' => $row['criterion']->name,
                    'weight' => $row['criterion']->weight,
                    'score' => $row['score'],
                    'note' => $row['note'],
                ]);
            }

            $supplier->fill([
                'last_score' => $total,
                'last_grade' => $grade,
                'next_evaluation_date' => $evaluatedAt->copy()->addMonths(max(1, $supplier->evaluation_period_months ?: 12)),
            ]);
            $this->applyApproval($supplier, $decision, "Değerlendirme {$evaluation->code}: {$total} puan ({$grade})", $evaluator);
            $supplier->save();

            return $evaluation;
        });
    }

    public function changeApproval(Supplier $supplier, SupplierApprovalStatus $status, ?string $note, User $user): Supplier
    {
        $this->applyApproval($supplier, $status, $note, $user);
        $supplier->save();

        return $supplier;
    }

    /**
     * Requests corrective action from the supplier (SCAR): a CAPA tied to the
     * supplier and, when given, to the nonconformity that triggered it.
     *
     * @param  array{title: string, description?: ?string, responsible_id?: ?int, due_date?: ?string, problem_id?: ?int}  $data
     */
    public function requestScar(Supplier $supplier, array $data, User $author): Capa
    {
        if (! empty($data['problem_id'])) {
            $problem = Problem::findOrFail($data['problem_id']);
            if ($problem->supplier_id && $problem->supplier_id !== $supplier->id) {
                throw new RuntimeException('Seçilen uygunsuzluk başka bir tedarikçiye ait.');
            }
            if (! $problem->supplier_id) {
                $problem->update(['supplier_id' => $supplier->id]);
            }
        }

        return $this->capaWorkflow->create([
            'title' => $data['title'],
            'description' => ($data['description'] ?? null) ?: $data['title'],
            'type' => CapaType::Corrective,
            'capa_source_type_id' => CapaSourceType::where('key', 'supplier_scar')->value('id'),
            'supplier_id' => $supplier->id,
            'problem_id' => $data['problem_id'] ?? null,
            'responsible_id' => $data['responsible_id'] ?? null,
            'due_date' => $data['due_date'] ?? null,
        ], $author);
    }

    public static function grade(float $score): string
    {
        return match (true) {
            $score >= 85 => 'A',
            $score >= 70 => 'B',
            $score >= 50 => 'C',
            default => 'D',
        };
    }

    public static function suggestedDecision(string $grade): SupplierApprovalStatus
    {
        return match ($grade) {
            'A', 'B' => SupplierApprovalStatus::Approved,
            'C' => SupplierApprovalStatus::Conditional,
            default => SupplierApprovalStatus::Rejected,
        };
    }

    private function applyApproval(Supplier $supplier, SupplierApprovalStatus $status, ?string $note, User $user): void
    {
        if ($supplier->approval_status === $status && $note === null) {
            return;
        }

        $supplier->fill([
            'approval_status' => $status,
            'approval_note' => $note,
            'approval_changed_at' => now(),
            'approval_changed_by_id' => $user->id,
        ]);
    }
}

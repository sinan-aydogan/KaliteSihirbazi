<?php

namespace App\Services\Document\Ai;

/**
 * Turns the review agent's per-criterion scores into a total. This is plain arithmetic, deliberately outside the
 * model: the model only says how well each criterion is met, everything that follows is computed here.
 *
 * The total is the weighted mean of the scores (0-100). A criterion with no score counts as 0 and keeps the
 * document from passing; so does a mandatory criterion below its own minimum.
 */
class CriteriaScorer
{
    /**
     * @param  list<array{id: int, name: string, weight: int, is_mandatory: bool, min_score: int}>  $criteria  the snapshot of a criteria set
     * @param  array<int|string, int|float|string|null>  $scores  criterion id => score
     * @return array{total: float, passed: bool, items: list<array<string, mixed>>, failed_mandatory: list<int>, unscored: list<int>}
     */
    public function calculate(array $criteria, array $scores, int $passScore): array
    {
        $items = [];
        $failed = [];
        $unscored = [];
        $weighted = 0.0;
        $weights = 0;

        foreach ($criteria as $criterion) {
            $id = (int) $criterion['id'];
            $weight = max(0, (int) $criterion['weight']);
            $raw = $scores[$id] ?? $scores[(string) $id] ?? null;
            $score = is_numeric($raw) ? (int) round(min(100, max(0, (float) $raw))) : null;

            if ($score === null) {
                $unscored[] = $id;
            }

            $mandatoryFailed = ! empty($criterion['is_mandatory']) && ($score ?? 0) < (int) $criterion['min_score'];
            if ($mandatoryFailed) {
                $failed[] = $id;
            }

            $weighted += ($score ?? 0) * $weight;
            $weights += $weight;

            $items[] = [
                'criterion_id' => $id,
                'name' => $criterion['name'],
                'weight' => $weight,
                'score' => $score,
                'mandatory' => ! empty($criterion['is_mandatory']),
                'min_score' => (int) $criterion['min_score'],
                'failed' => $mandatoryFailed,
            ];
        }

        $total = $weights > 0 ? round($weighted / $weights, 2) : 0.0;

        return [
            'total' => $total,
            'passed' => $criteria !== [] && $weights > 0 && $total >= $passScore && $failed === [] && $unscored === [],
            'items' => $items,
            'failed_mandatory' => $failed,
            'unscored' => $unscored,
        ];
    }
}

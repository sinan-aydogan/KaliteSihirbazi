<?php

namespace App\Services\QualityForm;

use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityMeasurement;
use Carbon\CarbonInterface;

/**
 * Statistical process control on the numeric fields of quality form
 * measurements: individuals / moving range (I-MR) chart, control rule
 * signals and process capability (Cp, Cpk, Pp, Ppk).
 */
class SpcService
{
    /** d2 for moving ranges of two */
    private const D2 = 1.128;

    /** D4 for moving ranges of two */
    private const D4 = 3.267;

    public const RULES = [
        1 => '1 nokta 3σ kontrol sınırının dışında',
        2 => '3 noktadan 2\'si aynı tarafta 2σ\'nın dışında',
        3 => '9 nokta üst üste ortalamanın aynı tarafında',
        4 => '6 nokta üst üste sürekli artıyor veya azalıyor',
    ];

    /**
     * Numeric fields of the form (from its current version, falling back to the latest).
     *
     * @return list<array<string, mixed>>
     */
    public function numericFields(QualityForm $form): array
    {
        $version = $form->currentVersion ?? $form->versions()->latest('version')->first();

        return array_values(array_filter($version->fields ?? [], fn ($f) => ($f['type'] ?? null) === 'number'));
    }

    /** @return array<string, mixed> */
    public function analyse(QualityForm $form, string $fieldKey, ?int $pointId, CarbonInterface $from, CarbonInterface $to, int $limit = 500): array
    {
        $field = collect($this->numericFields($form))->firstWhere('key', $fieldKey);

        $rows = QualityMeasurement::where('quality_form_id', $form->id)
            ->when($pointId, fn ($q) => $q->where('quality_point_id', $pointId))
            ->whereBetween('measured_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->latest('measured_at')->limit($limit)->get(['id', 'values', 'measured_at'])
            ->reverse()->values();

        $points = [];
        foreach ($rows as $row) {
            $value = $row->values[$fieldKey] ?? null;
            if (is_numeric($value)) {
                $points[] = ['id' => $row->id, 'at' => $row->measured_at->toIso8601String(), 'value' => (float) $value];
            }
        }

        $stats = $this->statistics(array_column($points, 'value'), $field['spec_min'] ?? null, $field['spec_max'] ?? null);
        $stats['target'] = $field['target'] ?? null;
        $stats['unit'] = $field['unit'] ?? null;

        return [
            'field' => $field,
            'points' => $points,
            'stats' => $stats,
            'signals' => $stats['n'] >= 2 ? $this->signals(array_column($points, 'value'), $stats['mean'], $stats['sigma_within']) : [],
            'truncated' => $rows->count() >= $limit,
        ];
    }

    /**
     * @param  list<float>  $values
     * @return array<string, mixed>
     */
    public function statistics(array $values, ?float $lsl, ?float $usl): array
    {
        $n = count($values);
        $stats = ['n' => $n, 'mean' => null, 'sd_overall' => null, 'mr_bar' => null, 'sigma_within' => null, 'ucl' => null, 'lcl' => null,
            'mr_ucl' => null, 'lsl' => $lsl, 'usl' => $usl, 'cp' => null, 'cpk' => null, 'pp' => null, 'ppk' => null, 'out_of_spec' => 0];
        if ($n < 2) {
            $stats['mean'] = $n ? $values[0] : null;

            return $stats;
        }

        $mean = array_sum($values) / $n;
        $sdOverall = sqrt(array_sum(array_map(fn ($v) => ($v - $mean) ** 2, $values)) / ($n - 1));
        $ranges = [];
        for ($i = 1; $i < $n; $i++) {
            $ranges[] = abs($values[$i] - $values[$i - 1]);
        }
        $mrBar = array_sum($ranges) / count($ranges);
        $sigma = $mrBar / self::D2;

        $stats = [...$stats,
            'mean' => $mean, 'sd_overall' => $sdOverall, 'mr_bar' => $mrBar, 'sigma_within' => $sigma,
            'ucl' => $mean + 3 * $sigma, 'lcl' => $mean - 3 * $sigma, 'mr_ucl' => self::D4 * $mrBar,
            'out_of_spec' => count(array_filter($values, fn ($v) => ($lsl !== null && $v < $lsl) || ($usl !== null && $v > $usl))),
        ];
        [$stats['cp'], $stats['cpk']] = $this->capability($mean, $sigma, $lsl, $usl);
        [$stats['pp'], $stats['ppk']] = $this->capability($mean, $sdOverall, $lsl, $usl);

        return $stats;
    }

    /** @return array{0: ?float, 1: ?float} [potential, actual] index; one-sided limits give only the actual index */
    private function capability(float $mean, float $sigma, ?float $lsl, ?float $usl): array
    {
        if ($sigma <= 0 || ($lsl === null && $usl === null)) {
            return [null, null];
        }
        $upper = $usl !== null ? ($usl - $mean) / (3 * $sigma) : null;
        $lower = $lsl !== null ? ($mean - $lsl) / (3 * $sigma) : null;
        $potential = $usl !== null && $lsl !== null ? ($usl - $lsl) / (6 * $sigma) : null;

        $actual = min($upper ?? INF, $lower ?? INF);

        return [$potential !== null ? round($potential, 3) : null, round($actual, 3)];
    }

    /**
     * Western Electric style rules on the individuals chart.
     *
     * @param  list<float>  $values
     * @return list<array{index: int, rule: int, label: string}>
     */
    public function signals(array $values, float $mean, float $sigma): array
    {
        $signals = [];
        $add = function (int $i, int $rule) use (&$signals) {
            $signals[$i.'-'.$rule] = ['index' => $i, 'rule' => $rule, 'label' => self::RULES[$rule]];
        };
        $n = count($values);
        $side = fn (float $v) => $v > $mean ? 1 : ($v < $mean ? -1 : 0);

        for ($i = 0; $i < $n; $i++) {
            $v = $values[$i];
            if ($sigma > 0 && abs($v - $mean) > 3 * $sigma) {
                $add($i, 1);
            }
            if ($sigma > 0 && $i >= 2) {
                foreach ([1, -1] as $s) {
                    $beyond = count(array_filter(array_slice($values, $i - 2, 3), fn ($x) => ($x - $mean) * $s > 2 * $sigma));
                    if ($beyond >= 2 && ($v - $mean) * $s > 2 * $sigma) {
                        $add($i, 2);
                    }
                }
            }
            if ($i >= 8) {
                $sides = array_map($side, array_slice($values, $i - 8, 9));
                if (abs(array_sum($sides)) === 9) {
                    $add($i, 3);
                }
            }
            if ($i >= 5) {
                $run = array_slice($values, $i - 5, 6);
                $up = $down = true;
                for ($k = 1; $k < 6; $k++) {
                    $up = $up && $run[$k] > $run[$k - 1];
                    $down = $down && $run[$k] < $run[$k - 1];
                }
                if ($up || $down) {
                    $add($i, 4);
                }
            }
        }

        return array_values($signals);
    }
}

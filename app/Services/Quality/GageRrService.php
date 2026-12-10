<?php

namespace App\Services\Quality;

/**
 * Gauge repeatability and reproducibility by the average and range method
 * (AIAG MSA). Input: measurements[operator][part][trial].
 */
class GageRrService
{
    /** K1 by number of trials */
    private const K1 = [2 => 0.8862, 3 => 0.5908];

    /** K2 by number of operators */
    private const K2 = [2 => 0.7071, 3 => 0.5231];

    /** K3 by number of parts */
    private const K3 = [2 => 0.7071, 3 => 0.5231, 4 => 0.4467, 5 => 0.4030, 6 => 0.3742, 7 => 0.3534, 8 => 0.3375, 9 => 0.3249, 10 => 0.3146];

    /** D4 for ranges of the trial count (out-of-control ranges) */
    private const D4 = [2 => 3.267, 3 => 2.574];

    public const LIMITS = ['acceptable' => 10, 'conditional' => 30];

    /** @return array{trials: list<int>, operators: list<int>, parts: list<int>} supported sizes */
    public static function sizes(): array
    {
        return ['trials' => array_keys(self::K1), 'operators' => array_keys(self::K2), 'parts' => array_keys(self::K3)];
    }

    /**
     * @param  array<int, array<int, array<int, float|int|string|null>>>  $data
     * @return array<string, mixed>|null null while the table is incomplete
     */
    public function analyse(array $data, int $operators, int $parts, int $trials, ?float $tolerance): ?array
    {
        if (! isset(self::K1[$trials], self::K2[$operators], self::K3[$parts])) {
            return null;
        }

        $operatorMeans = [];
        $operatorRanges = [];
        $partSums = array_fill(0, $parts, 0.0);
        $allRanges = [];
        for ($o = 0; $o < $operators; $o++) {
            $sum = 0.0;
            $ranges = [];
            for ($p = 0; $p < $parts; $p++) {
                $values = [];
                for ($t = 0; $t < $trials; $t++) {
                    $v = $data[$o][$p][$t] ?? null;
                    if (! is_numeric($v)) {
                        return null;
                    }
                    $values[] = (float) $v;
                }
                $sum += array_sum($values);
                $partSums[$p] += array_sum($values);
                $ranges[] = max($values) - min($values);
                $allRanges[] = ['operator' => $o, 'part' => $p, 'range' => max($values) - min($values)];
            }
            $operatorMeans[] = $sum / ($parts * $trials);
            $operatorRanges[] = array_sum($ranges) / $parts;
        }

        $rBar = array_sum($operatorRanges) / $operators;
        $xDiff = max($operatorMeans) - min($operatorMeans);
        $partMeans = array_map(fn ($s) => $s / ($operators * $trials), $partSums);
        $rp = max($partMeans) - min($partMeans);

        $ev = $rBar * self::K1[$trials];
        $avSquared = ($xDiff * self::K2[$operators]) ** 2 - ($ev ** 2) / ($parts * $trials);
        $av = $avSquared > 0 ? sqrt($avSquared) : 0.0;
        $grr = sqrt($ev ** 2 + $av ** 2);
        $pv = $rp * self::K3[$parts];
        $tv = sqrt($grr ** 2 + $pv ** 2);

        $pct = fn (float $x) => $tv > 0 ? round(100 * $x / $tv, 2) : null;
        $pctTol = fn (float $x) => $tolerance ? round(100 * 6 * $x / $tolerance, 2) : null;
        $grrPercent = $pct($grr);
        // Judged against tolerance when it is known, otherwise against total variation
        $judged = $pctTol($grr) ?? $grrPercent;

        $uclR = $rBar * self::D4[$trials];

        return [
            'operator_means' => array_map(fn ($v) => round($v, 6), $operatorMeans),
            'operator_ranges' => array_map(fn ($v) => round($v, 6), $operatorRanges),
            'part_means' => array_map(fn ($v) => round($v, 6), $partMeans),
            'r_bar' => round($rBar, 6), 'x_diff' => round($xDiff, 6), 'rp' => round($rp, 6), 'ucl_r' => round($uclR, 6),
            'ev' => round($ev, 6), 'av' => round($av, 6), 'grr' => round($grr, 6), 'pv' => round($pv, 6), 'tv' => round($tv, 6),
            'ev_pct' => $pct($ev), 'av_pct' => $pct($av), 'grr_pct' => $grrPercent, 'pv_pct' => $pct($pv),
            'ev_tol_pct' => $pctTol($ev), 'av_tol_pct' => $pctTol($av), 'grr_tol_pct' => $pctTol($grr),
            'ndc' => $grr > 0 ? (int) floor(1.41 * $pv / $grr) : null,
            'judged_pct' => $judged,
            'judged_on' => $pctTol($grr) !== null ? 'tolerance' : 'total_variation',
            'decision' => $judged === null ? null : ($judged <= self::LIMITS['acceptable'] ? 'acceptable' : ($judged <= self::LIMITS['conditional'] ? 'conditional' : 'unacceptable')),
            'out_of_control' => array_values(array_filter($allRanges, fn ($r) => $r['range'] > $uclR + 1e-12)),
        ];
    }
}

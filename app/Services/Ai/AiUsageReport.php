<?php

namespace App\Services\Ai;

use App\Models\AiUsageEvent;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Totals of the AI usage records over a date range, for the usage dashboard: overall, per period
 * (day or month), per agent, per service/model and per user. Grouping is done here rather than in SQL so
 * it behaves the same on every database; the records are read in chunks.
 */
class AiUsageReport
{
    /**
     * @param  'day'|'month'  $group
     * @return array<string, mixed>
     */
    public function build(CarbonInterface $from, CarbonInterface $to, string $group = 'day'): array
    {
        $format = $group === 'month' ? 'Y-m' : 'Y-m-d';
        $totals = $this->blank();
        $series = [];
        $agents = [];
        $models = [];
        $users = [];

        AiUsageEvent::whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->orderBy('id')
            ->chunkById(2000, function ($events) use (&$totals, &$series, &$agents, &$models, &$users, $format) {
                foreach ($events as $event) {
                    $this->add($totals, $event);
                    $this->add($series[$event->created_at->format($format)], $event);
                    $this->add($agents[$event->agent_name ?? '—'], $event);
                    $this->add($models[trim(($event->provider_name ?? '—').' · '.($event->model ?? '—'))], $event);
                    $this->add($users[$event->user_id ?? 0], $event);
                }
            });

        ksort($series);
        $names = User::whereIn('id', array_filter(array_keys($users)))->pluck('name', 'id');

        return [
            'totals' => $this->finish($totals),
            'series' => collect($series)->map(fn ($row, $period) => ['period' => $period] + $this->finish($row))->values()->all(),
            'by_agent' => $this->rows($agents),
            'by_model' => $this->rows($models),
            'by_user' => $this->rows($users, fn ($id) => $id === 0 ? '—' : ($names[$id] ?? "#{$id}")),
            'currency' => AiPricing::currency(),
        ];
    }

    /** @return array<string, float|int> */
    private function blank(): array
    {
        return ['requests' => 0, 'success' => 0, 'errors' => 0, 'prompt_tokens' => 0, 'completion_tokens' => 0, 'cost' => 0.0, 'unpriced' => 0, 'duration_sum' => 0, 'duration_count' => 0];
    }

    private function add(?array &$bucket, AiUsageEvent $event): void
    {
        $bucket ??= $this->blank();
        $bucket['requests']++;
        $bucket[$event->status === 'success' ? 'success' : 'errors']++;
        $bucket['prompt_tokens'] += (int) $event->prompt_tokens;
        $bucket['completion_tokens'] += (int) $event->completion_tokens;

        if ($event->status === 'success') {
            if ($event->estimated_cost === null) {
                $bucket['unpriced']++;
            } else {
                $bucket['cost'] += $event->estimated_cost;
            }

            if ($event->duration_ms !== null) {
                $bucket['duration_sum'] += $event->duration_ms;
                $bucket['duration_count']++;
            }
        }
    }

    /**
     * @param  array<string, float|int>  $bucket
     * @return array<string, float|int|null>
     */
    private function finish(array $bucket): array
    {
        return [
            'requests' => $bucket['requests'],
            'success' => $bucket['success'],
            'errors' => $bucket['errors'],
            'success_rate' => $bucket['requests'] > 0 ? round($bucket['success'] / $bucket['requests'] * 100, 1) : null,
            'prompt_tokens' => $bucket['prompt_tokens'],
            'completion_tokens' => $bucket['completion_tokens'],
            'cost' => round($bucket['cost'], 4),
            'unpriced' => $bucket['unpriced'],
            'avg_duration_ms' => $bucket['duration_count'] > 0 ? (int) round($bucket['duration_sum'] / $bucket['duration_count']) : null,
        ];
    }

    /**
     * @param  array<int|string, array<string, float|int>>  $groups
     * @return list<array<string, mixed>>
     */
    private function rows(array $groups, ?callable $label = null): array
    {
        return collect($groups)
            ->map(fn ($bucket, $key) => ['label' => $label ? $label($key) : (string) $key] + $this->finish($bucket))
            ->sortByDesc(fn ($row) => [$row['cost'], $row['prompt_tokens'] + $row['completion_tokens'], $row['requests']])
            ->values()
            ->all();
    }
}

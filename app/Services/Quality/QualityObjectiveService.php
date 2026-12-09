<?php

namespace App\Services\Quality;

use App\Enums\CapaType;
use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationPriority;
use App\Enums\Quality\ObjectiveStatus;
use App\Models\Capa;
use App\Models\CapaSourceType;
use App\Models\QualityObjective;
use App\Models\QualityObjectiveMeasurement;
use App\Models\User;
use App\Services\Capa\CapaWorkflowService;
use App\Services\Notification\NotificationService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use RuntimeException;

/** Measuring quality objectives (ISO 9001 6.2, 9.1.3) and acting on misses. */
class QualityObjectiveService
{
    public function __construct(
        private readonly QualityIndicatorCalculator $calculator,
        private readonly CapaWorkflowService $capaWorkflow,
        private readonly NotificationService $notifications,
    ) {}

    /**
     * The measurement periods of an objective, from its start to its end date.
     *
     * @return list<array{start: CarbonImmutable, end: CarbonImmutable}>
     */
    public function periods(QualityObjective $objective): array
    {
        $months = $objective->frequency->months();
        $start = CarbonImmutable::parse($objective->start_date)->startOfDay();
        $last = CarbonImmutable::parse($objective->end_date)->startOfDay();
        $periods = [];

        while ($start->lte($last) && count($periods) < 120) {
            $end = $start->addMonthsNoOverflow($months)->subDay();
            $periods[] = ['start' => $start, 'end' => $end->gt($last) ? $last : $end];
            $start = $end->addDay();
        }

        return $periods;
    }

    /** The system-computed value for an automatic objective; null for manual ones or with no data. */
    public function computedValue(QualityObjective $objective, CarbonImmutable $from, CarbonImmutable $to): ?float
    {
        return $objective->indicator->isAutomatic() ? $this->calculator->value($objective->indicator, $from, $to) : null;
    }

    /**
     * Records (or corrects) the value of one period. A manual entry on an
     * automatic objective overrides the computed value.
     *
     * @param  array{period_start: string, value: float|int|string, note?: ?string}  $data
     */
    public function record(QualityObjective $objective, array $data, ?User $user, string $source = 'manual'): QualityObjectiveMeasurement
    {
        $period = collect($this->periods($objective))->first(fn ($p) => $p['start']->toDateString() === Carbon::parse($data['period_start'])->toDateString());
        if (! $period) {
            throw new RuntimeException('Seçilen dönem bu hedefin ölçüm dönemlerinden biri değil.');
        }

        $value = (float) $data['value'];
        $measurement = QualityObjectiveMeasurement::updateOrCreate(
            ['quality_objective_id' => $objective->id, 'period_start' => $period['start']->toDateString()],
            [
                'period_end' => $period['end']->toDateString(),
                'value' => $value,
                'achieved' => $objective->meets($value),
                'source' => $source,
                'note' => $data['note'] ?? null,
                'recorded_by_id' => $user?->id,
            ],
        );

        if (! $measurement->achieved && $measurement->wasRecentlyCreated) {
            $this->notifyMiss($objective, $measurement);
        }

        return $measurement;
    }

    /**
     * Stores the computed value of every finished period that has no value yet.
     *
     * @return int number of measurements stored
     */
    public function measureFinishedPeriods(QualityObjective $objective): int
    {
        if (! $objective->indicator->isAutomatic() || $objective->status !== ObjectiveStatus::Active) {
            return 0;
        }

        $taken = $objective->measurements()->pluck('period_start')->map(fn ($d) => Carbon::parse($d)->toDateString())->all();
        $stored = 0;

        foreach ($this->periods($objective) as $period) {
            if ($period['end']->gte(today()) || in_array($period['start']->toDateString(), $taken, true)) {
                continue;
            }
            $value = $this->computedValue($objective, $period['start'], $period['end']);
            if ($value === null) {
                continue;
            }
            $this->record($objective, ['period_start' => $period['start']->toDateString(), 'value' => $value], null, 'auto');
            $stored++;
        }

        return $stored;
    }

    /**
     * Opens a CAPA for a missed target and links it to the measurement.
     *
     * @param  array{title: string, description?: ?string, responsible_id: int, due_date: string}  $data
     */
    public function raiseCapa(QualityObjectiveMeasurement $measurement, array $data, User $author): Capa
    {
        if ($measurement->capa_id) {
            throw new RuntimeException('Bu ölçüm için zaten bir DÖF açılmış.');
        }

        $objective = $measurement->objective;
        $capa = $this->capaWorkflow->create([
            'title' => $data['title'],
            'description' => ($data['description'] ?? null) ?: "{$objective->code} — {$objective->title}: {$measurement->period_start->format('d.m.Y')} - {$measurement->period_end->format('d.m.Y')} döneminde hedef {$this->format($objective, (float) $objective->target)}, gerçekleşen {$this->format($objective, (float) $measurement->value)}.",
            'type' => CapaType::Corrective,
            'capa_source_type_id' => CapaSourceType::where('key', 'internal')->value('id'),
            'responsible_id' => $data['responsible_id'],
            'due_date' => $data['due_date'],
        ], $author);

        $measurement->update(['capa_id' => $capa->id]);

        return $capa;
    }

    public function format(QualityObjective $objective, float $value): string
    {
        $number = rtrim(rtrim(number_format($value, 3, ',', '.'), '0'), ',');

        return trim($number.' '.($objective->unit ?? ''));
    }

    private function notifyMiss(QualityObjective $objective, QualityObjectiveMeasurement $measurement): void
    {
        if (! $objective->owner_id) {
            return;
        }

        $this->notifications->send([
            'title' => "Kalite hedefi tutturulamadı: {$objective->code}",
            'body' => "{$objective->title} — {$measurement->period_start->format('d.m.Y')} - {$measurement->period_end->format('d.m.Y')} dönemi: hedef {$this->format($objective, (float) $objective->target)}, gerçekleşen {$this->format($objective, (float) $measurement->value)}.",
            'action_url' => route('quality-objective.show', $objective->id, false),
            'category' => NotificationCategory::Rule,
            'priority' => NotificationPriority::High,
            'subject' => $measurement,
            'dedupe_key' => "objective-miss:{$measurement->id}",
            'channels' => [NotificationChannel::Database, NotificationChannel::Mail],
        ], [$objective->owner_id]);
    }
}

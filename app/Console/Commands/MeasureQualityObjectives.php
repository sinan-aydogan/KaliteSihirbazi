<?php

namespace App\Console\Commands;

use App\Enums\Quality\ObjectiveStatus;
use App\Models\QualityObjective;
use App\Services\Quality\QualityObjectiveService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('qms:measure-objectives')]
#[Description('Otomatik göstergeli kalite hedeflerinin biten dönem değerlerini hesaplar; tutmayanlar için hedef sahibine bildirim gönderir.')]
class MeasureQualityObjectives extends Command
{
    public function handle(QualityObjectiveService $service): int
    {
        $stored = 0;
        QualityObjective::where('status', ObjectiveStatus::Active)
            ->where('indicator', '!=', 'manual')
            ->each(function (QualityObjective $objective) use ($service, &$stored) {
                $stored += $service->measureFinishedPeriods($objective);
            });

        $this->line("measurements: {$stored}");

        return self::SUCCESS;
    }
}

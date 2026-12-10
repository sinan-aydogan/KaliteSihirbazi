<?php

namespace App\Services\QualityForm;

use App\Enums\ProblemSeverity;
use App\Enums\QualityForm\MeasurementStatus;
use App\Models\Problem;
use App\Models\ProblemSourceType;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\User;
use App\Services\Problem\ProblemWorkflowService;

/**
 * Opens a product nonconformity record (problem) from an out-of-spec
 * measurement, with the readings that caused it. One record per
 * measurement: calling it again returns the existing record.
 */
class QualityNonconformityService
{
    public function __construct(private ProblemWorkflowService $problems) {}

    public function open(QualityMeasurement $measurement, User $user): Problem
    {
        $existing = $measurement->problems()->oldest('id')->first();
        if ($existing) {
            return $existing;
        }

        $measurement->loadMissing('form', 'version', 'qualityPoint', 'user');

        $failedFields = collect($measurement->version->fields)
            ->filter(fn (array $field) => ($measurement->evaluations[$field['key']]['result'] ?? 'ok') !== 'ok');
        $failed = $failedFields->map(fn (array $field) => $this->describe($field, $measurement));

        $rules = collect($measurement->triggered_rules ?? [])
            ->map(fn (array $rule) => trim(($rule['name'] ?? '').' '.($rule['message'] ?? '')))
            ->filter();

        $title = $measurement->form->name.': '.($failed->isNotEmpty()
            ? $failedFields->pluck('label')->implode(', ').' uygun değil'
            : 'kural tetiklendi');

        $description = collect([
            "Kalite noktası: {$measurement->qualityPoint->code} {$measurement->qualityPoint->name}",
            "Form: {$measurement->form->code} {$measurement->form->name} (sürüm {$measurement->version->version})",
            'Ölçüm: #'.$measurement->id.' · '.$measurement->measured_at->format('d.m.Y H:i').' · '.($measurement->user->name ?? '-'),
            $failed->isNotEmpty() ? "Uygun olmayan değerler:\n".$failed->map(fn ($line) => '- '.$line)->implode("\n") : null,
            $rules->isNotEmpty() ? "Tetiklenen kurallar:\n".$rules->map(fn ($line) => '- '.$line)->implode("\n") : null,
            $measurement->note ? "Operatör notu: {$measurement->note}" : null,
        ])->filter()->implode("\n\n");

        return $this->problems->create([
            'title' => mb_substr($title, 0, 255),
            'description' => $description,
            'quality_measurement_id' => $measurement->id,
            'lot_number' => $measurement->lot_number,
            'problem_source_type_id' => ProblemSourceType::where('key', 'production_control')->value('id'),
            'severity' => $measurement->status === MeasurementStatus::Nonconforming ? ProblemSeverity::High : ProblemSeverity::Medium,
            'department_id' => $measurement->qualityPoint->department_id,
            'detected_date' => $measurement->measured_at->toDateString(),
        ], $user);
    }

    /** @param array<string, mixed> $field */
    private function describe(array $field, QualityMeasurement $measurement): string
    {
        $value = $measurement->values[$field['key']] ?? null;
        $evaluation = $measurement->evaluations[$field['key']] ?? [];
        $unit = $field['unit'] ?? null;

        $shown = is_bool($value) ? ($value ? 'Uygun' : 'Uygun değil') : trim($value.' '.$unit);
        $limit = match ($evaluation['result'] ?? null) {
            'low' => ' (alt tolerans '.trim($evaluation['limit'].' '.$unit).')',
            'high' => ' (üst tolerans '.trim($evaluation['limit'].' '.$unit).')',
            default => '',
        };

        return "{$field['label']}: {$shown}{$limit}";
    }
}

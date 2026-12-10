<?php

namespace App\Models\Msa;

use App\Models\MeasurementDevice\MeasurementDevice;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $title
 * @property ?int $measurement_device_id
 * @property ?string $tolerance
 * @property int $operator_count
 * @property int $part_count
 * @property int $trial_count
 * @property ?string $operator_names
 * @property ?array<int, array<int, array<int, float|null>>> $measurements
 * @property ?array<string, mixed> $results
 * @property ?string $grr_percent
 * @property ?string $decision
 * @property ?int $owner_id
 * @property ?Carbon $study_date
 * @property ?Carbon $next_study_date
 */
class MsaStudy extends RegisterRecord
{
    protected $table = 'msa_studies';

    protected static ?string $codePrefix = 'MSA';

    protected $casts = [
        'measurements' => 'array',
        'results' => 'array',
        'study_date' => 'date',
        'next_study_date' => 'date',
    ];

    /** @return BelongsTo<MeasurementDevice, $this> */
    public function measurementDevice(): BelongsTo
    {
        return $this->belongsTo(MeasurementDevice::class, 'measurement_device_id');
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** @return list<string> operator labels, padded to the operator count */
    public function operatorLabels(): array
    {
        $names = array_values(array_filter(array_map('trim', explode(',', (string) $this->operator_names))));
        $labels = [];
        for ($i = 0; $i < $this->operator_count; $i++) {
            $labels[] = $names[$i] ?? ['A', 'B', 'C'][$i] ?? (string) ($i + 1);
        }

        return $labels;
    }
}

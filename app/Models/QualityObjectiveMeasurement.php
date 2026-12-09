<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * The value of a quality objective for one period, entered by hand or computed by the system.
 *
 * @property Carbon $period_start
 * @property Carbon $period_end
 * @property string $value
 * @property bool $achieved
 */
class QualityObjectiveMeasurement extends Model
{
    use Auditable;

    protected $fillable = [
        'quality_objective_id', 'period_start', 'period_end', 'value', 'achieved', 'source', 'note', 'recorded_by_id', 'capa_id',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'value' => 'decimal:3',
            'achieved' => 'boolean',
        ];
    }

    /** @return BelongsTo<QualityObjective, $this> */
    public function objective(): BelongsTo
    {
        return $this->belongsTo(QualityObjective::class, 'quality_objective_id');
    }

    /** @return BelongsTo<User, $this> */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_id');
    }

    /** @return BelongsTo<Capa, $this> */
    public function capa(): BelongsTo
    {
        return $this->belongsTo(Capa::class);
    }
}

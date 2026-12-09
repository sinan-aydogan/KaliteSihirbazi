<?php

namespace App\Models;

use App\Enums\Supplier\SupplierApprovalStatus;
use App\Models\Concerns\Auditable;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One periodic evaluation of a supplier: weighted score, grade and the resulting decision. */
class SupplierEvaluation extends Model
{
    use Auditable, HasSequentialCode;

    protected $fillable = [
        'code', 'supplier_id', 'period_start', 'period_end', 'evaluated_at', 'evaluator_id',
        'total_score', 'grade', 'decision', 'metrics', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'evaluated_at' => 'date',
            'total_score' => 'decimal:2',
            'decision' => SupplierApprovalStatus::class,
            'metrics' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SupplierEvaluation $evaluation) {
            $evaluation->code ??= static::nextSequentialCode('TDG');
        });
    }

    /** @return BelongsTo<Supplier, $this> */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** @return BelongsTo<User, $this> */
    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    /** @return HasMany<SupplierEvaluationScore, $this> */
    public function scores(): HasMany
    {
        return $this->hasMany(SupplierEvaluationScore::class);
    }
}

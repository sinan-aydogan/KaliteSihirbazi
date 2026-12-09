<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierEvaluationScore extends Model
{
    protected $fillable = ['supplier_evaluation_id', 'supplier_evaluation_criterion_id', 'criterion_name', 'weight', 'score', 'note'];

    protected function casts(): array
    {
        return ['weight' => 'integer', 'score' => 'integer'];
    }

    /** @return BelongsTo<SupplierEvaluation, $this> */
    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(SupplierEvaluation::class, 'supplier_evaluation_id');
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

/** A weighted criterion suppliers are scored on (1–5). */
class SupplierEvaluationCriterion extends Model
{
    use Auditable;

    protected $table = 'supplier_evaluation_criteria';

    protected $fillable = ['name', 'description', 'weight', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['weight' => 'integer', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }
}

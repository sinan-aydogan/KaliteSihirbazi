<?php

namespace App\Models\Document;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentCriterion extends Model
{
    protected $table = 'document_criteria';

    protected $fillable = ['document_criteria_set_id', 'name', 'description', 'weight', 'is_mandatory', 'min_score', 'sort_order'];

    protected $casts = ['weight' => 'integer', 'is_mandatory' => 'boolean', 'min_score' => 'integer', 'sort_order' => 'integer'];

    public function criteriaSet(): BelongsTo
    {
        return $this->belongsTo(DocumentCriteriaSet::class, 'document_criteria_set_id');
    }
}

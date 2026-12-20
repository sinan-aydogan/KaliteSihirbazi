<?php

namespace App\Http\Requests\Document;

use App\Models\Document\DocumentCriteriaSet;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentCriteriaSetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:2000',
            'document_type_id' => 'nullable|integer|exists:document_types,id',
            'pass_score' => 'required|integer|min:1|max:100',
            'is_active' => 'boolean',
            'criteria' => 'required|array|min:1|max:'.DocumentCriteriaSet::MAX_CRITERIA,
            'criteria.*.id' => 'nullable|integer',
            'criteria.*.name' => 'required|string|max:150',
            'criteria.*.description' => 'nullable|string|max:1000',
            'criteria.*.weight' => 'required|integer|min:1|max:10',
            'criteria.*.is_mandatory' => 'boolean',
            'criteria.*.min_score' => 'required|integer|min:0|max:100',
        ];
    }
}

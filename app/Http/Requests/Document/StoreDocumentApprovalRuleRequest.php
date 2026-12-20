<?php

namespace App\Http\Requests\Document;

use App\Models\Document\DocumentApprovalRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentApprovalRuleRequest extends FormRequest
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
            'document_criteria_set_id' => 'required|integer|exists:document_criteria_sets,id',
            'mode' => ['required', Rule::in(DocumentApprovalRule::MODES)],
            'min_score' => 'required|integer|min:1|max:100',
            'return_below' => 'nullable|integer|min:1|max:99|lt:min_score',
            'max_critical_findings' => 'required|integer|min:0|max:20',
            'require_mandatory' => 'boolean',
            'only_revisions' => 'boolean',
            'max_change_percent' => 'nullable|integer|min:1|max:100',
            'min_human_approvals' => 'required|integer|min:0|max:100',
            'priority' => 'required|integer|min:0|max:1000',
            'is_active' => 'boolean',
        ];
    }
}

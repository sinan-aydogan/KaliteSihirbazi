<?php

namespace App\Http\Requests;

use App\Enums\ProblemSeverity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProblemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'problem_source_type_id' => 'required|exists:problem_source_types,id',
            'severity' => ['required', Rule::enum(ProblemSeverity::class)],
            'department_id' => 'nullable|exists:departments,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'product_name' => 'nullable|string|max:255',
            'lot_number' => 'nullable|string|max:100',
            'quantity' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'detected_date' => 'required|date|before_or_equal:today',
        ];
    }
}

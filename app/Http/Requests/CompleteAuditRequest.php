<?php

namespace App\Http\Requests;

use App\Enums\AuditResult;
use App\Enums\ChecklistAnswerResult;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompleteAuditRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'result' => ['required', Rule::enum(AuditResult::class)],
            'report_notes' => 'nullable|string',
            'answers' => 'nullable|array',
            'answers.*.id' => 'required|integer',
            'answers.*.answer' => ['nullable', Rule::enum(ChecklistAnswerResult::class)],
            'answers.*.value' => 'nullable|string|max:5000',
            'answers.*.notes' => 'nullable|string|max:5000',
        ];
    }
}

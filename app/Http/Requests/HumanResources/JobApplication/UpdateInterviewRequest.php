<?php

namespace App\Http\Requests\HumanResources\JobApplication;

use App\Enums\InterviewStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'interview_type_id' => ['sometimes', 'exists:interview_types,id'],
            'scheduled_at' => ['sometimes', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'status' => ['sometimes', Rule::in([InterviewStatus::Scheduled->value, InterviewStatus::Cancelled->value, InterviewStatus::NoShow->value])],
            'interviewer_ids' => ['sometimes', 'array', 'max:10'],
            'interviewer_ids.*' => ['integer', 'exists:employees,id'],
        ];
    }
}

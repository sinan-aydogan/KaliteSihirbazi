<?php

namespace App\Http\Requests\HumanResources\JobApplication;

use App\Enums\InterviewOutcome;
use App\Models\HumanResources\Employee\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConcludeInterviewRequest extends FormRequest
{
    public const EMPLOYMENT_TYPES = ['fullTime', 'partTime', 'seasonal', 'intern', 'contracted', 'dailyWage', 'handicappedStaff', 'convictStaff'];

    public function authorize(): bool
    {
        return auth()->check();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $outcome = $this->input('outcome');

        $rules = [
            'outcome' => ['required', Rule::in(InterviewOutcome::values())],
            'outcome_note' => ['nullable', 'string', 'max:2000'],
        ];

        if ($outcome === InterviewOutcome::Negative->value) {
            $rules['outcome_reason_id'] = ['nullable', 'exists:interview_outcome_reasons,id'];
        }

        if ($outcome === InterviewOutcome::NextRound->value) {
            $rules = [
                ...$rules,
                'next.invitation_method_id' => ['required', 'exists:interview_invitation_methods,id'],
                ...InterviewPlanRequest::planRules('next.'),
            ];
        }

        if ($outcome === InterviewOutcome::Hired->value) {
            $rules = [
                ...$rules,
                'hire.code' => ['required', 'string', 'max:25', function (string $attribute, mixed $value, \Closure $fail) {
                    $owner = Employee::where('code', $value)->first();
                    if ($owner) {
                        $fail("Bu sicil / kimlik numarası zaten {$owner->employeeName} adlı çalışanda kayıtlı. Farklı bir numara girin.");
                    }
                }],
                'hire.department_id' => ['nullable', 'exists:departments,id'],
                'hire.employment_date' => ['required', 'date'],
                'hire.employment_type' => ['nullable', Rule::in(self::EMPLOYMENT_TYPES)],
            ];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'hire.code' => 'sicil / kimlik numarası',
            'hire.employment_date' => 'işe başlama tarihi',
            'next.interview_type_id' => 'görüşme türü',
            'next.scheduled_at' => 'görüşme tarihi',
            'next.invitation_method_id' => 'çağırma yöntemi',
        ];
    }
}

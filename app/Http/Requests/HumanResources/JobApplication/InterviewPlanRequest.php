<?php

namespace App\Http\Requests\HumanResources\JobApplication;

use Illuminate\Foundation\Http\FormRequest;

/** Invite ("Görüşmeye Çağır") and the interview fields shared with the next-round step of concluding. */
class InterviewPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'invitation_method_id' => ['required', 'exists:interview_invitation_methods,id'],
            ...self::planRules(),
        ];
    }

    /** @return array<string, mixed> */
    public static function planRules(string $prefix = ''): array
    {
        return [
            $prefix.'interview_type_id' => ['required', 'exists:interview_types,id'],
            $prefix.'scheduled_at' => ['required', 'date'],
            $prefix.'location' => ['nullable', 'string', 'max:255'],
            $prefix.'notes' => ['nullable', 'string', 'max:2000'],
            $prefix.'interviewer_ids' => ['nullable', 'array', 'max:10'],
            $prefix.'interviewer_ids.*' => ['integer', 'exists:employees,id'],
        ];
    }
}

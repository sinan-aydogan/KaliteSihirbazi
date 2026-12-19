<?php

namespace App\Http\Requests\HumanResources\JobPosting;

use App\Enums\JobPostingStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'job_description_id' => ['required', Rule::exists('job_descriptions', 'id')->whereNull('deleted_at')],
            'department_id' => ['nullable', 'exists:departments,id'],
            'status' => ['sometimes', Rule::in([JobPostingStatus::Draft->value, JobPostingStatus::Open->value])],
            'headcount' => ['required', 'integer', 'min:1', 'max:999'],
            'opens_at' => ['nullable', 'date'],
            'closes_at' => ['nullable', 'date', 'after_or_equal:opens_at'],
            'work_location' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'extra_requirements' => ['nullable', 'array', 'max:30'],
            'extra_requirements.*' => ['required', 'string', 'max:300'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'gte:salary_min'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // blank list entries are dropped rather than rejected
        if (is_array($this->input('extra_requirements'))) {
            $this->merge(['extra_requirements' => array_values(array_filter(array_map(fn ($i) => is_string($i) ? trim($i) : $i, $this->input('extra_requirements')), fn ($i) => $i !== null && $i !== ''))]);
        }
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'title' => 'ilan başlığı',
            'job_description_id' => 'görev tanımı',
            'department_id' => 'departman',
            'headcount' => 'kadro sayısı',
            'opens_at' => 'yayın tarihi',
            'closes_at' => 'son başvuru tarihi',
            'work_location' => 'çalışma yeri',
            'description' => 'ilan metni',
            'extra_requirements' => 'ek gereklilikler',
            'salary_min' => 'en düşük maaş',
            'salary_max' => 'en yüksek maaş',
        ];
    }

    /** @return array<string, mixed> */
    public function postingData(): array
    {
        $data = $this->validated();
        $data['extra_requirements'] = array_values($data['extra_requirements'] ?? []);

        return $data;
    }
}

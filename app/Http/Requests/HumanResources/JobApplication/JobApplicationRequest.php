<?php

namespace App\Http\Requests\HumanResources\JobApplication;

use App\Services\CustomFields\CustomFieldSchema;
use App\Services\FileUploadSettingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class JobApplicationRequest extends FormRequest
{
    public const FILE_TYPES = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

    public const FILE_SIZE = ['size' => 10, 'unit' => 'MB'];

    public function authorize(): bool
    {
        return auth()->check();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $schema = app(CustomFieldSchema::class);
        $fileRules = app(FileUploadSettingService::class)->fileValidationRules(
            'job_application_allowed_file_types', self::FILE_TYPES,
            'job_application_max_file_size', self::FILE_SIZE,
        );

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            // Picked from the job descriptions, or typed ("Diğer") when the position has none
            'job_description_id' => ['nullable', 'exists:job_descriptions,id'],
            'position_applied' => ['required_without:job_description_id', 'nullable', 'string', 'max:150'],
            'job_posting_id' => ['nullable', 'exists:job_postings,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'source_id' => ['nullable', 'exists:job_application_sources,id'],
            'referrer_employee_id' => ['nullable', 'exists:employees,id'],
            'application_date' => ['required', 'date'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'education_level' => ['nullable', 'string', 'max:100'],
            'experience_years' => ['nullable', 'numeric', 'min:0', 'max:60'],
            'expected_salary' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'national_id' => ['nullable', 'string', function (string $attribute, mixed $value, \Closure $fail) {
                if (! self::validTckn((string) $value)) {
                    $fail('Geçerli bir T.C. kimlik numarası girin.');
                }
            }],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'cv' => $fileRules,
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => $fileRules,
            ...$schema->entryRules($schema->fields('job_application_custom_fields')),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        $schema = app(CustomFieldSchema::class);

        return [
            'first_name' => 'ad',
            'last_name' => 'soyad',
            'position_applied' => 'başvurulan pozisyon',
            'job_posting_id' => 'iş ilanı',
            'application_date' => 'başvuru tarihi',
            'birth_date' => 'doğum tarihi',
            'national_id' => 'T.C. kimlik no',
            'phone' => 'telefon',
            'email' => 'e-posta',
            'address' => 'adres',
            'cv' => 'CV',
            ...$schema->entryAttributes($schema->fields('job_application_custom_fields')),
        ];
    }

    /** @return array<string, mixed> */
    public function applicationData(): array
    {
        $schema = app(CustomFieldSchema::class);
        $data = collect($this->validated())->except(['cv', 'attachments', 'custom_values'])->all();
        $data['custom_values'] = $schema->castValues(
            $schema->fields('job_application_custom_fields'),
            (array) $this->input('custom_values', []),
        );

        return $data;
    }

    /** @return array<string, list<UploadedFile>> */
    public function uploads(): array
    {
        $files = [];
        if ($this->hasFile('cv')) {
            $files['cv'] = [$this->file('cv')];
        }
        if ($this->hasFile('attachments')) {
            $files['attachments'] = array_values($this->file('attachments'));
        }

        return $files;
    }

    public static function validTckn(string $value): bool
    {
        if (! preg_match('/^[1-9]\d{10}$/', $value)) {
            return false;
        }
        $d = array_map('intval', str_split($value));
        $tenth = (((($d[0] + $d[2] + $d[4] + $d[6] + $d[8]) * 7) - ($d[1] + $d[3] + $d[5] + $d[7])) % 10 + 10) % 10;
        $eleventh = array_sum(array_slice($d, 0, 10)) % 10;

        return $d[9] === $tenth && $d[10] === $eleventh;
    }
}

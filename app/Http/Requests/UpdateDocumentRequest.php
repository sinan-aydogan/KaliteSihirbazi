<?php

namespace App\Http\Requests;

use App\Services\FileUploadSettingService;
use Illuminate\Foundation\Http\FormRequest;

/**
 * What can change on an existing document: its descriptive details. The code and the type stay as they are (the type decides who
 * holds authority over the document), and a file sent with the form becomes a new revision (a draft) instead of replacing the current one.
 */
class UpdateDocumentRequest extends FormRequest
{
    private const DEFAULT_ALLOWED_FILE_TYPES = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

    private const DEFAULT_MAX_FILE_SIZE = ['size' => 10, 'unit' => 'MB'];

    public function authorize()
    {
        return auth()->check();
    }

    /** @return array<string, mixed> */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'exists:departments,id'],
            'description' => ['nullable', 'string'],
            'distribution_points' => ['nullable', 'array'],
            'distribution_points.*' => ['integer', 'exists:distribution_points,id'],
            'tag_ids' => ['nullable', 'array'],
            'file' => app(FileUploadSettingService::class)->fileValidationRules(
                'document_allowed_file_types', self::DEFAULT_ALLOWED_FILE_TYPES,
                'document_max_file_size', self::DEFAULT_MAX_FILE_SIZE,
            ),
        ];
    }
}

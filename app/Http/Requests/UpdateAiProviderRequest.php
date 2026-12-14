<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAiProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'driver' => ['required', 'string', Rule::in(array_keys(config('ai.providers')))],
            'api_schema' => ['nullable', 'string', Rule::in(['ollama', 'openai-compatible'])],
            // Left blank on update = keep the current key (never shown back to the browser)
            'api_key' => 'nullable|string',
            'base_url' => ['nullable', 'string', 'max:255', 'required_if:driver,ollama,openai-compatible'],
            'default_model' => 'nullable|string|max:255',
            'extra_config' => 'nullable|array',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }
}

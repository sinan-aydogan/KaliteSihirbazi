<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAiProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /** The built-in local driver has no address, key or API shape of its own. */
    protected function prepareForValidation(): void
    {
        if ($this->input('driver') === 'local') {
            $this->merge(['base_url' => null, 'api_schema' => null, 'api_key' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'driver' => ['required', 'string', Rule::in(array_keys(config('ai.providers')))],
            // Overrides which API shape the local-server request is built for, when the
            // driver's own default guess doesn't match the server actually running there.
            'api_schema' => ['nullable', 'string', Rule::in(['ollama', 'openai-compatible'])],
            'api_key' => 'nullable|string',
            // Local drivers (Ollama, LM Studio and other OpenAI-compatible servers) have no fixed address
            'base_url' => ['nullable', 'string', 'max:255', 'required_if:driver,ollama,openai-compatible'],
            'default_model' => 'nullable|string|max:255',
            'extra_config' => 'nullable|array',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }
}

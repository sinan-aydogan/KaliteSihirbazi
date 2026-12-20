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
            'api_schema' => ['nullable', 'string', Rule::in(['ollama', 'openai-compatible'])],
            // Left blank on update = keep the current key (never shown back to the browser)
            'api_key' => 'nullable|string',
            'base_url' => ['nullable', 'string', 'max:255', 'required_if:driver,ollama,openai-compatible'],
            'default_model' => 'nullable|string|max:255',
            'rate_limit_per_minute' => 'nullable|integer|min:1|max:100000',
            'price_input_per_million' => 'nullable|numeric|min:0|max:1000000',
            'price_output_per_million' => 'nullable|numeric|min:0|max:1000000',
            'model_prices' => 'nullable|array|max:50',
            'model_prices.*.model' => 'required|string|max:255',
            'model_prices.*.input' => 'nullable|numeric|min:0|max:1000000',
            'model_prices.*.output' => 'nullable|numeric|min:0|max:1000000',
            'extra_config' => 'nullable|array',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }
}

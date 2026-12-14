<?php

namespace App\Http\Requests;

use App\Models\AiAgent;
use App\Services\Ai\DefaultAgentCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAiAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        /** @var AiAgent|null $agent */
        $agent = $this->route('ai_agent');

        // A protected agent keeps its own reserved code; nobody else may claim one.
        $reservedCodes = array_filter(
            array_column(DefaultAgentCatalog::DEFINITIONS, 'code'),
            fn (string $code): bool => $code !== $agent?->code,
        );

        return [
            'code' => [
                'required', 'string', 'max:255', 'alpha_dash',
                Rule::unique('ai_agents', 'code')->ignore($agent),
                Rule::notIn($reservedCodes),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ai_provider_id' => 'nullable|exists:ai_providers,id',
            'model' => 'nullable|string|max:255',
            'system_instructions' => 'required|string',
            'temperature' => 'nullable|numeric|min:0|max:2',
            'top_p' => 'nullable|numeric|min:0|max:1',
            'max_tokens' => 'nullable|integer|min:1',
            'module_key' => ['nullable', Rule::in(array_keys(AiAgent::MODULES))],
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'code.not_in' => 'Bu kod önceden tanımlı bir ajana ayrılmış; "Üret" ile yeni bir kod oluşturun.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kod',
            'name' => 'ajan adı',
            'description' => 'açıklama',
            'ai_provider_id' => 'AI servisi',
            'model' => 'model',
            'system_instructions' => 'sistem talimatı',
            'temperature' => 'sıcaklık',
            'top_p' => 'top p',
            'max_tokens' => 'maks. token',
            'module_key' => 'bağlı modül',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\AiAgent;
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
        return [
            'code' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('ai_agents', 'code')->ignore($this->route('aiAgent'))],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ai_provider_id' => 'nullable|exists:ai_providers,id',
            'model' => 'nullable|string|max:255',
            'system_instructions' => 'required|string',
            'temperature' => 'nullable|numeric|min:0|max:2',
            'max_tokens' => 'nullable|integer|min:1',
            'module_key' => ['nullable', Rule::in(array_keys(AiAgent::MODULES))],
            'is_default' => 'boolean',
            'is_active' => 'boolean',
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
            'max_tokens' => 'maks. token',
            'module_key' => 'bağlı modül',
        ];
    }
}

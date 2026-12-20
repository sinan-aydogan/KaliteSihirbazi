<?php

namespace App\Http\Requests;

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Services\Ai\AgentPrivacyRules;
use App\Services\Ai\DefaultAgentCatalog;
use App\Services\Ai\OutputSchema;
use App\Services\Ai\PersonalDataMasker;
use App\Services\Ai\Tools\ToolRegistry;
use Illuminate\Contracts\Validation\Validator;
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
            'mask_personal_data' => 'boolean',
            'mask_rules' => 'nullable|array',
            'mask_rules.*' => ['string', Rule::in(array_keys(PersonalDataMasker::RULES))],
            'local_only' => 'boolean',
            'allowed_roles' => 'nullable|array',
            'allowed_roles.*' => 'integer|exists:roles,id',
            ...OutputSchema::rules(),
            'tools' => 'nullable|array|max:10',
            'tools.*' => ['string', Rule::in(ToolRegistry::keys())],
            'fallbacks' => 'nullable|array|max:3',
            'fallbacks.*.ai_provider_id' => 'required|integer|distinct|exists:ai_providers,id',
            'fallbacks.*.model' => 'nullable|string|max:255',
            'module_key' => ['nullable', Rule::in(array_keys(AiAgent::MODULES))],
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * A backup service must differ from the agent's own, and an agent that works on personal data
     * (KVKK) may only have backups inside the organization.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            AgentPrivacyRules::validate($validator, $this->all(), $this->route('ai_agent'));

            $backups = collect($this->input('fallbacks', []))->pluck('ai_provider_id')->filter();

            if ($backups->isEmpty()) {
                return;
            }

            if ($this->filled('ai_provider_id') && $backups->contains((int) $this->input('ai_provider_id'))) {
                $validator->errors()->add('fallbacks', 'Yedek servis, ajanın kendi servisiyle aynı olamaz.');
            }

            if (in_array($this->input('module_key'), AiAgent::PERSONAL_DATA_MODULES, true)
                && AiProvider::whereIn('id', $backups)->get()->contains(fn (AiProvider $provider) => ! $provider->runsLocally())) {
                $validator->errors()->add('fallbacks', 'Kişisel veri işleyen bir ajanın yedek servisleri yalnızca yerel (kurum içi) olabilir.');
            }
        });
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
            'fallbacks' => 'yedek servisler',
            'fallbacks.*.ai_provider_id' => 'yedek servis',
        ];
    }
}

<?php

namespace App\Services\Ai;

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AuditLog;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Log;

/**
 * The "local only" lock as a form rule: an agent locked this way cannot be saved with a service (its own
 * or a backup) outside the organization. An attempt is refused and written to the audit trail.
 */
class AgentPrivacyRules
{
    /** @param  array<string, mixed>  $input  the submitted agent form */
    public static function validate(Validator $validator, array $input, ?AiAgent $agent): void
    {
        if (! filter_var($input['local_only'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return;
        }

        $ids = collect($input['fallbacks'] ?? [])->pluck('ai_provider_id')->push($input['ai_provider_id'] ?? null)->filter()->unique();
        $outside = AiProvider::whereIn('id', $ids)->get()->reject(fn (AiProvider $provider) => $provider->runsLocally());

        if ($outside->isEmpty()) {
            return;
        }

        $validator->errors()->add('local_only', '"Yalnızca yerel servis" kilidi açıkken kurum dışı bir servis atanamaz: '.$outside->pluck('name')->implode(', ').'.');

        $attempt = ['providers' => $outside->pluck('name')->values()->all(), 'reason' => 'local_only', 'attempt' => 'save'];

        if ($agent) {
            AuditLog::record($agent, 'privacy_blocked', null, $attempt);
        } else {
            Log::warning('A local-only AI agent was refused: it was given a service outside the organization.', $attempt);
        }
    }
}

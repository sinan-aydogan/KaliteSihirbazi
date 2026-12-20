<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\AiAgentVersion;
use App\Models\AiProvider;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;

class AiAgentVersionController extends Controller
{
    /**
     * Puts the agent back to how it was in an earlier version: instructions, model, sampling settings,
     * memory and knowledge entries. The rollback is itself a new version (history is never rewritten),
     * so it can be undone the same way.
     */
    public function restore(AiAgentVersion $aiAgentVersion): RedirectResponse
    {
        $agent = $aiAgentVersion->agent;
        abort_if($agent === null || $agent->trashed(), 404);

        AiAgent::withoutVersioning(function () use ($agent, $aiAgentVersion) {
            $agent->update([
                'system_instructions' => $aiAgentVersion->system_instructions,
                // a service that has since been deleted cannot be put back: the agent keeps its current one
                'ai_provider_id' => AiProvider::whereKey($aiAgentVersion->ai_provider_id)->exists() ? $aiAgentVersion->ai_provider_id : $agent->ai_provider_id,
                'model' => $aiAgentVersion->model,
                'temperature' => $aiAgentVersion->temperature,
                'top_p' => $aiAgentVersion->top_p,
                'max_tokens' => $aiAgentVersion->max_tokens,
                'output_schema' => $aiAgentVersion->output_schema,
                'tools' => $aiAgentVersion->tools,
            ]);

            $agent->contexts()->delete();
            foreach ($aiAgentVersion->contexts ?? [] as $context) {
                $agent->contexts()->create($context);
            }
        });

        $created = $agent->fresh()->snapshot("v{$aiAgentVersion->version} sürümüne geri dönüldü");

        AuditLog::record($agent, 'version_restored', null, ['restored_version' => $aiAgentVersion->version, 'new_version' => $created?->version]);

        session()->flash('message', $created
            ? ['type' => 'success', 'content' => __('messages.aiAgent.versionRestored', ['from' => $aiAgentVersion->version, 'to' => $created->version])]
            : ['type' => 'info', 'content' => __('messages.aiAgent.versionAlreadyCurrent')]);

        return redirect()->back();
    }
}

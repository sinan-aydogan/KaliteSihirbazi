<?php

namespace App\Services\Ai;

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiLimit;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\Audit\AuditContext;
use Illuminate\Database\Eloquent\Model;

/**
 * What the AI audit trail records. Every entry goes to the general audit log (AuditLog), so it is
 * written once and never changed, and also shows in the audit trail of the record the AI worked on:
 *
 *   ai_run       a suggestion/analysis was produced   (who, agent + version, service, module, record, figures)
 *   ai_applied   a suggestion was put into a form field (field, edited or not)
 *   ai_analysis_deleted / _restored / _purged   an analysis was archived, brought back or erased
 *   created / updated / deleted      on agents, services and limits (configuration)
 *   version_restored, draft_published, privacy_blocked, limit_boosted, context_changed   agent/limit changes
 *
 * The text of the request is not part of these entries; it is only kept when prompt storage is on (see
 * AiAgentSuggestion::$prompt_text).
 */
class AiAudit
{
    /** Events that belong to the AI audit list whatever they were recorded on. */
    public const EVENTS = [
        'ai_run', 'ai_applied', 'ai_analysis_deleted', 'ai_analysis_restored', 'ai_analysis_purged',
        'version_restored', 'draft_published', 'privacy_blocked', 'limit_boosted', 'context_changed', 'agent_exported', 'agent_imported', 'document_changed',
    ];

    /** Plain create/update/delete events count when they were recorded on one of these. */
    public static function configModels(): array
    {
        return [(new AiAgent)->getMorphClass(), (new AiProvider)->getMorphClass(), (new AiLimit)->getMorphClass()];
    }

    /** @param  array<string, mixed>  $details */
    public function run(AiAgentSuggestion $suggestion, Model $record, User $user, array $details): void
    {
        $this->write($suggestion, 'ai_run', $record, $user, $details + [
            'record_label' => $this->labelOf($record),
            'prompt_stored' => $suggestion->prompt_text !== null,
        ]);
    }

    public function applied(AiAgentSuggestion $suggestion, User $user, string $field, bool $edited): void
    {
        $record = $suggestion->suggestable;

        if ($record) {
            $this->write($suggestion, 'ai_applied', $record, $user, [
                'agent_id' => $suggestion->ai_agent_id, 'field' => $field, 'edited' => $edited, 'record_label' => $this->labelOf($record),
            ]);
        }
    }

    /** @param  array<string, mixed>  $details */
    private function write(AiAgentSuggestion $suggestion, string $event, Model $record, User $user, array $details): void
    {
        // a background run has no logged-in person: the one who asked is recorded
        AuditContext::withUser($user, fn () => AuditLog::record($suggestion, $event, null, $details + ['suggestion_id' => $suggestion->id, 'module' => $record->getMorphClass()], null, $record));
    }

    /** A code or number that finds the record again; never a person's name. */
    private function labelOf(Model $record): string
    {
        return (string) ($record->code ?? $record->getKey());
    }
}

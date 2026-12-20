<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Ai\AiAudit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Who ran which agent on which record, what was applied, and every change to agents, services and limits. */
class AiAuditController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $this->filters($request);
        $entries = $this->query($filters)->with('user:id,name')->latest('id')->paginate(25)->withQueryString();

        return Inertia::render('Setting/Ai/Audit/IndexPage', [
            'entries' => $entries->through(fn (AuditLog $entry) => $this->row($entry, $request)),
            'filters' => $filters,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'agents' => AiAgent::withTrashed()->orderBy('name')->get(['id', 'name']),
            'events' => collect(AiAudit::EVENTS)->map(fn (string $event) => ['id' => $event, 'label' => __("audit.events.{$event}")])->values(),
            'promptsStored' => (bool) config('ai.audit.store_prompts'),
            'retentionDays' => (int) config('ai.audit.prompt_retention_days'),
        ]);
    }

    /** The filtered list as a CSV file (no request texts). */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->query($this->filters($request))->with('user:id,name')->latest('id')->limit(10000);

        return response()->streamDownload(function () use ($query, $request) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so spreadsheet programs read Turkish letters right
            fputcsv($out, ['Tarih', 'Kullanıcı', 'Olay', 'Ajan', 'Kayıt', 'Servis', 'Model', 'Ayrıntı'], ';');

            foreach ($query->cursor() as $entry) {
                $row = $this->row($entry, $request);
                fputcsv($out, [$row['at'], $row['user'], $row['event_label'], $row['agent'], $row['record'], $row['provider'], $row['model'], $row['detail']], ';');
            }

            fclose($out);
        }, 'ai-denetim-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** The stored request text of one run: system administrators only. */
    public function prompt(Request $request, AuditLog $auditLog): JsonResponse
    {
        abort_unless($request->user()->isSystemAdministrator(), 403);
        abort_unless($auditLog->event === 'ai_run' && $auditLog->auditable_type === (new AiAgentSuggestion)->getMorphClass(), 404);

        $suggestion = AiAgentSuggestion::withTrashed()->find($auditLog->auditable_id);

        return response()->json(['prompt' => $suggestion?->prompt_text]);
    }

    /** @return array{user_id: ?int, agent_id: ?int, module: ?string, event: ?string, from: ?string, to: ?string} */
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'user_id' => 'nullable|integer',
            'agent_id' => 'nullable|integer',
            'module' => 'nullable|string|max:120',
            'event' => 'nullable|string|max:60',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        return $data + ['user_id' => null, 'agent_id' => null, 'module' => null, 'event' => null, 'from' => null, 'to' => null];
    }

    /** @return Builder<AuditLog> */
    private function query(array $filters): Builder
    {
        $query = AuditLog::query()->where(function (Builder $q) {
            $q->whereIn('event', AiAudit::EVENTS)
                ->orWhere(fn (Builder $q) => $q->whereIn('event', ['created', 'updated', 'deleted', 'trashed', 'restored'])->whereIn('auditable_type', AiAudit::configModels()));
        });

        if ($filters['event']) {
            $query->where('event', $filters['event']);
        }
        if ($filters['user_id']) {
            $query->where('user_id', $filters['user_id']);
        }
        if ($filters['module']) {
            $query->where('subject_type', $filters['module']);
        }
        if ($filters['agent_id']) {
            $agentType = (new AiAgent)->getMorphClass();
            $query->where(fn (Builder $q) => $q->where('new_values->agent_id', (int) $filters['agent_id'])
                ->orWhere(fn (Builder $q) => $q->where('auditable_type', $agentType)->where('auditable_id', $filters['agent_id'])));
        }
        if ($filters['from']) {
            $query->where('created_at', '>=', now()->parse($filters['from'])->startOfDay());
        }
        if ($filters['to']) {
            $query->where('created_at', '<=', now()->parse($filters['to'])->endOfDay());
        }

        return $query;
    }

    /** @return array<string, mixed> */
    private function row(AuditLog $entry, Request $request): array
    {
        $new = $entry->new_values ?? [];
        $label = config('audit.models.'.$entry->subject_type.'.label') ?? class_basename($entry->subject_type);

        $detail = match ($entry->event) {
            'ai_run' => trim(sprintf('%s · %s token', ($new['fallback'] ?? false) ? 'yedek servis' : 'ana servis', number_format((int) ($new['prompt_tokens'] ?? 0) + (int) ($new['completion_tokens'] ?? 0), 0, ',', '.')).(($new['background'] ?? false) ? ' · arka plan' : '').((int) ($new['tool_calls'] ?? 0) > 0 ? ' · '.(int) $new['tool_calls'].' araç çağrısı' : '')),
            'ai_applied' => 'Alan: '.($new['field'] ?? '-').(($new['edited'] ?? false) ? ' (düzenlenerek)' : ''),
            'privacy_blocked' => 'Servis: '.($new['provider'] ?? implode(', ', $new['providers'] ?? [])),
            'context_changed' => ($new['type'] ?? '').': '.($new['title'] ?? ''),
            default => $entry->reason ?? '',
        };

        return [
            'id' => $entry->id,
            'at' => $entry->created_at?->format('d.m.Y H:i'),
            'user' => $entry->user_name ?? $entry->user?->name ?? '-',
            'event' => $entry->event,
            'event_label' => __("audit.events.{$entry->event}"),
            'agent' => $new['agent'] ?? ($entry->auditable_type === (new AiAgent)->getMorphClass() ? AiAgent::withTrashed()->find($entry->auditable_id)?->name : null),
            'record' => isset($new['record_label']) ? "{$label} · {$new['record_label']}" : (in_array($entry->auditable_type, AiAudit::configModels(), true) ? (config('audit.models.'.$entry->auditable_type.'.label') ?? '') : ''),
            'provider' => $new['provider'] ?? null,
            'model' => $new['model'] ?? null,
            'detail' => $detail,
            'has_prompt' => (bool) ($new['prompt_stored'] ?? false) && $request->user()->isSystemAdministrator(),
        ];
    }
}

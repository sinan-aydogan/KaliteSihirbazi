<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAiAgentRequest;
use App\Http\Requests\UpdateAiAgentRequest;
use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Services\Ai\AgentTransfer;
use App\Services\Ai\DefaultAgentCatalog;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelCatalog;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\ProviderHealthCheck;
use App\Services\Ai\Rag\Embedder;
use App\Services\Ai\Tools\ToolRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiAgentController extends Controller
{
    public function index()
    {
        $aiAgents = $this->tableFilter(AiAgent::with('provider:id,name'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Setting/Ai/AiAgent/IndexPage', [
            'tableData' => $aiAgents,
            // the card view shows every agent at once (there are few) and filters in the browser
            'agents' => AiAgent::orderBy('name')->get(),
            'aiProviders' => $this->providers(),
            'roles' => Role::orderBy('name')->get(['id', 'name']),
            'moduleKeys' => AiAgent::MODULES,
            'toolCatalog' => ToolRegistry::catalog(),
            'canReplace' => (bool) auth()->user()?->can('ai-agent.update'),
            'defaultAgents' => array_map(
                fn (array $agent): array => [
                    'code' => $agent['code'],
                    'name' => $agent['name'],
                    'description' => $agent['description'],
                    'module_key' => $agent['module_key'],
                ],
                DefaultAgentCatalog::DEFINITIONS,
            ),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(StoreAiAgentRequest $request)
    {
        $agent = AiAgent::create([
            ...$request->validated(),
            'created_by_id' => auth()->id(),
            'is_protected' => false,
        ]);

        if ($agent->is_default) {
            AiAgent::where('id', '!=', $agent->id)->update(['is_default' => false]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.created')]);

        return redirect()->back();
    }

    public function show(AiAgent $aiAgent)
    {
        $aiAgent->load([
            'provider:id,name',
            'createdBy:id,name',
            'memories' => fn ($q) => $q->orderBy('sort_order'),
            'knowledgeBase' => fn ($q) => $q->orderBy('sort_order'),
            'suggestions' => fn ($q) => $q->latest()->with(['requestedBy:id,name', 'agentVersion:id,version'])->limit(20),
        ]);

        // The settings page is for managing agents: it does not need to show what an agent
        // that works on personal data (KVKK) answered about a person.
        if ($aiAgent->handlesPersonalData()) {
            $aiAgent->suggestions->each->makeHidden(['response_text', 'instruction_note', 'structured_output']);
        }

        return Inertia::render('Setting/Ai/AiAgent/ShowPage', [
            'aiAgent' => $aiAgent,
            'feedbackStats' => $this->feedbackStats($aiAgent),
            ...AiAgentEvaluationController::dataFor($aiAgent),
            'comparisonStats' => AiAgentComparisonController::statsFor($aiAgent),
            'documents' => $aiAgent->documents()->latest('id')->get(),
            'embeddingStatus' => $this->embeddingStatus(),
            'roles' => Role::orderBy('name')->get(['id', 'name']),
            'ragSettings' => $aiAgent->ragSettings(),
            'versions' => $aiAgent->versions()->with('createdBy:id,name')->limit(50)->get(),
            'playgroundRecords' => AiAgentPlaygroundController::recordsFor($aiAgent),
            'aiProviders' => $this->providers(),
        ]);
    }

    public function edit(AiAgent $aiAgent)
    {
        return response()->json($aiAgent);
    }

    public function update(UpdateAiAgentRequest $request, AiAgent $aiAgent)
    {
        $aiAgent->update($request->validated());

        if ($aiAgent->is_default) {
            AiAgent::where('id', '!=', $aiAgent->id)->update(['is_default' => false]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.updated')]);

        return redirect()->back();
    }

    public function destroy(AiAgent $aiAgent)
    {
        if ($aiAgent->is_protected) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.aiAgent.deletedErrorProtected')]);

            return redirect()->back();
        }

        $aiAgent->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.deleted')]);

        return redirect()->route('ai-agent.index');
    }

    /** The agent as a JSON file: instructions, settings, memory and knowledge; nothing of this installation (service, keys, roles). */
    public function export(AiAgent $aiAgent, AgentTransfer $transfer): StreamedResponse
    {
        AuditLog::record($aiAgent, 'agent_exported', null, ['code' => $aiAgent->code]);

        return response()->streamDownload(
            fn () => print json_encode($transfer->export($aiAgent), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            "ajan-{$aiAgent->code}.json",
            ['Content-Type' => 'application/json; charset=UTF-8'],
        );
    }

    /** What importing a file (or a ready-made template) would do: its content, warnings and any clash with an existing agent. Writes nothing. */
    public function importPreview(Request $request, AgentTransfer $transfer): JsonResponse
    {
        return response()->json($transfer->plan($this->transferSource($request, $transfer)));
    }

    public function import(Request $request, AgentTransfer $transfer): RedirectResponse
    {
        $data = $request->validate([
            'mode' => ['required', Rule::in(['create', 'replace'])],
            'code' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+$/'],
            'ai_provider_id' => 'nullable|integer',
            'activate' => 'boolean',
        ]);

        // replacing changes an agent that exists, so it needs the right to edit agents, not only to add them
        abort_if($data['mode'] === 'replace' && ! $request->user()->can('ai-agent.update'), 403);

        $agent = $transfer->import(
            $this->transferSource($request, $transfer),
            $data['mode'], $data['code'] ?? null, $data['ai_provider_id'] ?? null, (bool) ($data['activate'] ?? false),
            $request->filled('template') ? 'template' : 'file',
        );

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.imported', ['name' => $agent->name])]);

        return redirect()->back();
    }

    /** @return array<string, mixed> the parsed file text or the chosen template, checked */
    private function transferSource(Request $request, AgentTransfer $transfer): array
    {
        $request->validate(['payload' => 'nullable|string|max:1048576', 'template' => 'nullable|string|max:255']);

        if ($request->filled('template')) {
            return $transfer->template($request->string('template')->toString());
        }

        if (! $request->filled('payload')) {
            throw ValidationException::withMessages(['payload' => 'Bir şablon dosyası seçin.']);
        }

        return $transfer->parse($request->string('payload')->toString());
    }

    /**
     * Recreate one of the built-in agents from App\Services\Ai\DefaultAgentCatalog,
     * whether it was edited, soft-deleted, or never seeded (e.g. a module added
     * after the install ran) — used by the "Varsayılanları Geri Yükle" modal.
     */
    public function restoreDefaults(Request $request): RedirectResponse
    {
        $codes = array_column(DefaultAgentCatalog::DEFINITIONS, 'code');

        $validated = $request->validate([
            'code' => ['required', Rule::in($codes)],
        ]);

        $definition = null;
        foreach (DefaultAgentCatalog::DEFINITIONS as $candidate) {
            if ($candidate['code'] === $validated['code']) {
                $definition = $candidate;
                break;
            }
        }

        if ($definition === null) {
            abort(404);
        }

        $agent = AiAgent::withTrashed()->updateOrCreate(
            ['code' => $definition['code']],
            [...$definition, 'is_active' => true],
        );

        if ($agent->trashed()) {
            $agent->restore();
        }

        if ($agent->is_default) {
            AiAgent::where('id', '!=', $agent->id)->update(['is_default' => false]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.restored')]);

        return redirect()->back();
    }

    /**
     * The active AI services. The built-in local one carries the models downloaded so far,
     * so the agent form can offer them in a list instead of asking for a name to be typed.
     */
    /** Whether the built-in embedding model is usable, and if not, what is missing (shown on the Documents tab). @return array<string, mixed> */
    private function embeddingStatus(): array
    {
        $engine = app(LlamaEngine::class);

        return [
            'model' => LocalModelCatalog::DEFAULT_EMBEDDING,
            'engine_installed' => $engine->binary() !== null,
            'model_installed' => app(LocalModelStore::class)->has(LocalModelCatalog::DEFAULT_EMBEDDING),
            'ready' => app(Embedder::class)->builtInReady(),
        ];
    }

    private function providers()
    {
        $localModels = app(LocalModelStore::class)->ids();
        $embeddingModels = app(LocalModelStore::class)->embeddingIds();

        $health = app(ProviderHealthCheck::class);

        return AiProvider::where('is_active', true)->get(['id', 'name', 'default_model', 'driver', 'base_url'])
            ->each(function (AiProvider $provider) use ($localModels, $embeddingModels, $health) {
                $provider->setAttribute('local_models', $provider->usesLocalEngine() ? $localModels : null);
                $provider->setAttribute('local_embedding_models', $provider->usesLocalEngine() ? $embeddingModels : null);
                // the last remembered test result, for the status light on the agent cards
                $provider->setAttribute('health', $health->cached($provider));
            });
    }

    /**
     * How well the agent's answers were received: the share of rated answers that were useful, the
     * reasons given for the ones that were not, and the same per agent version, so a change of
     * instructions can be judged by what users said about it.
     *
     * @return array<string, mixed>
     */
    private function feedbackStats(AiAgent $agent): array
    {
        $rows = $agent->suggestions()->with('agentVersion:id,version')->get(['id', 'ai_agent_version_id', 'feedback', 'feedback_reason']);
        $rated = $rows->whereNotNull('feedback');
        $useful = $rated->where('feedback', 'useful')->count();

        return [
            'total' => $rows->count(),
            'rated' => $rated->count(),
            'useful' => $useful,
            'not_useful' => $rated->count() - $useful,
            // null while nothing is rated: "0 %" would claim the answers were bad
            'rate' => $rated->count() > 0 ? (int) round($useful / $rated->count() * 100) : null,
            'reasons' => $rated->where('feedback', 'not_useful')->whereNotNull('feedback_reason')
                ->countBy('feedback_reason')->sortDesc()
                ->map(fn (int $count, string $reason) => ['reason' => $reason, 'count' => $count])->values()->all(),
            'by_version' => $rated->groupBy(fn ($row) => $row->agentVersion?->version)->reject(fn ($group, $version) => $version === '')
                ->map(fn ($group, $version) => [
                    'version' => (int) $version,
                    'useful' => $group->where('feedback', 'useful')->count(),
                    'not_useful' => $group->where('feedback', 'not_useful')->count(),
                ])->sortByDesc('version')->values()->all(),
        ];
    }
}

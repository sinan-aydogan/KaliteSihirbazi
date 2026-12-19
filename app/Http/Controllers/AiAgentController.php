<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAiAgentRequest;
use App\Http\Requests\UpdateAiAgentRequest;
use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Services\Ai\DefaultAgentCatalog;
use App\Services\Ai\Local\LocalModelStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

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
            'aiProviders' => $this->providers(),
            'moduleKeys' => AiAgent::MODULES,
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
            'suggestions' => fn ($q) => $q->latest()->with('requestedBy:id,name')->limit(20),
        ]);

        // The settings page is for managing agents: it does not need to show what an agent
        // that works on personal data (KVKK) answered about a person.
        if ($aiAgent->handlesPersonalData()) {
            $aiAgent->suggestions->each->makeHidden(['response_text', 'instruction_note']);
        }

        return Inertia::render('Setting/Ai/AiAgent/ShowPage', [
            'aiAgent' => $aiAgent,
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
    private function providers()
    {
        $localModels = app(LocalModelStore::class)->ids();

        return AiProvider::where('is_active', true)->get(['id', 'name', 'default_model', 'driver', 'base_url'])
            ->each(fn (AiProvider $provider) => $provider->setAttribute('local_models', $provider->usesLocalEngine() ? $localModels : null));
    }
}

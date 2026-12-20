<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAiProviderRequest;
use App\Http\Requests\UpdateAiProviderRequest;
use App\Models\AiProvider;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\LocalAiModelQueryService;
use App\Services\Ai\ProviderHealthCheck;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use RuntimeException;

class AiProviderController extends Controller
{
    public function index()
    {
        $aiProviders = $this->tableFilter(AiProvider::withCount('agents'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $health = app(ProviderHealthCheck::class);

        return Inertia::render('Setting/Ai/AiProvider/IndexPage', [
            'tableData' => $aiProviders,
            // the last remembered test result of each listed service (null: not tested lately)
            'health' => $aiProviders->getCollection()->mapWithKeys(fn (AiProvider $provider) => [$provider->id => $health->cached($provider)]),
            'drivers' => array_keys(config('ai.providers')),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(StoreAiProviderRequest $request)
    {
        $provider = AiProvider::create($request->validated());

        if ($provider->is_default) {
            AiProvider::where('id', '!=', $provider->id)->update(['is_default' => false]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiProvider.created')]);

        return redirect()->back();
    }

    public function show(AiProvider $aiProvider)
    {
        //
    }

    public function edit(AiProvider $aiProvider)
    {
        return response()->json([
            ...$aiProvider->toArray(),
            // The stored key is never sent back to the browser; a blank field means "keep the current one"
            'api_key' => null,
        ]);
    }

    public function update(UpdateAiProviderRequest $request, AiProvider $aiProvider)
    {
        $data = $request->validated();

        if (blank($data['api_key'] ?? null)) {
            unset($data['api_key']);
        }

        $aiProvider->update($data);
        // the address, key or model may have changed: the remembered test result no longer applies
        app(ProviderHealthCheck::class)->forget($aiProvider);

        if ($aiProvider->is_default) {
            AiProvider::where('id', '!=', $aiProvider->id)->update(['is_default' => false]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiProvider.updated')]);

        return redirect()->back();
    }

    /** "Test the connection": reachability, credentials and model of one service, measured now. */
    public function health(AiProvider $aiProvider, ProviderHealthCheck $health): JsonResponse
    {
        return response()->json($health->check($aiProvider));
    }

    /** Lists the models a local AI server (Ollama, LM Studio, ...) currently has loaded. */
    public function queryModels(Request $request, LocalAiModelQueryService $service): JsonResponse
    {
        $data = $request->validate([
            'driver' => ['required', 'string', Rule::in(['local', 'ollama', 'openai-compatible'])],
            'base_url' => ['required_unless:driver,local', 'nullable', 'string', 'max:255'],
            'api_key' => ['nullable', 'string'],
            'api_schema' => ['nullable', 'string', Rule::in(['ollama', 'openai-compatible'])],
        ]);

        try {
            $found = $data['driver'] === 'local'
                ? ['schema' => 'openai-compatible', 'models' => app(LocalModelStore::class)->ids()]
                : $service->detect($data['driver'], $data['base_url'], $data['api_key'] ?? null, $data['api_schema'] ?? null);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['models' => $found['models'], 'schema' => $found['schema']]);
    }

    public function destroy(AiProvider $aiProvider)
    {
        if ($aiProvider->agents()->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.aiProvider.deletedError')]);

            return redirect()->back();
        }

        $aiProvider->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiProvider.deleted')]);

        return redirect()->back();
    }
}

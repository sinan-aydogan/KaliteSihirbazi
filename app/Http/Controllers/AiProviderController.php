<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAiProviderRequest;
use App\Http\Requests\UpdateAiProviderRequest;
use App\Models\AiProvider;
use Inertia\Inertia;

class AiProviderController extends Controller
{
    public function index()
    {
        $aiProviders = $this->tableFilter(AiProvider::withCount('agents'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Setting/Ai/AiProvider/IndexPage', [
            'tableData' => $aiProviders,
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

        if ($aiProvider->is_default) {
            AiProvider::where('id', '!=', $aiProvider->id)->update(['is_default' => false]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiProvider.updated')]);

        return redirect()->back();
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

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAiAgentContextRequest;
use App\Models\AiAgent;
use App\Models\AiAgentContext;

class AiAgentContextController extends Controller
{
    public function store(StoreAiAgentContextRequest $request, AiAgent $aiAgent)
    {
        $aiAgent->contexts()->create($request->validated());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.updated')]);

        return redirect()->back();
    }

    public function update(StoreAiAgentContextRequest $request, AiAgentContext $aiAgentContext)
    {
        $aiAgentContext->update($request->validated());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.updated')]);

        return redirect()->back();
    }

    public function destroy(AiAgentContext $aiAgentContext)
    {
        $aiAgentContext->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.updated')]);

        return redirect()->back();
    }
}

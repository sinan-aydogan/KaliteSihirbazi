<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * An agent's draft: a proposed set of instructions and settings that is tried in the test area and
 * only goes live when it is published. Nothing but the test area ever runs a draft.
 */
class AiAgentDraftController extends Controller
{
    public function save(Request $request, AiAgent $aiAgent): RedirectResponse
    {
        $validated = $request->validate([
            'system_instructions' => 'required|string|max:20000',
            'model' => 'nullable|string|max:255',
            'temperature' => 'nullable|numeric|min:0|max:2',
            'top_p' => 'nullable|numeric|min:0|max:1',
            'max_tokens' => 'nullable|integer|min:1',
        ]);

        $aiAgent->update(['draft' => [
            ...collect(AiAgent::DRAFT_FIELDS)->mapWithKeys(fn (string $field) => [$field => $validated[$field] ?? null])->all(),
            'saved_by' => $request->user()->name,
            'saved_at' => now()->toIso8601String(),
        ]]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.draftSaved')]);

        return redirect()->back();
    }

    public function discard(AiAgent $aiAgent): RedirectResponse
    {
        $aiAgent->update(['draft' => null]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.draftDiscarded')]);

        return redirect()->back();
    }

    public function publish(AiAgent $aiAgent): RedirectResponse
    {
        $version = $aiAgent->publishDraft();

        session()->flash('message', $version
            ? ['type' => 'success', 'content' => __('messages.aiAgent.draftPublished', ['version' => $version->version])]
            : ['type' => 'info', 'content' => __('messages.aiAgent.draftSameAsLive')]);

        return redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Jobs\IndexAgentDocument;
use App\Models\AiAgent;
use App\Models\AiAgentDocument;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Services\Ai\Local\LocalModelCatalog;
use App\Services\Ai\Rag\DocumentTextExtractor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** The documents an agent draws passages from, and how they are searched (see App\Services\Ai\Rag). */
class AiAgentDocumentController extends Controller
{
    public function store(Request $request, AiAgent $aiAgent, DocumentTextExtractor $extractor): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'extensions:'.implode(',', DocumentTextExtractor::EXTENSIONS)],
            'title' => 'nullable|string|max:255',
            'allowed_roles' => 'nullable|array',
            'allowed_roles.*' => 'integer|exists:roles,id',
        ]);

        $file = $request->file('file');
        $text = $extractor->extract($file);

        if ($text === null) {
            throw ValidationException::withMessages(['file' => 'Dosyadan metin okunamadı. Taranmış (görüntü) PDF olabilir; metin içeren PDF, DOCX, TXT, MD veya CSV yükleyin.']);
        }

        $document = $aiAgent->documents()->create([
            'title' => filled($data['title'] ?? null) ? $data['title'] : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'content' => $text,
            'status' => AiAgentDocument::PENDING,
            'allowed_roles' => ($data['allowed_roles'] ?? []) ?: null,
            'created_by_id' => $request->user()->id,
        ]);

        AuditLog::record($aiAgent, 'document_changed', null, ['action' => 'added', 'title' => $document->title]);
        IndexAgentDocument::start($document->id);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.documentAdded', ['title' => $document->title])]);

        return redirect()->back();
    }

    public function update(Request $request, AiAgentDocument $aiAgentDocument): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'allowed_roles' => 'nullable|array',
            'allowed_roles.*' => 'integer|exists:roles,id',
        ]);

        $aiAgentDocument->update(['title' => $data['title'], 'allowed_roles' => ($data['allowed_roles'] ?? []) ?: null]);
        AuditLog::record($aiAgentDocument->agent, 'document_changed', null, ['action' => 'updated', 'title' => $aiAgentDocument->title]);

        return redirect()->back();
    }

    public function reindex(AiAgentDocument $aiAgentDocument): RedirectResponse
    {
        $aiAgentDocument->update(['status' => AiAgentDocument::PENDING, 'error' => null]);
        IndexAgentDocument::start($aiAgentDocument->id);

        session()->flash('message', ['type' => 'info', 'content' => __('messages.aiAgent.documentReindexing')]);

        return redirect()->back();
    }

    public function reindexAll(AiAgent $aiAgent): RedirectResponse
    {
        $this->reindexDocuments($aiAgent);

        session()->flash('message', ['type' => 'info', 'content' => __('messages.aiAgent.documentReindexing')]);

        return redirect()->back();
    }

    public function destroy(AiAgentDocument $aiAgentDocument): RedirectResponse
    {
        AuditLog::record($aiAgentDocument->agent, 'document_changed', null, ['action' => 'removed', 'title' => $aiAgentDocument->title]);
        $aiAgentDocument->delete();

        return redirect()->back();
    }

    /** How passages are found: which embedding service and model, and how many passages are used. A change re-indexes the documents. */
    public function settings(Request $request, AiAgent $aiAgent): RedirectResponse
    {
        $data = $request->validate([
            'mode' => 'required|in:default,keyword,custom',
            'provider_id' => 'nullable|integer|exists:ai_providers,id|required_if:mode,custom',
            'model' => 'nullable|string|max:255|required_if:mode,custom',
            'top_k' => 'required|integer|min:1|max:10',
        ]);

        $provider = $data['mode'] === 'custom' ? AiProvider::find($data['provider_id']) : null;

        // the built-in engine serves only its embedding models (its chat models cannot embed)
        if ($provider?->usesLocalEngine() && ! LocalModelCatalog::isEmbedding($data['model'])) {
            throw ValidationException::withMessages(['model' => 'Yerleşik motorda yalnızca gömme modelleri kullanılabilir (örn. '.LocalModelCatalog::DEFAULT_EMBEDDING.'); sohbet modelleri gömme üretmez.']);
        }

        if ($provider && ($aiAgent->handlesPersonalData() || $aiAgent->restrictsToLocal()) && ! $provider->runsLocally()) {
            throw ValidationException::withMessages(['provider_id' => 'Bu ajan kurum dışına veri göndermemelidir; yerel (kurum içi) bir gömme servisi seçin.']);
        }

        $aiAgent->update(['rag' => ['mode' => $data['mode'], 'provider_id' => $provider?->id, 'model' => $provider ? $data['model'] : null, 'top_k' => (int) $data['top_k']]]);
        $this->reindexDocuments($aiAgent);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiAgent.updated')]);

        return redirect()->back();
    }

    private function reindexDocuments(AiAgent $aiAgent): void
    {
        foreach ($aiAgent->documents as $document) {
            $document->update(['status' => AiAgentDocument::PENDING, 'error' => null]);
            IndexAgentDocument::start($document->id);
        }
    }
}

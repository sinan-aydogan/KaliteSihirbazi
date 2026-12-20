<?php

namespace App\Services\Ai\Rag;

use App\Models\AiAgent;
use App\Models\AiAgentDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Cuts a document's text into passages and, when the agent has an embedding service, gives each one a vector.
 * Without (or when the service fails) the passages are still stored and found by keywords; the document says which.
 */
class KnowledgeIndexer
{
    public function __construct(private readonly Chunker $chunker, private readonly Embedder $embedder) {}

    /**
     * The built-in embedding model has just been installed: documents of agents that use it by default (and were
     * indexed for keywords only until now) are indexed again, here and now. Meant for the process that downloaded it.
     */
    public function reindexDefaultMode(): void
    {
        AiAgent::whereHas('documents')->with('documents')->get()
            ->filter(fn (AiAgent $agent) => $agent->ragSettings()['mode'] === 'default')
            ->each(fn (AiAgent $agent) => $agent->documents->each(function (AiAgentDocument $document) {
                try {
                    $this->index($document);
                } catch (Throwable $e) {
                    report($e);
                }
            }));
    }

    public function index(AiAgentDocument $document): void
    {
        $document->update(['status' => AiAgentDocument::INDEXING, 'error' => null]);

        $chunks = $this->chunker->split((string) $document->content);

        if ($chunks === []) {
            $document->chunks()->delete();
            $document->update(['status' => AiAgentDocument::FAILED, 'error' => 'Dokümanda dizinlenecek metin bulunamadı.', 'chunk_count' => 0]);

            return;
        }

        $note = null;
        $vectors = [];
        $key = null;

        if ($target = $this->embedder->target($document->agent)) {
            try {
                // the heading goes in front so a passage is found by the section it sits under, too
                $vectors = $this->embedder->embed($target['provider'], $target['model'], array_map(fn ($c) => trim(($c['heading'] ? $c['heading']."\n" : '').$c['content']), $chunks));
                $key = $target['key'];

                if (count($vectors) !== count($chunks)) {
                    $vectors = [];
                    $key = null;
                    $note = 'Gömme (embedding) servisi beklenmeyen sayıda sonuç döndürdü; anahtar kelime araması kullanılacak.';
                }
            } catch (Throwable $e) {
                Log::warning('Embedding a document failed; it is indexed for keyword search only.', ['document' => $document->id, 'error' => $e->getMessage()]);
                $note = 'Gömme (embedding) servisine ulaşılamadı; doküman anahtar kelime araması ile kullanılacak. Servisi düzeltip yeniden dizinleyin.';
            }
        }

        DB::transaction(function () use ($document, $chunks, $vectors, $key) {
            $document->chunks()->delete();

            foreach ($chunks as $position => $chunk) {
                $document->chunks()->create([
                    'position' => $position,
                    'heading' => $chunk['heading'] ? mb_substr($chunk['heading'], 0, 255) : null,
                    'content' => $chunk['content'],
                    'embedding' => $vectors[$position] ?? null,
                    'embedding_key' => $vectors ? $key : null,
                ]);
            }

            $document->update(['status' => AiAgentDocument::READY, 'chunk_count' => count($chunks), 'indexed_at' => now()]);
        });

        // the note is a hint, not a failure: the document is usable
        $document->update(['error' => $note]);
    }
}

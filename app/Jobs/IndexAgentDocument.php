<?php

namespace App\Jobs;

use App\Models\AiAgentDocument;
use App\Services\Ai\Rag\KnowledgeIndexer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/** Cuts an agent's document into passages and embeds them (see KnowledgeIndexer). */
class IndexAgentDocument implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 900;

    public function __construct(public readonly int $documentId) {}

    public function handle(KnowledgeIndexer $indexer): void
    {
        $document = AiAgentDocument::find($this->documentId);

        if ($document) {
            $indexer->index($document);
        }
    }

    /** The worker itself failed: the document must not stay "indexing". */
    public function failed(Throwable $e): void
    {
        report($e);

        AiAgentDocument::whereKey($this->documentId)->update(['status' => AiAgentDocument::FAILED, 'error' => 'Dizinleme beklenmedik bir nedenle durdu. Yeniden dizinleyin.']);
    }

    /** Runs it right after the answer when there is no worker (queue "sync"), else hands it to the worker. */
    public static function start(int $documentId): void
    {
        if (config('queue.default') === 'sync') {
            static::dispatchAfterResponse($documentId);
        } else {
            static::dispatch($documentId);
        }
    }
}

<?php

namespace App\Services\Document\Ai;

use App\Enums\Document\DocumentVersionStatus;
use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\Document\Document;
use App\Models\Document\DocumentVersion;
use App\Models\Document\DocumentVersionVector;
use App\Services\Ai\Rag\Chunker;
use App\Services\Ai\Rag\Embedder;
use App\Services\Ai\Rag\KnowledgeSearch;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Compares a revision with the organization's other approved documents by meaning, not by wording: both are cut into
 * passages, embedded, and each passage of the new text is matched with its nearest passage elsewhere.
 *
 * It answers two questions the word-overlap finder cannot: "is this the same content in other words" (the share of passages
 * that have a close counterpart) and "which passages say something close to this" (pairs the review agent is then asked to
 * check for contradictions: a different interval, a different owner). The vectors of approved versions are kept
 * (document_version_vectors) so a review only embeds the new text.
 *
 * Everything here is best effort: with no embedding service, or one that fails, it returns null and the word-overlap
 * result stands. An agent that must stay inside the organization never sends text to an outside embedding service.
 */
class SemanticDocumentFinder
{
    /** How many approved documents are compared at most (the most recently changed first). */
    private const MAX_COMPARED = 60;

    public function __construct(
        private readonly Embedder $embedder,
        private readonly Chunker $chunker,
        private readonly VersionTextReader $reader,
    ) {}

    /**
     * @return list<array{document_id: int, code: ?string, name: string, similarity: int, method: string, excerpt: string, pairs: list<array{mine: string, theirs: string, score: float}>}>|null
     *                                                                                                                                                                                           null when it could not run; best first
     */
    public function find(Document $document, string $text, AiAgent $agent, int $limit = 3): ?array
    {
        $target = $this->target($agent);
        if ($target === null) {
            return null;
        }

        $mine = $this->passages($text);
        if ($mine === []) {
            return [];
        }

        try {
            $myVectors = $this->embedder->embed($target['provider'], $target['model'], array_column($mine, 'text'));
            if (count($myVectors) !== count($mine)) {
                return null;
            }

            $duplicate = (float) config('ai.documents.semantic_duplicate');
            $related = (float) config('ai.documents.semantic_related');
            $budget = (int) config('ai.documents.semantic_index_budget');
            $found = [];

            $candidates = DocumentVersion::query()
                ->where('status', DocumentVersionStatus::Approved)
                ->where('document_id', '!=', $document->id)
                ->latest('updated_at')->limit(self::MAX_COMPARED)->with('document')->get();

            foreach ($candidates as $version) {
                $theirs = $version->vectors()->where('embedding_key', $target['key'])->orderBy('position')->get();

                // one not yet embedded is embedded now, a few per review, so the first reviews do not wait for the whole archive
                if ($theirs->isEmpty()) {
                    if ($budget <= 0) {
                        continue;
                    }
                    $budget--;
                    $theirs = $this->index($version, $target);
                }

                if ($theirs->isEmpty()) {
                    continue;
                }

                $matched = 0;
                $pairs = [];
                foreach ($myVectors as $i => $vector) {
                    $best = null;
                    $bestScore = 0.0;
                    foreach ($theirs as $candidate) {
                        $score = KnowledgeSearch::cosine($vector, $candidate->embedding);
                        if ($score > $bestScore) {
                            $bestScore = $score;
                            $best = $candidate;
                        }
                    }

                    if ($bestScore >= $duplicate) {
                        $matched++;
                    }
                    if ($best && $bestScore >= $related) {
                        $pairs[] = ['mine' => mb_substr($mine[$i]['text'], 0, 600), 'theirs' => mb_substr($best->content, 0, 600), 'score' => round($bestScore, 3)];
                    }
                }

                if ($matched === 0 && $pairs === []) {
                    continue;
                }

                usort($pairs, fn ($a, $b) => $b['score'] <=> $a['score']);
                $found[] = [
                    'document_id' => $version->document_id,
                    'code' => $version->document->code,
                    'name' => $version->document->name,
                    'similarity' => (int) round(100 * $matched / count($mine)),
                    'method' => 'semantic',
                    'excerpt' => '',
                    'pairs' => array_slice($pairs, 0, 3),
                ];
            }
        } catch (Throwable $e) {
            Log::warning('Comparing a document by meaning failed; the word-overlap result is used.', ['error' => $e->getMessage()]);

            return null;
        }

        usort($found, fn ($a, $b) => [$b['similarity'], $b['pairs'][0]['score'] ?? 0] <=> [$a['similarity'], $a['pairs'][0]['score'] ?? 0]);

        return array_slice($found, 0, $limit);
    }

    /** Embeds and stores an approved version's passages. Returns nothing (and stores nothing) when there is no service to do it with. */
    public function indexVersion(DocumentVersion $version, ?AiAgent $agent = null): void
    {
        $agent ??= AiAgent::where('code', 'document-review-assistant')->first();
        $target = $agent ? $this->target($agent) : null;

        if ($target !== null) {
            $this->index($version, $target);
        }
    }

    /**
     * @param  array{provider: AiProvider, model: string, key: string, builtin: bool}  $target
     * @return Collection<int, DocumentVersionVector>
     */
    private function index(DocumentVersion $version, array $target)
    {
        try {
            $read = $this->reader->read($version->document, $version);
            $passages = $read['state'] === VersionTextReader::READY ? $this->passages($read['text']) : [];
            $vectors = $passages ? $this->embedder->embed($target['provider'], $target['model'], array_column($passages, 'text')) : [];

            if ($passages === [] || count($vectors) !== count($passages)) {
                return collect();
            }

            $version->vectors()->where('embedding_key', $target['key'])->delete();
            foreach ($passages as $position => $passage) {
                $version->vectors()->create(['position' => $position, 'content' => $passage['text'], 'embedding' => $vectors[$position], 'embedding_key' => $target['key']]);
            }

            return $version->vectors()->where('embedding_key', $target['key'])->orderBy('position')->get();
        } catch (Throwable $e) {
            Log::warning('Embedding a document version failed.', ['version' => $version->id, 'error' => $e->getMessage()]);

            return collect();
        }
    }

    /** @return array{provider: AiProvider, model: string, key: string, builtin: bool}|null */
    private function target(AiAgent $agent): ?array
    {
        $target = $this->embedder->target($agent);

        if ($target === null) {
            return null;
        }

        // same rule as the agents' own knowledge search: text that must stay inside is not sent to an outside service
        if (($agent->handlesPersonalData() || $agent->restrictsToLocal()) && ! $target['builtin'] && ! $target['provider']->runsLocally()) {
            return null;
        }

        return $target;
    }

    /** @return list<array{text: string}> */
    private function passages(string $text): array
    {
        $max = (int) config('ai.documents.semantic_max_passages');

        return array_map(
            fn ($c) => ['text' => trim(($c['heading'] ? $c['heading']."\n" : '').$c['content'])],
            array_slice($this->chunker->split($text), 0, $max),
        );
    }
}

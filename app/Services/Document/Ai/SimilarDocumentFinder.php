<?php

namespace App\Services\Document\Ai;

use App\Enums\Document\DocumentVersionStatus;
use App\Models\Document\Document;
use App\Models\Document\DocumentVersion;

/**
 * Finds published documents whose wording is close to a text: an early warning for duplicates and for
 * statements that may contradict an existing document. Plain word-sequence overlap, no model involved.
 */
class SimilarDocumentFinder
{
    private const SHINGLE = 4;

    /** How many published documents are compared at most (the most recently changed first). */
    private const MAX_COMPARED = 60;

    public function __construct(private readonly VersionTextReader $reader) {}

    /**
     * @return list<array{document_id: int, code: ?string, name: string, similarity: int, excerpt: string}> best first
     */
    public function find(Document $document, string $text, ?int $threshold = null, int $limit = 3): array
    {
        $threshold ??= (int) config('ai.documents.similar_threshold');
        $mine = $this->shingles($text);
        if (count($mine) < 5) {
            return [];
        }

        $found = [];
        $candidates = DocumentVersion::query()
            ->where('status', DocumentVersionStatus::Approved)
            ->where('document_id', '!=', $document->id)
            ->latest('updated_at')->limit(self::MAX_COMPARED)->with('document')->get();

        foreach ($candidates as $version) {
            $other = $this->reader->read($version->document, $version);
            if ($other['state'] !== VersionTextReader::READY) {
                continue;
            }

            $theirs = $this->shingles($other['text']);
            $common = count(array_intersect_key($mine, $theirs));
            $union = count($mine) + count($theirs) - $common;
            $similarity = $union > 0 ? (int) round(100 * $common / $union) : 0;

            if ($similarity >= $threshold) {
                $found[] = [
                    'document_id' => $version->document_id,
                    'code' => $version->document->code,
                    'name' => $version->document->name,
                    'similarity' => $similarity,
                    'excerpt' => mb_substr(trim(preg_replace('/\s+/u', ' ', $other['text'])), 0, 1200),
                ];
            }
        }

        usort($found, fn ($a, $b) => $b['similarity'] <=> $a['similarity']);

        return array_slice($found, 0, $limit);
    }

    /** @return array<string, true> */
    private function shingles(string $text): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $shingles = [];
        for ($i = 0, $n = count($words) - self::SHINGLE + 1; $i < $n; $i++) {
            $shingles[implode(' ', array_slice($words, $i, self::SHINGLE))] = true;
        }

        return $shingles;
    }
}

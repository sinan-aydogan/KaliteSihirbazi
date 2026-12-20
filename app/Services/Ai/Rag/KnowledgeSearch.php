<?php

namespace App\Services\Ai\Rag;

use App\Models\AiAgent;
use App\Models\AiAgentDocument;
use App\Models\AiAgentDocumentChunk;
use App\Models\User;
use App\Services\Ai\PersonalDataMasker;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Finds the passages of an agent's documents that fit a question. Only documents the person may see take part.
 * By meaning when the agent has an embedding service and the passages were embedded with it; otherwise (or when the
 * service cannot be reached) by keywords. A question that carries personal data is masked first, and is never
 * sent to an embedding service outside the organization when the agent is meant to stay inside.
 */
class KnowledgeSearch
{
    /** Cosine similarity under which a passage is not related enough to be used, for a model whose scale is not known. */
    public const MIN_SIMILARITY = 0.3;

    /**
     * Models whose cosine scale was measured, by a part of the model's name. A model's scores are not comparable with another's:
     * bge-m3 gave 0.53-0.76 for the right passage of a question, 0.32-0.43 for an unrelated question and 0.41 on average for the
     * wrong passage of a related one (Turkish procedure texts, built-in Q4 model), so 0.45 keeps the right ones and drops the
     * unrelated; with 0.3 every passage was "related".
     */
    public const MODEL_MIN_SIMILARITY = ['bge-m3' => 0.45];

    public static function minSimilarity(string $model): float
    {
        foreach (self::MODEL_MIN_SIMILARITY as $part => $min) {
            if (str_contains(mb_strtolower($model), $part)) {
                return $min;
            }
        }

        return self::MIN_SIMILARITY;
    }

    /** The longest text of passages handed to the model, in characters. */
    public const MAX_CHARS = 5000;

    public function __construct(private readonly Embedder $embedder) {}

    /**
     * @return array{passages: list<array{n: int, document_id: int, title: string, heading: ?string, content: string, score: float}>, mode: string}
     */
    public function retrieve(AiAgent $agent, ?User $user, string $query): array
    {
        $documents = $agent->documents()->where('status', AiAgentDocument::READY)->get()->filter(fn (AiAgentDocument $d) => $d->isVisibleTo($user));

        if ($documents->isEmpty()) {
            return ['passages' => [], 'mode' => 'none'];
        }

        if ($agent->masksPersonalData()) {
            $query = app(PersonalDataMasker::class)->mask($query, $agent->maskRules());
        }

        $query = mb_substr(trim($query), 0, 2000);
        $chunks = AiAgentDocumentChunk::whereIn('ai_agent_document_id', $documents->pluck('id'))->get();
        $limit = $agent->ragSettings()['top_k'];

        [$ranked, $mode] = $this->bySimilarity($agent, $chunks, $query) ?? [$this->byKeywords($chunks, $query), 'keyword'];

        $titles = $documents->pluck('title', 'id');
        $passages = [];
        $chars = 0;

        foreach ($ranked->take($limit) as $row) {
            $chars += mb_strlen($row['chunk']->content);

            if ($passages !== [] && $chars > self::MAX_CHARS) {
                break;
            }

            $passages[] = [
                'n' => count($passages) + 1,
                'document_id' => $row['chunk']->ai_agent_document_id,
                'title' => $titles[$row['chunk']->ai_agent_document_id] ?? '-',
                'heading' => $row['chunk']->heading,
                'content' => mb_substr($row['chunk']->content, 0, self::MAX_CHARS),
                'score' => round($row['score'], 3),
            ];
        }

        return ['passages' => $passages, 'mode' => $passages === [] ? 'none' : $mode];
    }

    /** @return array{0: Collection<int, array{chunk: AiAgentDocumentChunk, score: float}>, 1: string}|null null = not possible, search by keywords */
    private function bySimilarity(AiAgent $agent, Collection $chunks, string $query): ?array
    {
        $target = $this->embedder->target($agent);

        if (! $target || $query === '') {
            return null;
        }

        // an agent that has to stay inside the organization does not send what it was asked to an outside service
        if (($agent->handlesPersonalData() || $agent->restrictsToLocal()) && ! $target['builtin'] && ! $target['provider']->runsLocally()) {
            return null;
        }

        $embedded = $chunks->filter(fn (AiAgentDocumentChunk $c) => $c->embedding_key === $target['key'] && is_array($c->embedding));

        if ($embedded->isEmpty()) {
            return null;
        }

        try {
            $vector = $this->embedder->embed($target['provider'], $target['model'], [$query])[0] ?? null;
        } catch (Throwable $e) {
            Log::warning('Embedding a question failed; searching by keywords.', ['agent' => $agent->id, 'error' => $e->getMessage()]);

            return null;
        }

        if (! $vector) {
            return null;
        }

        $min = self::minSimilarity($target['model']);
        $ranked = $embedded
            ->map(fn (AiAgentDocumentChunk $c) => ['chunk' => $c, 'score' => self::cosine($vector, $c->embedding)])
            ->filter(fn (array $row) => $row['score'] >= $min)
            ->sortByDesc('score')->values();

        return [$ranked, 'semantic'];
    }

    /** @return Collection<int, array{chunk: AiAgentDocumentChunk, score: float}> */
    private function byKeywords(Collection $chunks, string $query): Collection
    {
        $terms = array_values(array_unique(self::terms($query)));

        if ($terms === []) {
            return collect();
        }

        $tokens = $chunks->map(fn (AiAgentDocumentChunk $c) => array_count_values(self::terms(($c->heading ? $c->heading.' ' : '').$c->content)));
        $total = max(1, $chunks->count());

        $idf = [];
        foreach ($terms as $term) {
            $with = $tokens->filter(fn (array $counts) => isset($counts[$term]))->count();
            $idf[$term] = log(1 + $total / (1 + $with));
        }

        return $chunks->map(function (AiAgentDocumentChunk $c, int $i) use ($tokens, $terms, $idf) {
            $score = 0.0;

            foreach ($terms as $term) {
                if ($count = $tokens[$i][$term] ?? 0) {
                    $score += (1 + log($count)) * $idf[$term];
                }
            }

            return ['chunk' => $c, 'score' => $score / max(1, count($terms))];
        })->filter(fn (array $row) => $row['score'] > 0)->sortByDesc('score')->values();
    }

    /**
     * Lower-cased words of three letters or more, cut to their first six letters: Turkish adds suffixes to a word's end,
     * so "kalibrasyonu" and "kalibrasyon" meet at "kalibr". Crude, but good enough to find a passage by its topic.
     *
     * @return list<string>
     */
    public static function terms(string $text): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower(str_replace(['İ', 'I'], ['i', 'ı'], $text)), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_filter(array_map(fn (string $w) => mb_substr($w, 0, 6), $words), fn (string $w) => mb_strlen($w) >= 3));
    }

    /** @param  list<float>  $a @param  list<float>  $b */
    public static function cosine(array $a, array $b): float
    {
        $dot = $normA = $normB = 0.0;

        foreach ($a as $i => $value) {
            $other = $b[$i] ?? 0.0;
            $dot += $value * $other;
            $normA += $value * $value;
            $normB += $other * $other;
        }

        return $normA > 0 && $normB > 0 ? $dot / (sqrt($normA) * sqrt($normB)) : 0.0;
    }
}

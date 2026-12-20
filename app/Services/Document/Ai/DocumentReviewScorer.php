<?php

namespace App\Services\Document\Ai;

use App\Enums\Document\DocumentVersionStatus;
use App\Models\AiAgent;
use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentScorecard;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use App\Services\Ai\AiErrorMessage;
use App\Services\Ai\AiSuggestionService;
use Throwable;

/**
 * Has the review agent score one document version against a criteria set and keeps the result as a scorecard.
 * The agent only gives each criterion a score and a note; the total and pass/fail come from CriteriaScorer.
 * A run that cannot be completed (no agent, nothing to read, service down) is kept as a "failed" scorecard
 * with the reason, so the person sees why there is no score instead of nothing.
 */
class DocumentReviewScorer
{
    public const MODULE_KEY = 'document_review';

    public function __construct(
        private readonly AiSuggestionService $ai,
        private readonly VersionTextReader $reader,
        private readonly CriteriaScorer $scorer,
        private readonly TextDiff $diff,
        private readonly SimilarDocumentFinder $similar,
        private readonly SemanticDocumentFinder $semantic,
    ) {}

    /** The criteria set to use for a version: the given one, else the first active set that applies to its type. */
    public function setFor(DocumentVersion $version): ?DocumentCriteriaSet
    {
        return DocumentCriteriaSet::for($version->document->document_type_id)->whereHas('criteria')->with('criteria')->first();
    }

    public function score(DocumentVersion $version, ?User $requestedBy, ?DocumentCriteriaSet $set = null): DocumentScorecard
    {
        $document = $version->document;
        $set ??= $this->setFor($version);
        $set?->loadMissing('criteria');

        $card = DocumentScorecard::create([
            'document_version_id' => $version->id,
            'document_criteria_set_id' => $set?->id,
            'set_version' => $set?->version,
            'pass_score' => $set?->pass_score,
            'criteria' => $set?->snapshot(),
            'status' => DocumentScorecard::PENDING,
            'requested_by' => $requestedBy?->id,
        ]);

        $agent = AiAgent::activeFor(self::MODULE_KEY)?->load('provider');

        if (! $set || $set->criteria->isEmpty()) {
            return $this->fail($card, 'Bu doküman tipi için etkin bir kalite kriter seti tanımlı değil.');
        }
        if (! $agent || ! $agent->provider) {
            return $this->fail($card, 'Doküman Revizyon Onay Ajanı tanımlı değil veya bir AI servisi atanmamış (Ayarlar > AI Ajanları).');
        }
        if (! $requestedBy) {
            return $this->fail($card, 'Puanlamayı isteyen kullanıcı bulunamadı.');
        }

        $read = $this->reader->read($document, $version);
        if ($read['state'] !== VersionTextReader::READY) {
            return $this->fail($card, $read['state'] === VersionTextReader::NO_FILE
                ? 'Bu revizyonda okunacak bir dosya yok.'
                : 'Dosyadan metin okunamadı (taranmış PDF veya görsel olabilir); metin tabanlı PDF, DOCX veya TXT yükleyin.');
        }

        $max = (int) config('ai.documents.max_characters');
        $text = $read['text'];
        $truncated = $read['truncated'] || mb_strlen($text) > $max;

        $previous = $this->previousVersion($version);
        $changes = null;
        $changePercent = null;
        if ($previous) {
            $before = $this->reader->read($document, $previous);
            if ($before['state'] === VersionTextReader::READY) {
                $ops = $this->diff->compare($before['text'], $text);
                $counts = $this->diff->counts($ops);
                $old = $counts['removed'] + $counts['changed'] + $counts['unchanged'];
                $changePercent = $old > 0 ? (int) min(100, round(100 * ($counts['added'] + $counts['removed'] + $counts['changed']) / $old)) : 100;
                $changes = $this->diff->describe($ops, 6000);
            }
        }

        // by wording always; by meaning too when there is an embedding service (the better of the two counts)
        $similar = $this->mergeSimilar($this->similar->find($document, $text), $this->semantic->find($document, $text, $agent));

        // the agent's answer comes as one score and one note per criterion, plus findings and a summary
        $fields = [];
        foreach ($set->criteria as $criterion) {
            $fields[] = ['key' => "k{$criterion->id}", 'label' => $criterion->name.' — puan', 'type' => 'number', 'required' => true, 'description' => '0-100 arası tam sayı', 'options' => []];
            $fields[] = ['key' => "k{$criterion->id}_note", 'label' => $criterion->name.' — gerekçe', 'type' => 'text', 'required' => false, 'description' => 'en fazla 2 cümle', 'options' => []];
        }
        $fields[] = ['key' => 'critical_findings', 'label' => 'Kritik bulgular', 'type' => 'list', 'required' => true, 'description' => 'Yalnızca ciddi sorunlar; yoksa boş dizi', 'options' => []];
        $fields[] = ['key' => 'summary', 'label' => 'Özet', 'type' => 'text', 'required' => true, 'description' => 'Genel değerlendirme, en fazla 3 cümle', 'options' => []];
        $agent->output_schema = $fields;

        $context = $this->context($version, $set, mb_substr($text, 0, $max), $truncated, $changes, $similar);

        try {
            $suggestion = $this->ai->suggest($agent, $version, $requestedBy, $context, null, [], ['document_version_id' => $version->id, 'criteria_set_version' => $set->version]);
        } catch (Throwable $e) {
            return $this->fail($card, AiErrorMessage::friendly($e), $agent);
        }

        $answers = collect($suggestion->structured_output ?? [])->mapWithKeys(fn ($entry) => [$entry['key'] => $entry['value']]);
        $scores = [];
        $detail = [];
        foreach ($set->criteria as $criterion) {
            $scores[$criterion->id] = $answers["k{$criterion->id}"] ?? null;
            $detail[$criterion->id] = trim((string) ($answers["k{$criterion->id}_note"] ?? ''));
        }

        $result = $this->scorer->calculate($set->snapshot(), $scores, $set->pass_score);
        $items = array_map(fn ($item) => $item + ['note' => $detail[$item['criterion_id']] ?? ''], $result['items']);
        $findings = array_values(array_filter(array_map(fn ($f) => trim((string) $f), (array) ($answers['critical_findings'] ?? []))));

        $card->update([
            'scores' => $items,
            'total_score' => $result['total'],
            'passed' => $result['passed'],
            'failed_mandatory' => $result['failed_mandatory'],
            'critical_findings' => $findings,
            'summary' => trim((string) ($answers['summary'] ?? '')) ?: null,
            'text_truncated' => $truncated,
            'change_percent' => $changePercent,
            'similar_documents' => array_map(fn ($s) => collect($s)->except(['excerpt', 'pairs'])->all(), $similar),
            'status' => DocumentScorecard::SCORED,
            'ai_agent_id' => $agent->id,
            'ai_agent_suggestion_id' => $suggestion->id,
            'provider' => $suggestion->meta['provider'] ?? $agent->provider->name,
            'model' => $suggestion->meta['model'] ?? null,
        ]);

        return $card->fresh();
    }

    /** The newest earlier revision that was in force (approved, or replaced by a later one). */
    public function previousVersion(DocumentVersion $version): ?DocumentVersion
    {
        return $version->document->versions()
            ->where('version', '<', $version->version)
            ->whereIn('status', [DocumentVersionStatus::Approved, DocumentVersionStatus::Obsolete])
            ->orderByDesc('version')->first();
    }

    /** @param  list<array<string, mixed>>  $similar */
    private function context(DocumentVersion $version, DocumentCriteriaSet $set, string $text, bool $truncated, ?string $changes, array $similar): string
    {
        $document = $version->document;
        $lines = [
            'DOKÜMAN: '.($document->code ? "{$document->code} — " : '').$document->name,
            'TÜR: '.($document->documentType?->name ?? '—'),
            "REVİZYON: {$version->version}".($version->version > 1 ? '' : ' (ilk sürüm)'),
        ];
        if ($version->revision_reason) {
            $lines[] = 'REVİZYON NEDENİ: '.$version->revision_reason;
        }
        if ($version->revision_detail) {
            $lines[] = 'REVİZYON AÇIKLAMASI: '.$version->revision_detail;
        }

        $lines[] = '';
        $lines[] = 'DEĞERLENDİRME KRİTERLERİ (her biri için "k<id>" alanına puan ver):';
        foreach ($set->criteria as $c) {
            $lines[] = "- k{$c->id} · {$c->name} (ağırlık {$c->weight}".($c->is_mandatory ? ', zorunlu' : '').')'.($c->description ? ": {$c->description}" : '');
        }

        if ($changes !== null) {
            $lines[] = '';
            $lines[] = 'ÖNCEKİ ONAYLI SÜRÜME GÖRE DEĞİŞİKLİKLER:';
            $lines[] = $changes;
        }

        if ($similar !== []) {
            $lines[] = '';
            $lines[] = 'BENZER MEVCUT DOKÜMANLAR (çelişki veya mükerrerlik varsa kritik bulgu olarak bildir):';
            foreach ($similar as $i => $s) {
                $lines[] = "- {$s['code']} {$s['name']} (%{$s['similarity']} benzer)";
            }
            if (($similar[0]['excerpt'] ?? '') !== '') {
                $lines[] = 'En benzerinin metninden bölüm: '.$similar[0]['excerpt'];
            }

            $pairs = collect($similar)->flatMap(fn ($s) => collect($s['pairs'] ?? [])->map(fn ($p) => $p + ['document' => trim("{$s['code']} {$s['name']}")]))
                ->sortByDesc('score')->take(3);
            if ($pairs->isNotEmpty()) {
                $lines[] = '';
                $lines[] = 'ANLAMCA YAKIN BÖLÜMLER (aynı konuyu anlatıyorlar; birbirleriyle çelişen bir bilgi — farklı süre, farklı sorumlu, farklı yöntem — varsa kritik bulgu olarak yaz):';
                foreach ($pairs as $i => $pair) {
                    $lines[] = 'Bu doküman: '.preg_replace('/\s+/u', ' ', $pair['mine']);
                    $lines[] = "{$pair['document']}: ".preg_replace('/\s+/u', ' ', $pair['theirs']);
                    $lines[] = '';
                }
            }
        }

        $lines[] = '';
        $lines[] = 'DOKÜMAN METNİ'.($truncated ? ' (uzun olduğu için yalnızca başı gösteriliyor)' : '').':';
        $lines[] = $text;

        return implode("\n", $lines);
    }

    /**
     * One list from the word-overlap and the by-meaning results: a document found by both keeps the higher similarity (and says which
     * measure gave it); the passage pairs only the by-meaning search has are kept for the prompt.
     *
     * @param  list<array<string, mixed>>  $lexical
     * @param  ?list<array<string, mixed>>  $semantic
     * @return list<array<string, mixed>>
     */
    private function mergeSimilar(array $lexical, ?array $semantic): array
    {
        $merged = [];
        foreach ($lexical as $entry) {
            $merged[$entry['document_id']] = $entry + ['method' => 'lexical', 'pairs' => []];
        }

        foreach ($semantic ?? [] as $entry) {
            $existing = $merged[$entry['document_id']] ?? null;
            if ($existing === null) {
                $merged[$entry['document_id']] = $entry;
            } else {
                $merged[$entry['document_id']] = [
                    'similarity' => max($existing['similarity'], $entry['similarity']),
                    'method' => $entry['similarity'] > $existing['similarity'] ? 'semantic' : 'lexical',
                    'pairs' => $entry['pairs'],
                ] + $existing;
            }
        }

        $list = array_values($merged);
        usort($list, fn ($a, $b) => $b['similarity'] <=> $a['similarity']);

        return array_slice($list, 0, 3);
    }

    private function fail(DocumentScorecard $card, string $reason, ?AiAgent $agent = null): DocumentScorecard
    {
        $card->update(['status' => DocumentScorecard::FAILED, 'error' => $reason, 'ai_agent_id' => $agent?->id]);

        return $card->fresh();
    }
}

<?php

namespace App\Services\Document\Ai;

use App\Enums\Document\DocumentVersionStatus;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentVersion;
use RuntimeException;

/**
 * What the document agents are told for each task: drafting a new document, correcting one on instruction, answering a
 * question about it, translating it and explaining what changed. Each method returns the text for the model; the agent
 * itself (its rules and manner) lives in its instructions, set in the agent screen.
 */
class DocumentAgentTasks
{
    /** How many approved documents of the type are shown to the drafting agent as examples. */
    private const EXAMPLES = 2;

    private const EXAMPLE_CHARACTERS = 3000;

    public function __construct(
        private readonly VersionTextReader $reader,
        private readonly RelevantExcerpt $excerpt,
        private readonly TextDiff $diff,
        private readonly TextSections $sections,
    ) {}

    /** @return array{context: string, examples: list<string>} */
    public function draft(DocumentType $type, string $name, string $brief): array
    {
        $examples = $this->examplesFor($type, $name.' '.$brief);

        $lines = [
            'GÖREV: Aşağıdaki bilgilerden yeni bir doküman taslağı yaz.',
            "DOKÜMAN ADI: {$name}",
            "DOKÜMAN TÜRÜ: {$type->name}",
            '',
            'AMAÇ VE ANA NOKTALAR (yazan kişinin notları):',
            $brief,
        ];
        foreach ($examples as $i => $example) {
            $lines[] = '';
            $lines[] = 'KURUM ÖRNEĞİ '.($i + 1).' (aynı türde onaylı doküman: '.$example['name'].') — yalnızca yapı ve üslup için:';
            $lines[] = $example['text'];
        }

        return ['context' => implode("\n", $lines), 'examples' => array_map(fn ($e) => $e['name'], $examples)];
    }

    /** @return array{context: string, truncated: bool} */
    public function revise(Document $document, DocumentVersion $version, string $instruction): array
    {
        $text = $this->textOf($document, $version);
        $max = (int) config('ai.documents.max_characters');
        $shown = $this->excerpt->pick($text, $instruction, $max);

        return [
            'context' => implode("\n", [
                'GÖREV: Aşağıdaki talimatı yerine getirmek için dokümanda yapılacak değişiklikleri listele.',
                'DOKÜMAN: '.$document->name,
                "TALİMAT: {$instruction}",
                '',
                'DOKÜMAN METNİ'.($shown !== trim($text) ? ' (uzun olduğu için talimatla ilgili bölümler gösteriliyor)' : '').':',
                $shown,
            ]),
            'truncated' => $shown !== trim($text),
        ];
    }

    /** @return array{context: string, truncated: bool} */
    public function ask(Document $document, DocumentVersion $version, string $question): array
    {
        $text = $this->textOf($document, $version);
        $shown = $this->excerpt->pick($text, $question, (int) config('ai.documents.max_characters'));

        return [
            'context' => implode("\n", [
                'GÖREV: Soruyu yalnızca aşağıdaki doküman metnine dayanarak yanıtla.',
                'DOKÜMAN: '.$document->name.' (revizyon '.$version->version.')',
                "SORU: {$question}",
                '',
                'DOKÜMAN METNİ'.($shown !== trim($text) ? ' (uzun olduğu için soruyla ilgili bölümler gösteriliyor)' : '').':',
                $shown,
            ]),
            'truncated' => $shown !== trim($text),
        ];
    }

    /**
     * The text split for translation: each piece is translated by one request.
     *
     * @return array{pieces: list<string>, truncated: bool}
     */
    public function translationPieces(Document $document, DocumentVersion $version): array
    {
        $pieces = $this->sections->split($this->textOf($document, $version), (int) config('ai.documents.max_characters') / 2);
        $limit = 8;

        return ['pieces' => array_slice($pieces, 0, $limit), 'truncated' => count($pieces) > $limit];
    }

    public function translate(string $piece, string $language): string
    {
        $target = $language === 'en' ? 'İngilizce' : 'Türkçe';

        return "GÖREV: Aşağıdaki doküman metnini {$target} diline çevir. Yalnızca çeviriyi yaz.\n\nMETİN:\n{$piece}";
    }

    /** @return array{context: string}|null null when there is no earlier revision to compare with */
    public function changeSummary(Document $document, DocumentVersion $version): ?array
    {
        $previous = $document->versions()->where('version', '<', $version->version)->whereIn('status', [DocumentVersionStatus::Approved, DocumentVersionStatus::Obsolete])->orderByDesc('version')->first();
        if (! $previous) {
            return null;
        }

        $ops = $this->diff->compare($this->textOf($document, $previous), $this->textOf($document, $version));
        if ($this->diff->counts($ops)['unchanged'] === count($ops)) {
            return null;
        }

        return ['context' => implode("\n", [
            'GÖREV: Aşağıdaki değişiklikleri, dokümanı kullanan sahadaki çalışanlar için sade bir dille özetle (madde madde; ne eklendi, ne çıkarıldı, ne değişti ve ne anlama geliyor).',
            'DOKÜMAN: '.$document->name.' — revizyon '.$previous->version.' → '.$version->version,
            $version->revision_reason ? 'REVİZYON NEDENİ: '.$version->revision_reason : '',
            '',
            'DEĞİŞİKLİKLER:',
            $this->diff->describe($ops, (int) config('ai.documents.max_characters')),
        ])];
    }

    /** The text of a revision, or an error a person can act on. */
    public function textOf(Document $document, DocumentVersion $version): string
    {
        $read = $this->reader->read($document, $version);

        return match ($read['state']) {
            VersionTextReader::READY => $read['text'],
            VersionTextReader::NO_FILE => throw new RuntimeException('Bu revizyonda okunacak bir dosya yok.'),
            default => throw new RuntimeException('Dosyadan metin okunamadı (taranmış PDF veya görsel olabilir); metin tabanlı PDF, DOCX veya TXT gerekir.'),
        };
    }

    /** @return list<array{name: string, text: string}> */
    private function examplesFor(DocumentType $type, string $query): array
    {
        $candidates = DocumentVersion::query()
            ->where('status', DocumentVersionStatus::Approved)
            ->whereHas('document', fn ($q) => $q->where('document_type_id', $type->id))
            ->with('document')->latest('published_at')->limit(15)->get();

        $scored = [];
        foreach ($candidates as $version) {
            $read = $this->reader->read($version->document, $version);
            if ($read['state'] !== VersionTextReader::READY) {
                continue;
            }
            $excerpt = $this->excerpt->pick($read['text'], $query, self::EXAMPLE_CHARACTERS);
            $scored[] = ['name' => ($version->document->code ? $version->document->code.' ' : '').$version->document->name, 'text' => $excerpt, 'rank' => $this->overlap($query, $version->document->name.' '.$read['text'])];
        }
        usort($scored, fn ($a, $b) => $b['rank'] <=> $a['rank']);

        return array_map(fn ($e) => ['name' => $e['name'], 'text' => $e['text']], array_slice($scored, 0, self::EXAMPLES));
    }

    private function overlap(string $query, string $text): int
    {
        $words = array_filter(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY) ?: [], fn ($w) => mb_strlen($w) >= 4);
        $haystack = mb_strtolower($text);
        $score = 0;
        foreach (array_unique($words) as $word) {
            $score += substr_count($haystack, $word) > 0 ? 1 : 0;
        }

        return $score;
    }
}

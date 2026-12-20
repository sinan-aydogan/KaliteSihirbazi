<?php

namespace App\Services\Document\Ai;

/**
 * Picks the parts of a long document that matter for a question or an instruction, so that a small model
 * can be shown them within its window. Plain word overlap; the result keeps the document's own order.
 */
class RelevantExcerpt
{
    public function __construct(private readonly TextSections $sections) {}

    public function pick(string $text, string $query, int $maxCharacters): string
    {
        $text = trim($text);
        if (mb_strlen($text) <= $maxCharacters) {
            return $text;
        }

        $words = $this->words($query);
        $sections = $this->sections->split($text, max(500, (int) ($maxCharacters / 4)));

        $ranked = [];
        foreach ($sections as $index => $section) {
            $have = $this->words($section);
            $ranked[$index] = count(array_intersect_key($words, $have)) * 1000 - $index;
        }
        arsort($ranked);

        $chosen = [];
        $used = 0;
        foreach (array_keys($ranked) as $index) {
            $length = mb_strlen($sections[$index]) + 2;
            if ($used + $length > $maxCharacters) {
                continue;
            }
            $chosen[] = $index;
            $used += $length;
        }
        sort($chosen);

        $result = '';
        $previous = null;
        foreach ($chosen as $index) {
            $result .= ($previous !== null && $index !== $previous + 1 ? "\n[…]\n" : ($result === '' ? '' : "\n")).$sections[$index];
            $previous = $index;
        }

        return $result;
    }

    /** @return array<string, true> words of 4+ letters, lower-cased (short words are mostly noise) */
    private function words(string $text): array
    {
        $found = [];
        foreach (preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
            if (mb_strlen($word) >= 4) {
                $found[$word] = true;
            }
        }

        return $found;
    }
}

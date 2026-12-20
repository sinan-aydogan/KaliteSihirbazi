<?php

namespace App\Services\Document\Ai;

/**
 * Cuts a long document text into pieces that fit a model's context window, at paragraph boundaries
 * (a piece starts at a heading when it can), so that small local models can read a document part by part.
 */
class TextSections
{
    /** @return list<string> */
    public function split(string $text, int $maxCharacters): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }
        if (mb_strlen($text) <= $maxCharacters) {
            return [$text];
        }

        $sections = [];
        $current = '';
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            foreach ($this->pieces($line, $maxCharacters) as $piece) {
                $candidate = $current === '' ? $piece : "{$current}\n{$piece}";
                if (mb_strlen($candidate) > $maxCharacters || ($current !== '' && $this->isHeading($piece) && mb_strlen($current) > $maxCharacters * 0.5)) {
                    $sections[] = $current;
                    $current = $piece;
                } else {
                    $current = $candidate;
                }
            }
        }

        return $current === '' ? $sections : [...$sections, $current];
    }

    /** A numbered title ("3.2 Kayıtlar"), a markdown heading or a short line written in capitals. */
    public function isHeading(string $line): bool
    {
        $line = trim($line);

        return $line !== '' && mb_strlen($line) <= 90 && (
            preg_match('/^(#{1,6}\s|\d+(\.\d+)*[.)]?\s+\p{Lu})/u', $line) === 1
            || (preg_match('/\p{Ll}/u', $line) !== 1 && preg_match('/\p{Lu}{3}/u', $line) === 1)
        );
    }

    /** @return list<string> */
    private function pieces(string $line, int $maxCharacters): array
    {
        return mb_strlen($line) <= $maxCharacters ? [$line] : mb_str_split($line, $maxCharacters);
    }
}

<?php

namespace App\Services\Ai\Rag;

/**
 * Cuts a document into passages of about TARGET characters along its paragraphs, keeping the section heading
 * each passage sits under (a markdown "#" line, a numbered line like "4.2 Kalibrasyon" or a short line in capitals)
 * and a little overlap between neighbours so a sentence on a boundary is found from either side.
 */
class Chunker
{
    public const TARGET = 900;

    public const OVERLAP = 120;

    /** @return list<array{heading: ?string, content: string}> */
    public function split(string $text): array
    {
        $heading = null;
        $chunks = [];
        $buffer = '';
        $bufferHeading = null;

        $flush = function () use (&$chunks, &$buffer, &$bufferHeading) {
            $content = trim($buffer);

            if ($content !== '') {
                $chunks[] = ['heading' => $bufferHeading, 'content' => $content];
            }

            // the tail of the passage opens the next one
            $buffer = $content !== '' && mb_strlen($content) > self::OVERLAP ? $this->tail($content) : '';
        };

        foreach (preg_split("/\n{2,}|\n(?=#)/", trim($text)) ?: [] as $paragraph) {
            $paragraph = trim($paragraph);

            if ($paragraph === '') {
                continue;
            }

            if ($found = $this->headingOf($paragraph)) {
                $heading = $found['title'];
                $paragraph = $found['rest'];
                // a new section starts a new passage
                if (trim($buffer) !== '' && $bufferHeading !== $heading) {
                    $flush();
                    $buffer = '';
                }
                if ($paragraph === '') {
                    continue;
                }
            }

            foreach ($this->pieces($paragraph) as $piece) {
                if ($buffer !== '' && mb_strlen($buffer) + mb_strlen($piece) + 2 > self::TARGET) {
                    $flush();
                }

                $bufferHeading = $buffer === '' ? $heading : $bufferHeading;
                $buffer .= ($buffer === '' ? '' : "\n\n").$piece;
            }
        }

        $content = trim($buffer);
        if ($content !== '' && (! $chunks || $content !== end($chunks)['content']) && ! $this->onlyOverlap($content, $chunks)) {
            $chunks[] = ['heading' => $bufferHeading, 'content' => $content];
        }

        return $chunks;
    }

    /** A paragraph longer than the target is cut at sentence ends. @return list<string> */
    private function pieces(string $paragraph): array
    {
        if (mb_strlen($paragraph) <= self::TARGET) {
            return [$paragraph];
        }

        $pieces = [];
        $current = '';

        foreach (preg_split('/(?<=[.!?;:])\s+/u', $paragraph) ?: [] as $sentence) {
            // a "sentence" with no end in sight is cut by length
            foreach (mb_str_split($sentence, self::TARGET) as $part) {
                if ($current !== '' && mb_strlen($current) + mb_strlen($part) + 1 > self::TARGET) {
                    $pieces[] = $current;
                    $current = '';
                }

                $current .= ($current === '' ? '' : ' ').$part;
            }
        }

        return $current === '' ? $pieces : [...$pieces, $current];
    }

    /** @return array{title: string, rest: string}|null */
    private function headingOf(string $paragraph): ?array
    {
        $lines = explode("\n", $paragraph, 2);
        $first = trim($lines[0]);

        if (preg_match('/^#{1,6}\s+(.+)$/u', $first, $m)) {
            return ['title' => trim($m[1]), 'rest' => trim($lines[1] ?? '')];
        }

        $short = mb_strlen($first) <= 80 && ! preg_match('/[.:;,]$/u', $first);

        if ($short && (preg_match('/^\d+(\.\d+)*[.)]?\s+\S/u', $first) || (mb_strtoupper($first) === $first && preg_match('/\p{L}{3,}/u', $first)))) {
            return ['title' => $first, 'rest' => trim($lines[1] ?? '')];
        }

        return null;
    }

    private function tail(string $content): string
    {
        $tail = mb_substr($content, -self::OVERLAP);
        $space = mb_strpos($tail, ' ');

        return $space === false ? $tail : mb_substr($tail, $space + 1);
    }

    /** Whether what is left in the buffer is only the overlap copied from the last passage. @param  list<array{heading: ?string, content: string}>  $chunks */
    private function onlyOverlap(string $content, array $chunks): bool
    {
        return $chunks !== [] && mb_strlen($content) <= self::OVERLAP && str_ends_with(end($chunks)['content'], $content);
    }
}

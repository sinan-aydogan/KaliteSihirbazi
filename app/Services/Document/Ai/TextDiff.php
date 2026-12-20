<?php

namespace App\Services\Document\Ai;

/**
 * Paragraph-level difference between two revisions of a document text: what was added, removed or changed.
 * Used both as the agent's input ("what changed since the approved revision") and for the side-by-side screen.
 */
class TextDiff
{
    /** Above this many paragraphs on either side the exact comparison is too slow, so the texts are compared as blocks. */
    private const MAX_PARAGRAPHS = 1500;

    /**
     * @return list<array{type: 'equal'|'added'|'removed'|'changed', old: ?string, new: ?string}>
     */
    public function compare(string $old, string $new): array
    {
        $a = $this->paragraphs($old);
        $b = $this->paragraphs($new);

        if (count($a) > self::MAX_PARAGRAPHS || count($b) > self::MAX_PARAGRAPHS) {
            return $old === $new ? [['type' => 'equal', 'old' => $old, 'new' => $new]] : [['type' => 'changed', 'old' => $old, 'new' => $new]];
        }

        $operations = [];
        foreach ($this->align($a, $b) as [$type, $text]) {
            $operations[] = ['type' => $type, 'old' => $type === 'added' ? null : $text, 'new' => $type === 'removed' ? null : $text];
        }

        return $this->mergeChanges($operations);
    }

    /**
     * @param  list<array{type: string, old: ?string, new: ?string}>  $operations
     * @return array{added: int, removed: int, changed: int, unchanged: int}
     */
    public function counts(array $operations): array
    {
        $counts = ['added' => 0, 'removed' => 0, 'changed' => 0, 'unchanged' => 0];
        foreach ($operations as $operation) {
            $counts[$operation['type'] === 'equal' ? 'unchanged' : $operation['type']]++;
        }

        return $counts;
    }

    /**
     * The changes only, as text for an agent: each with a little of the paragraph before it for orientation.
     *
     * @param  list<array{type: string, old: ?string, new: ?string}>  $operations
     */
    public function describe(array $operations, int $maxCharacters = 12000): string
    {
        $lines = [];
        $previous = null;
        foreach ($operations as $operation) {
            if ($operation['type'] === 'equal') {
                $previous = $operation['new'];

                continue;
            }
            if ($previous !== null) {
                $lines[] = '(önceki paragraf: '.mb_strimwidth((string) $previous, 0, 120, '…').')';
                $previous = null;
            }
            $lines[] = match ($operation['type']) {
                'added' => "+ EKLENDİ: {$operation['new']}",
                'removed' => "- SİLİNDİ: {$operation['old']}",
                default => "~ DEĞİŞTİ:\n  önce: {$operation['old']}\n  sonra: {$operation['new']}",
            };
        }

        $text = implode("\n", $lines);

        return mb_strlen($text) > $maxCharacters ? mb_substr($text, 0, $maxCharacters)."\n… (değişiklik listesi uzun olduğu için kısaltıldı)" : $text;
    }

    /** @return list<string> */
    private function paragraphs(string $text): array
    {
        $lines = preg_split('/\R/u', str_replace("\r", '', $text)) ?: [];

        return array_values(array_filter(array_map(fn (string $line) => trim((string) preg_replace('/[ \t]+/u', ' ', $line)), $lines), fn (string $line) => $line !== ''));
    }

    /**
     * Longest common subsequence of the paragraphs.
     *
     * @param  list<string>  $a
     * @param  list<string>  $b
     * @return list<array{0: 'equal'|'added'|'removed', 1: string}>
     */
    private function align(array $a, array $b): array
    {
        // Skip the shared head and tail first: most revisions touch only a few paragraphs
        $head = 0;
        while ($head < count($a) && $head < count($b) && $a[$head] === $b[$head]) {
            $head++;
        }
        $tail = 0;
        while ($tail < count($a) - $head && $tail < count($b) - $head && $a[count($a) - 1 - $tail] === $b[count($b) - 1 - $tail]) {
            $tail++;
        }

        $middleA = array_slice($a, $head, count($a) - $head - $tail);
        $middleB = array_slice($b, $head, count($b) - $head - $tail);
        [$n, $m] = [count($middleA), count($middleB)];

        $lengths = array_fill(0, $n + 1, array_fill(0, $m + 1, 0));
        for ($i = $n - 1; $i >= 0; $i--) {
            for ($j = $m - 1; $j >= 0; $j--) {
                $lengths[$i][$j] = $middleA[$i] === $middleB[$j] ? $lengths[$i + 1][$j + 1] + 1 : max($lengths[$i + 1][$j], $lengths[$i][$j + 1]);
            }
        }

        $result = array_map(fn (string $line) => ['equal', $line], array_slice($a, 0, $head));
        [$i, $j] = [0, 0];
        while ($i < $n && $j < $m) {
            if ($middleA[$i] === $middleB[$j]) {
                $result[] = ['equal', $middleA[$i]];
                $i++;
                $j++;
            } elseif ($lengths[$i + 1][$j] >= $lengths[$i][$j + 1]) {
                $result[] = ['removed', $middleA[$i++]];
            } else {
                $result[] = ['added', $middleB[$j++]];
            }
        }
        while ($i < $n) {
            $result[] = ['removed', $middleA[$i++]];
        }
        while ($j < $m) {
            $result[] = ['added', $middleB[$j++]];
        }

        return [...$result, ...array_map(fn (string $line) => ['equal', $line], array_slice($a, count($a) - $tail))];
    }

    /**
     * A run of removed paragraphs followed by added ones reads as paragraphs that were rewritten: pair them up.
     *
     * @param  list<array{type: string, old: ?string, new: ?string}>  $operations
     * @return list<array{type: 'equal'|'added'|'removed'|'changed', old: ?string, new: ?string}>
     */
    private function mergeChanges(array $operations): array
    {
        $merged = [];
        $count = count($operations);
        for ($i = 0; $i < $count; $i++) {
            if ($operations[$i]['type'] !== 'removed') {
                $merged[] = $operations[$i];

                continue;
            }

            $removed = [];
            while ($i < $count && $operations[$i]['type'] === 'removed') {
                $removed[] = $operations[$i++]['old'];
            }
            $added = [];
            while ($i < $count && $operations[$i]['type'] === 'added') {
                $added[] = $operations[$i++]['new'];
            }
            $i--;

            foreach (array_keys($removed) as $index) {
                $merged[] = isset($added[$index])
                    ? ['type' => 'changed', 'old' => $removed[$index], 'new' => $added[$index]]
                    : ['type' => 'removed', 'old' => $removed[$index], 'new' => null];
            }
            foreach (array_slice($added, count($removed)) as $line) {
                $merged[] = ['type' => 'added', 'old' => null, 'new' => $line];
            }
        }

        return $merged;
    }
}

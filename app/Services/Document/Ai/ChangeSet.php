<?php

namespace App\Services\Document\Ai;

/**
 * The corrections the revision agent proposes ("replace this wording with that"): read from its answer, checked against the
 * document text, and applied. A change is only accepted when the text to replace occurs in the document exactly once, so
 * the system never guesses where an edit belongs; the rest is shown to the person with the reason it cannot be applied.
 */
class ChangeSet
{
    public const OK = 'ok';

    public const NOT_FOUND = 'not_found';

    public const AMBIGUOUS = 'ambiguous';

    public const INVALID = 'invalid';

    /** At most this many changes are read from one answer. */
    public const MAX_CHANGES = 40;

    /** @return array{changes: list<array{find: string, replace: string, reason: string}>, notes: string, readable: bool} */
    public function parse(string $answer): array
    {
        $data = $this->decode($answer);
        if ($data === null) {
            return ['changes' => [], 'notes' => '', 'readable' => false];
        }

        $changes = [];
        foreach ((array) ($data['changes'] ?? []) as $change) {
            if (! is_array($change)) {
                continue;
            }
            $changes[] = [
                'find' => (string) ($change['find'] ?? ''),
                'replace' => (string) ($change['replace'] ?? ''),
                'reason' => trim((string) ($change['reason'] ?? '')),
            ];
        }

        return ['changes' => array_slice($changes, 0, self::MAX_CHANGES), 'notes' => trim((string) ($data['notes'] ?? '')), 'readable' => true];
    }

    /**
     * The same changes with a status each, checked one after another on the text as it would be after the earlier ones.
     *
     * @param  list<array{find: string, replace: string, reason?: string}>  $changes
     * @return list<array{find: string, replace: string, reason: string, status: string}>
     */
    public function check(string $text, array $changes): array
    {
        $checked = [];
        foreach ($changes as $change) {
            $status = $this->statusOf($text, $change['find'], $change['replace']);
            $checked[] = ['find' => $change['find'], 'replace' => $change['replace'], 'reason' => (string) ($change['reason'] ?? ''), 'status' => $status];

            if ($status === self::OK) {
                $text = $this->replaceOnce($text, $change['find'], $change['replace']);
            }
        }

        return $checked;
    }

    /**
     * Applies the changes that are fine; the others are returned as skipped.
     *
     * @param  list<array{find: string, replace: string, reason?: string}>  $changes
     * @return array{text: string, applied: list<array<string, string>>, skipped: list<array<string, string>>}
     */
    public function apply(string $text, array $changes): array
    {
        $applied = [];
        $skipped = [];
        foreach ($changes as $change) {
            $status = $this->statusOf($text, $change['find'], $change['replace']);
            $entry = ['find' => $change['find'], 'replace' => $change['replace'], 'reason' => (string) ($change['reason'] ?? ''), 'status' => $status];
            if ($status === self::OK) {
                $text = $this->replaceOnce($text, $change['find'], $change['replace']);
                $applied[] = $entry;
            } else {
                $skipped[] = $entry;
            }
        }

        return ['text' => $text, 'applied' => $applied, 'skipped' => $skipped];
    }

    private function statusOf(string $text, string $find, string $replace): string
    {
        if (trim($find) === '' || $find === $replace) {
            return self::INVALID;
        }

        $count = preg_match_all($this->pattern($find), $text);

        return match (true) {
            $count === 0 || $count === false => self::NOT_FOUND,
            $count > 1 => self::AMBIGUOUS,
            default => self::OK,
        };
    }

    private function replaceOnce(string $text, string $find, string $replace): string
    {
        return preg_replace_callback($this->pattern($find), fn () => $replace, $text, 1) ?? $text;
    }

    /** Matches the text to replace however the line breaks and spaces of the file fall (a PDF breaks lines anywhere). */
    private function pattern(string $find): string
    {
        $parts = preg_split('/\s+/u', trim($find), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return '/'.implode('\s+', array_map(fn ($part) => preg_quote($part, '/'), $parts)).'/u';
    }

    /** @return ?array<string, mixed> */
    private function decode(string $text): ?array
    {
        $text = trim($text);
        if (preg_match('/```(?:json)?\s*(.*?)```/si', $text, $match)) {
            $text = trim($match[1]);
        }
        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start === false || $end === false || $end < $start) {
            return null;
        }
        $data = json_decode(substr($text, $start, $end - $start + 1), true);

        return is_array($data) && ! array_is_list($data) ? $data : null;
    }
}

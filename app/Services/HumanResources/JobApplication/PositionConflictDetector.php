<?php

namespace App\Services\HumanResources\JobApplication;

use App\Models\HumanResources\JobDescription\JobDescription;

/**
 * Finds what a candidate wrote that conflicts with how the position is
 * worked: "vardiyalı çalışamam" against a shift-work position, "seyahat
 * edemem" against a position with travel, and so on. The AI agent is told
 * about every conflict as a fact and the screen shows it too, so it does not
 * depend on a small model noticing a single sentence in a long text.
 *
 * Only text the candidate or HR wrote about the application is searched
 * (notes, custom fields), not the CV, whose "I have worked night shifts"
 * style sentences would be false alarms.
 */
class PositionConflictDetector
{
    /** @var array<string, list<string>> topic => words that name it (lower case, Turkish stems) */
    private const TOPICS = [
        'shift' => ['vardiya'],
        'night' => ['gece'],
        'weekend' => ['hafta sonu', 'haftasonu', 'cumartesi', 'pazar '],
        'overtime' => ['fazla mesai', 'mesai'],
        'travel' => ['seyahat', 'yolculuk', 'görev gezisi', 'şehir dışı', 'yurt dışı', 'yurtdışı'],
    ];

    /** Phrases that say the candidate cannot or will not. */
    private const REFUSAL = [
        'yapamam', 'yapamıyorum', 'çalışamam', 'çalışamıyorum', 'edemem', 'edemiyorum', 'gidemem', 'gidemiyorum',
        'istemiyorum', 'olmaz', 'uygun değilim', 'mümkün değil', 'kabul etmiyorum', 'kabul edemem', 'katılamam', 'kalamam',
        'yapmak istemem', 'çalışmak istemem', 'çalışmam', 'yapmam',
    ];

    /**
     * @param  list<string>  $texts  notes and custom-field values written about the application
     * @return list<array{topic: string, requirement: string, statement: string}>
     */
    public function detect(?JobDescription $description, array $texts): array
    {
        if (! $description) {
            return [];
        }

        $requirements = $this->requirementsOf($description);
        $conflicts = [];

        foreach ($texts as $text) {
            foreach (preg_split('/[.!?\n;]+/u', (string) $text) ?: [] as $sentence) {
                $sentence = trim($sentence);
                $lower = $this->lower($sentence).' ';
                if ($sentence === '' || ! $this->contains($lower, self::REFUSAL)) {
                    continue;
                }
                foreach (self::TOPICS as $topic => $words) {
                    if (isset($requirements[$topic]) && ! isset($conflicts[$topic]) && $this->contains($lower, $words)) {
                        $conflicts[$topic] = ['topic' => $topic, 'requirement' => $requirements[$topic], 'statement' => $sentence];
                    }
                }
            }
        }

        return array_values($conflicts);
    }

    /**
     * What the position demands, per topic.
     *
     * @return array<string, string>
     */
    private function requirementsOf(JobDescription $description): array
    {
        $hours = $this->lower(implode(' ', $this->strings($description->working_hours)));
        $required = [];

        if ($description->is_shift_work) {
            $required['shift'] = 'Pozisyon vardiyalı çalışma gerektiriyor'.(filled($description->shift_details) ? " ({$description->shift_details})" : '');
            $details = $this->lower((string) $description->shift_details.' '.$hours);
            if (str_contains($details, '24') || str_contains($details, 'gece') || str_contains($details, '00:00') || str_contains($details, '22:00')) {
                $required['night'] = 'Vardiya düzeni gece çalışmasını içeriyor';
            }
        }
        if (str_contains($hours, 'gece')) {
            $required['night'] ??= 'Çalışma saatleri gece çalışmasını içeriyor';
        }
        if (str_contains($hours, 'cumartesi') || str_contains($hours, 'pazar') || str_contains($hours, 'hafta sonu') || $description->is_shift_work) {
            $required['weekend'] = 'Pozisyonun çalışma düzeni hafta sonunu kapsayabilir';
        }
        if ($this->strings($description->overtime_status) !== []) {
            $required['overtime'] = 'Pozisyonda fazla mesai var: '.implode('; ', $this->strings($description->overtime_status));
        }
        $travel = collect((array) $description->travel_status)
            ->map(fn ($item) => is_array($item) ? ($item['reason'] ?? $item['name'] ?? null) : $item)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->all();
        if ($travel !== []) {
            $required['travel'] = 'Pozisyonda seyahat var: '.implode('; ', $travel);
        }

        return $required;
    }

    /** @return list<string> */
    private function strings(mixed $values): array
    {
        return array_values(array_filter(array_map(fn ($v) => is_scalar($v) ? trim((string) $v) : '', (array) $values)));
    }

    /** @param  list<string>  $needles */
    private function contains(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    /** Lower case that keeps Turkish dotted/dotless i apart ("İ" would otherwise become "i" + a combining dot). */
    private function lower(string $text): string
    {
        return mb_strtolower(strtr($text, ['İ' => 'i', 'I' => 'ı']));
    }
}

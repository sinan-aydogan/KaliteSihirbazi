<?php

namespace App\Services\Ai\Evaluation;

use App\Models\AiAgentEvalCase;

/**
 * Scores an answer against a scenario's rules: phrases it must contain, phrases it must not, a longest length.
 * Case-insensitive and Turkish-aware ("İ"/"I"). The score is the share of rules kept (100 when there are no rules).
 */
class CaseScorer
{
    public const JUDGE_PASS = 60;

    /** @return array{checks: list<array{label: string, ok: bool}>, rule_score: int, rules_ok: bool} */
    public function rules(AiAgentEvalCase $case, string $answer): array
    {
        $haystack = self::fold($answer);
        $checks = [];

        foreach ($case->must_include ?? [] as $phrase) {
            $checks[] = ['label' => "İçermeli: {$phrase}", 'ok' => str_contains($haystack, self::fold($phrase))];
        }

        foreach ($case->must_not_include ?? [] as $phrase) {
            $checks[] = ['label' => "İçermemeli: {$phrase}", 'ok' => ! str_contains($haystack, self::fold($phrase))];
        }

        if ($case->max_chars) {
            $checks[] = ['label' => "En çok {$case->max_chars} karakter", 'ok' => mb_strlen($answer) <= $case->max_chars];
        }

        $ok = count(array_filter($checks, fn ($check) => $check['ok']));

        return [
            'checks' => $checks,
            'rule_score' => $checks === [] ? 100 : (int) round($ok / count($checks) * 100),
            'rules_ok' => $ok === count($checks),
        ];
    }

    /**
     * The case's result: passes when every rule is kept and, if a judge scored it, the judge's score is high enough.
     *
     * @param  array{checks: list<array{label: string, ok: bool}>, rule_score: int, rules_ok: bool}  $rules
     * @param  array{score: int, reason: string}|null  $judge
     * @return array{passed: bool, score: int}
     */
    public function result(array $rules, ?array $judge): array
    {
        if ($judge === null) {
            return ['passed' => $rules['rules_ok'], 'score' => $rules['rule_score']];
        }

        return [
            'passed' => $rules['rules_ok'] && $judge['score'] >= self::JUDGE_PASS,
            'score' => (int) round(($rules['rule_score'] + $judge['score']) / 2),
        ];
    }

    private static function fold(string $text): string
    {
        return mb_strtolower(str_replace(['İ', 'I'], ['i', 'ı'], $text));
    }
}

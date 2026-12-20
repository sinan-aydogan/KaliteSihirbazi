<?php

namespace App\Services\Document\Ai;

use App\Models\Document\DocumentScorecard;
use App\Models\Document\DocumentVersion;

/** What the document screen is told about a version's AI review. */
class ScorecardPresenter
{
    /** A scorecard still "pending" after this long was lost with its worker. */
    private const STALE_MINUTES = 30;

    /** @return array<string, mixed>|null */
    public static function card(?DocumentScorecard $card): ?array
    {
        if (! $card) {
            return null;
        }

        $status = $card->status === DocumentScorecard::PENDING && $card->created_at->lt(now()->subMinutes(self::STALE_MINUTES)) ? DocumentScorecard::FAILED : $card->status;

        return [
            'id' => $card->id,
            'status' => $status,
            'error' => $status === DocumentScorecard::FAILED ? ($card->error ?: 'Değerlendirme tamamlanamadı (zaman aşımı).') : null,
            'total_score' => $card->total_score,
            'pass_score' => $card->pass_score,
            'passed' => $card->passed,
            'set_version' => $card->set_version,
            'summary' => $card->summary,
            'scores' => $card->scores ?? [],
            'critical_findings' => $card->critical_findings ?? [],
            'failed_mandatory' => $card->failed_mandatory ?? [],
            'text_truncated' => $card->text_truncated,
            'change_percent' => $card->change_percent,
            'similar_documents' => $card->similar_documents ?? [],
            'provider' => $card->provider,
            'model' => $card->model,
            'created_at' => $card->created_at?->toIso8601String(),
        ];
    }

    /** @return array<string, mixed> */
    public static function version(DocumentVersion $version): array
    {
        $meta = $version->ai_decision_meta ?? [];

        return [
            'scorecard' => self::card($version->scorecards()->first()),
            'decision' => $version->ai_decision,
            'decision_reasons' => $meta['reasons'] ?? [],
            'decision_checks' => $meta['checks'] ?? [],
            'rule_name' => $meta['rule_name'] ?? null,
            'decided_at' => $meta['at'] ?? null,
            'revoke_reason' => $meta['revoke_reason'] ?? null,
            'origin' => $version->ai_origin,
            'change_summary' => $version->ai_change_summary,
        ];
    }
}

<?php

namespace App\Services\Document\Ai;

use App\Enums\Document\DocumentActivityAction;
use App\Enums\Document\DocumentVersionStatus;
use App\Models\Document\DocumentActivityLog;
use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentScorecard;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use App\Services\Document\DocumentNotifier;
use App\Services\Document\DocumentWorkflowService;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * The AI part of a version's review: score it, apply the approval rule set's decision, and write down
 * what was decided and why on the version. Without an agent, criteria or rule set it does nothing harmful:
 * the version simply waits for the people, as it always did.
 */
class DocumentAiReview
{
    public const AGENT_NAME = 'Yapay Zeka Onay Ajanı';

    public function __construct(
        private readonly DocumentReviewScorer $scorer,
        private readonly ApprovalDecisionEngine $engine,
        private readonly DocumentWorkflowService $workflow,
        private readonly DocumentAiSettings $settings,
        private readonly DocumentNotifier $notifier,
    ) {}

    /** The rule set that applies to a version: its type's own first, then the general ones. */
    public function ruleFor(DocumentVersion $version): ?DocumentApprovalRule
    {
        return DocumentApprovalRule::for($version->document->document_type_id)->whereHas('criteriaSet', fn ($q) => $q->where('is_active', true))->with('criteriaSet.criteria')->first();
    }

    /** Whether submitting this version should start an AI review at all. */
    public function applies(DocumentVersion $version): bool
    {
        return $this->settings->scoringEnabled() && $this->scorer->setFor($version) !== null;
    }

    public function review(DocumentVersion $version, User $submitter): ?DocumentScorecard
    {
        $version->refresh();
        if (! $this->settings->scoringEnabled()) {
            return null;
        }

        $rule = $this->ruleFor($version);
        $card = $this->scorer->score($version, $submitter, $rule?->criteriaSet);

        // only a version waiting for review gets a decision; any other (a published one scored again, say) just gets its card
        if ($version->status !== DocumentVersionStatus::InReview) {
            return $card;
        }

        $decision = $this->engine->decide($version, $card, $rule);

        $meta = [
            'decision' => $decision['decision'],
            'reasons' => $decision['reasons'],
            'checks' => $decision['checks'],
            'scorecard_id' => $card->id,
            'rule_id' => $rule?->id,
            'rule_name' => $rule?->name,
            'total_score' => $card->total_score,
            'at' => now()->toIso8601String(),
        ];

        // someone may have acted on the version while the model was thinking: the decision is only applied to a version still in review
        try {
            DB::transaction(function () use ($version, $card, $decision, &$meta) {
                $fresh = DocumentVersion::lockForUpdate()->find($version->id);
                $stillOpen = $fresh && $fresh->status === DocumentVersionStatus::InReview;
                $aiMeta = ['ai' => true, 'scorecard_id' => $card->id, 'total_score' => $card->total_score];

                if ($stillOpen && $decision['decision'] === ApprovalDecisionEngine::AUTO_APPROVE) {
                    $replaced = $fresh->document->versions()->where('status', DocumentVersionStatus::Approved)->where('id', '!=', $fresh->id)->pluck('id')->all();
                    $note = self::AGENT_NAME." — puan {$card->total_score}: ".($card->summary ?: 'kural setinin tüm koşulları sağlandı.');
                    $this->workflow->review($fresh, null, true, $note, $aiMeta);
                    $this->workflow->approve($fresh, null, $aiMeta);
                    $fresh->update(['ai_decision' => 'auto_approved', 'ai_decision_meta' => $meta + ['replaced_version_ids' => $replaced]]);
                } elseif ($stillOpen && $decision['decision'] === ApprovalDecisionEngine::RETURN) {
                    $this->workflow->reject($fresh, null, self::AGENT_NAME.': '.implode(' ', $decision['reasons']), $aiMeta);
                    $fresh->update(['ai_decision' => 'auto_returned', 'ai_decision_meta' => $meta]);
                } elseif ($stillOpen) {
                    $fresh->update(['ai_decision' => $card->isScored() ? 'scored' : 'scoring_failed', 'ai_decision_meta' => $meta]);
                }
            });
        } catch (Throwable $e) {
            report($e);
            $version->update(['ai_decision' => 'scoring_failed', 'ai_decision_meta' => $meta + ['error' => 'Karar uygulanamadı.']]);
        }

        return $card;
    }

    /**
     * Takes back a version the system approved: it is withdrawn (rejected) and the revision it had replaced is in force again.
     * A person with approver authority does this when the system's decision turns out wrong.
     */
    public function revoke(DocumentVersion $version, User $actor, string $reason): DocumentVersion
    {
        if ($version->ai_decision !== 'auto_approved' || $version->status !== DocumentVersionStatus::Approved) {
            throw new \RuntimeException('Yalnızca sistemin onayladığı ve yürürlükte olan bir revizyon geri alınabilir.');
        }

        return DB::transaction(function () use ($version, $actor, $reason) {
            $meta = $version->ai_decision_meta ?? [];
            $restored = $version->document->versions()
                ->whereIn('id', $meta['replaced_version_ids'] ?? [])->where('status', DocumentVersionStatus::Obsolete)->get();

            $version->update([
                'status' => DocumentVersionStatus::Rejected,
                'ai_decision' => 'ai_revoked',
                'ai_decision_meta' => $meta + ['revoked_by' => $actor->id, 'revoked_at' => now()->toIso8601String(), 'revoke_reason' => $reason],
            ]);
            foreach ($restored as $previous) {
                $previous->update(['status' => DocumentVersionStatus::Approved, 'obsoleted_at' => null]);
            }
            $version->document->update(['publishing_status' => $restored->isNotEmpty() ? 'published' : 'draft']);

            DocumentActivityLog::record($version->document, DocumentActivityAction::AiApprovalRevoked, $actor, $version, [
                'reason' => $reason,
                'restored_version_ids' => $restored->pluck('id')->all(),
            ]);
            $this->notifier->revoked($version, $actor, $reason);

            return $version;
        });
    }
}

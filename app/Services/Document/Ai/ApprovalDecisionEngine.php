<?php

namespace App\Services\Document\Ai;

use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentScorecard;
use App\Models\Document\DocumentVersion;
use App\Services\ElectronicSignatureService;

/**
 * What to do with a scored version under an approval rule set. Pure rules, no model: every condition is a
 * check with a name and a result, so the person can see exactly why a version was or was not approved by
 * the system. Anything doubtful ends as "human": the normal review and approval by people.
 */
class ApprovalDecisionEngine
{
    public const AUTO_APPROVE = 'auto_approve';

    public const RETURN = 'return';

    public const HUMAN = 'human';

    /** Texts this much alike an existing document are treated as a likely duplicate and left to people. */
    public const DUPLICATE_SIMILARITY = 80;

    public function __construct(private readonly DocumentAiSettings $settings, private readonly ElectronicSignatureService $signatures) {}

    /** @return array{decision: string, checks: list<array{key: string, label: string, ok: bool, detail: string}>, reasons: list<string>} */
    public function decide(DocumentVersion $version, DocumentScorecard $card, ?DocumentApprovalRule $rule): array
    {
        if (! $rule) {
            return ['decision' => self::HUMAN, 'checks' => [], 'reasons' => ['Bu doküman için uygulanan bir otomatik onay kural seti yok.']];
        }

        $checks = $this->checks($version, $card, $rule);
        $failed = array_values(array_filter($checks, fn ($c) => ! $c['ok']));
        $reasons = array_map(fn ($c) => $c['label'].': '.$c['detail'], $failed);

        if (! $rule->autoApproves()) {
            return ['decision' => self::HUMAN, 'checks' => $checks, 'reasons' => ['Kural seti yalnızca öneri modunda: puan, inceleyen kişiye gösterilir.', ...$reasons]];
        }

        if ($failed === []) {
            return ['decision' => self::AUTO_APPROVE, 'checks' => $checks, 'reasons' => []];
        }

        // sent back only for a clear, fully read, low score while the switch is on: never for a technical failure
        $low = $rule->return_below !== null && $card->isScored() && ! $card->text_truncated && (float) $card->total_score < $rule->return_below
            && $this->settings->autoApprovalEnabled();
        if ($low) {
            return ['decision' => self::RETURN, 'checks' => $checks, 'reasons' => ["Toplam puan {$card->total_score}, kural setindeki iade sınırı ({$rule->return_below}) altında."]];
        }

        return ['decision' => self::HUMAN, 'checks' => $checks, 'reasons' => $reasons];
    }

    /** @return list<array{key: string, label: string, ok: bool, detail: string}> */
    private function checks(DocumentVersion $version, DocumentScorecard $card, DocumentApprovalRule $rule): array
    {
        $checks = [];
        $add = function (string $key, string $label, bool $ok, string $okDetail, string $failDetail) use (&$checks) {
            $checks[] = ['key' => $key, 'label' => $label, 'ok' => $ok, 'detail' => $ok ? $okDetail : $failDetail];
        };

        $add('switch', 'Otomatik onay anahtarı', $this->settings->autoApprovalEnabled(), 'açık', 'kapalı (acil durdurma veya henüz açılmamış)');
        $add('signature', 'Elektronik imza', ! $this->signatures->required('document'), 'doküman onaylarında zorunlu değil', 'doküman onaylarında elektronik imza zorunlu; sistem imza atamaz');
        $accountable = $version->document->documentType?->authoritiesOfRole(DocumentAuthorityRole::Approver)->exists() ?? false;
        $add('accountable', 'Sorumlu onaylayıcı', $accountable, 'tipin onaylayıcıları tanımlı (geri alabilirler)', 'bu doküman tipinde onaylayıcı yetkisi verilmiş kimse yok');
        $add('scored', 'Puanlama', $card->isScored(), 'tamamlandı', $card->error ?: 'puanlanamadı');

        if (! $card->isScored()) {
            return $checks;
        }

        $total = (float) $card->total_score;
        $add('score', 'Toplam puan', $total >= $rule->min_score, "{$total} ≥ {$rule->min_score}", "{$total} < {$rule->min_score}");

        $unscored = collect($card->scores ?? [])->filter(fn ($s) => $s['score'] === null)->count();
        $add('scored_all', 'Tüm kriterler puanlandı', $unscored === 0, 'evet', "{$unscored} kriter puanlanmadı");

        if ($rule->require_mandatory) {
            $failed = count($card->failed_mandatory ?? []);
            $add('mandatory', 'Zorunlu kriterler', $failed === 0, 'hepsi alt sınırın üzerinde', "{$failed} zorunlu kriter alt sınırın altında");
        }

        $critical = count($card->critical_findings ?? []);
        $add('critical', 'Kritik bulgu', $critical <= $rule->max_critical_findings, $critical.' (en çok '.$rule->max_critical_findings.')', "{$critical} kritik bulgu (en çok {$rule->max_critical_findings})");

        $add('complete', 'Metnin tamamı değerlendirildi', ! $card->text_truncated, 'evet', 'metin uzun olduğu için yalnızca başı değerlendirildi');

        $duplicate = collect($card->similar_documents ?? [])->firstWhere(fn ($s) => $s['similarity'] >= self::DUPLICATE_SIMILARITY);
        $add('duplicate', 'Mükerrer doküman', $duplicate === null, 'yok', $duplicate ? "\"{$duplicate['name']}\" ile %{$duplicate['similarity']} benzer" : '');

        if ($rule->only_revisions) {
            $hasPrevious = $version->version > 1 && $version->document->versions()->where('version', '<', $version->version)->whereIn('status', [DocumentVersionStatus::Approved, DocumentVersionStatus::Obsolete])->exists();
            $add('revision', 'Yalnızca revizyonlar', $hasPrevious, 'önceki onaylı sürüm var', 'ilk sürümler her zaman insan onayına gider');
        }

        if ($rule->max_change_percent !== null) {
            $change = $card->change_percent;
            $add('change', 'Değişiklik oranı', $change !== null && $change <= $rule->max_change_percent, "%{$change} (en çok %{$rule->max_change_percent})", $change === null ? 'önceki sürümle karşılaştırılamadı' : "%{$change} > %{$rule->max_change_percent}");
        }

        if ($rule->min_human_approvals > 0) {
            $human = $version->document->versions()
                ->whereIn('status', [DocumentVersionStatus::Approved, DocumentVersionStatus::Obsolete])
                ->where(fn ($q) => $q->whereNull('ai_decision')->orWhere('ai_decision', '!=', 'auto_approved'))->count();
            $add('history', 'İnsan onay geçmişi', $human >= $rule->min_human_approvals, "{$human} insan onaylı sürüm", "{$human} insan onaylı sürüm (en az {$rule->min_human_approvals} gerekli)");
        }

        $limit = (int) config('ai.documents.auto_approve_daily_limit');
        if ($limit > 0) {
            $today = DocumentVersion::where('ai_decision', 'auto_approved')->where('updated_at', '>=', now()->startOfDay())->count();
            $add('daily', 'Günlük otomatik onay sınırı', $today < $limit, "{$today}/{$limit}", "bugün {$today} sürüm onaylandı (sınır {$limit})");
        }

        $remote = $card->agent?->provider && ! $card->agent->provider->runsLocally();
        $add('local', 'Değerlendirme servisi', ! $remote || (bool) config('ai.documents.auto_approve_remote'), 'kurum içi veya izinli', 'kurum dışı bir servis; otomatik onay için izin verilmemiş');

        return $checks;
    }
}

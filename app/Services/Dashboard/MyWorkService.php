<?php

namespace App\Services\Dashboard;

use App\Enums\AuditStatus;
use App\Enums\CapaActionStatus;
use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Enums\KaizenSuggestionStatus;
use App\Enums\Quality\ReviewDecisionStatus;
use App\Models\Audit;
use App\Models\Capa;
use App\Models\CapaAction;
use App\Models\ContinuousImprovement\KaizenSuggestion;
use App\Models\Department;
use App\Models\Document\DocumentReadAcknowledgment;
use App\Models\Document\DocumentVersion;
use App\Models\HumanResources\Education\EducationParticipation;
use App\Models\HumanResources\Education\EducationQuiz;
use App\Models\HumanResources\Employee\Employee;
use App\Models\ManagementReviewDecision;
use App\Models\Notification\NotificationRecipient;
use App\Models\Risk;
use App\Models\User;
use App\Registers\RegisterRepository;
use App\Support\ModulePermission;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Everything waiting on one person, gathered from every module, so each
 * employee starts the day from a single list. Items carry their own link
 * and due date; the list is sorted with overdue work first.
 */
class MyWorkService
{
    /**
     * @return array{items: array<int, array<string, mixed>>, counts: array<string, int>, unreadNotifications: int}
     */
    public function for(User $user): array
    {
        $items = [
            ...$this->documentReads($user),
            ...$this->documentApprovals($user),
            ...$this->capas($user),
            ...$this->capaActions($user),
            ...$this->audits($user),
            ...$this->trainings($user),
            ...$this->trainingEffectiveness($user),
            ...$this->reviewDecisions($user),
            ...$this->riskReviews($user),
            ...$this->kaizens($user),
            ...$this->notificationResponses($user),
            ...$this->registers($user),
        ];

        usort($items, function (array $a, array $b) {
            // Overdue first, then by due date (no date last), then newest
            return [$a['overdue'] ? 0 : 1, $a['due_date'] ?? '9999-12-31'] <=> [$b['overdue'] ? 0 : 1, $b['due_date'] ?? '9999-12-31'];
        });

        $counts = [];
        foreach ($items as $item) {
            $counts[$item['type']] = ($counts[$item['type']] ?? 0) + 1;
        }

        return [
            'items' => $items,
            'counts' => $counts,
            'unreadNotifications' => NotificationRecipient::query()
                ->where('user_id', $user->id)->whereNull('read_at')->whereNull('archived_at')->count(),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function documentReads(User $user): array
    {
        return DocumentReadAcknowledgment::query()
            ->where('user_id', $user->id)
            ->whereNull('acknowledged_at')
            ->whereHas('documentVersion', fn ($q) => $q->where('status', DocumentVersionStatus::Approved))
            ->with('documentVersion.document:id,code,name')
            ->limit(50)
            ->get()
            ->map(fn (DocumentReadAcknowledgment $ack) => $this->item(
                'document_read',
                $ack->documentVersion->document->code ?? null,
                ($ack->documentVersion->document->name ?? 'Doküman').' (Rev. '.$ack->documentVersion->version.')',
                'Okudum-anladım onayı bekleniyor',
                null,
                route('document.show', $ack->documentVersion->document_id, false),
            ))->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function documentApprovals(User $user): array
    {
        $authorities = $user->documentTypeAuthorities()->whereNull('revoked_by')->get(['document_type_id', 'role']);
        $reviewTypes = $authorities->where('role', DocumentAuthorityRole::Reviewer)->pluck('document_type_id');
        $approveTypes = $authorities->where('role', DocumentAuthorityRole::Approver)->pluck('document_type_id');
        if ($reviewTypes->isEmpty() && $approveTypes->isEmpty()) {
            return [];
        }

        return DocumentVersion::query()
            ->where(function ($q) use ($reviewTypes, $approveTypes) {
                $q->where(fn ($r) => $r->where('status', DocumentVersionStatus::InReview)
                    ->whereHas('document', fn ($d) => $d->whereIn('document_type_id', $reviewTypes)))
                    ->orWhere(fn ($a) => $a->where('status', DocumentVersionStatus::PendingApproval)
                        ->whereHas('document', fn ($d) => $d->whereIn('document_type_id', $approveTypes)));
            })
            ->with('document:id,code,name')
            ->limit(50)
            ->get()
            ->map(fn (DocumentVersion $version) => $this->item(
                'document_approval',
                $version->document->code ?? null,
                ($version->document->name ?? 'Doküman').' (Rev. '.$version->version.')',
                $version->status === DocumentVersionStatus::InReview ? 'Gözden geçirmeniz bekleniyor' : 'Onayınız bekleniyor',
                null,
                route('document.show', $version->document_id, false),
            ))->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function capas(User $user): array
    {
        return Capa::query()
            ->where('responsible_id', $user->id)
            ->whereNull('closed_at')
            ->get(['id', 'code', 'title', 'due_date', 'status'])
            ->map(fn (Capa $capa) => $this->item('capa', $capa->code, $capa->title, 'Sorumlusu olduğunuz DÖF', $capa->due_date, route('capa.show', $capa->id, false)))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function capaActions(User $user): array
    {
        return CapaAction::query()
            ->where('responsible_id', $user->id)
            ->where('status', '!=', CapaActionStatus::Done)
            ->with('capa:id,code')
            ->get()
            ->map(fn (CapaAction $action) => $this->item('capa_action', $action->capa->code ?? null, $action->description, 'DÖF aksiyonu', $action->due_date, $action->capa_id ? route('capa.show', $action->capa_id, false) : null))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function audits(User $user): array
    {
        return Audit::query()
            ->where('auditor_id', $user->id)
            ->whereIn('status', [AuditStatus::Planned, AuditStatus::InProgress])
            ->get(['id', 'code', 'title', 'planned_date', 'status'])
            ->map(fn (Audit $audit) => $this->item('audit', $audit->code, $audit->title, $audit->status === AuditStatus::InProgress ? 'Devam eden denetim' : 'Planlı denetim', $audit->planned_date, route('audit.show', $audit->id, false)))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function trainings(User $user): array
    {
        $upcoming = EducationParticipation::query()
            ->where('user_id', $user->id)
            ->whereHas('education', fn ($q) => $q->where('is_completed', false)->where('is_cancelled', false))
            ->with('education:id,name,planned_date')
            ->get()
            ->map(fn (EducationParticipation $p) => $this->item('training', null, $p->education->name, 'Katılmanız gereken eğitim', $p->education->planned_date, route('education.show', $p->education_id, false)));

        $expiring = EducationParticipation::query()
            ->where('user_id', $user->id)
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', today()->addDays(30))
            ->with('education:id,name')
            ->get()
            ->map(fn (EducationParticipation $p) => $this->item('training', null, $p->education->name, 'Eğitim geçerliliği bitiyor; tazeleme gerekli', $p->expires_at, route('education.show', $p->education_id, false)));

        // Attended, not yet successful, with an open exam and attempts left
        $quizzes = EducationQuiz::query()
            ->where('is_open', true)
            ->whereHas('education', fn ($q) => $q->where('is_cancelled', false)
                ->whereHas('participations', fn ($p) => $p->where('user_id', $user->id)->where('is_attend', true)->where('status', false)))
            ->withCount(['attempts' => fn ($q) => $q->where('user_id', $user->id)])
            ->with('education:id,name')
            ->get()
            ->filter(fn (EducationQuiz $quiz) => $quiz->max_attempts === null || $quiz->getAttribute('attempts_count') < $quiz->max_attempts)
            ->map(fn (EducationQuiz $quiz) => $this->item('training', null, $quiz->education->name, 'Eğitim sınavına girin', null, route('education-quiz.show', $quiz->education_id, false)));

        return [...$quizzes->values()->all(), ...$upcoming->all(), ...$expiring->all()];
    }

    /**
     * Trainings of the people in the departments the user manages whose
     * effectiveness (ISO 9001 7.2 c) is still to be evaluated, from 30 days
     * after the training, one item per training.
     *
     * @return array<int, array<string, mixed>>
     */
    private function trainingEffectiveness(User $user): array
    {
        $employee = $user->accountable;
        if (! $employee instanceof Employee) {
            return [];
        }
        $departments = Department::where('employee_id', $employee->id)->pluck('id');
        if ($departments->isEmpty()) {
            return [];
        }

        return EducationParticipation::query()
            ->where('is_attend', true)
            ->where(fn ($q) => $q->whereNull('effectiveness_rating')->orWhere('effectiveness_rating', 'not_evaluated'))
            ->where('user_id', '!=', $user->id)
            ->whereHas('education', fn ($q) => $q->where('is_completed', true)
                ->whereDate('performed_date', '<=', today()->subDays(30))
                ->whereDate('performed_date', '>=', today()->subDays(180)))
            ->whereHas('user', fn ($q) => $q->whereHasMorph('accountable', [Employee::class], fn ($e) => $e->whereIn('department_id', $departments)))
            ->with('education:id,name,performed_date')
            ->get()
            ->groupBy('education_id')
            ->map(fn ($group) => $this->item('training_effectiveness', null, $group->first()->education->name,
                'Eğitim etkinliğini değerlendirin ('.$group->count().' kişi)',
                $group->first()->education->performed_date?->copy()->addDays(30), route('education.show', $group->first()->education_id, false)))
            ->values()
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function reviewDecisions(User $user): array
    {
        return ManagementReviewDecision::query()
            ->where('responsible_id', $user->id)
            ->where('status', ReviewDecisionStatus::Open)
            ->with('review:id,code')
            ->get()
            ->map(fn (ManagementReviewDecision $d) => $this->item('review_decision', $d->review->code ?? null, $d->description, 'Yönetimin gözden geçirmesi kararı', $d->due_date, route('management-review.show', $d->management_review_id, false)))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function riskReviews(User $user): array
    {
        return Risk::query()
            ->where('risk_owner_id', $user->id)
            ->whereNull('closed_at')
            ->whereNotNull('next_review_date')
            ->whereDate('next_review_date', '<=', today()->addDays(14))
            ->get(['id', 'code', 'title', 'next_review_date'])
            ->map(fn (Risk $risk) => $this->item('risk', $risk->code, $risk->title, 'Risk gözden geçirmesi', $risk->next_review_date, route('risk.show', $risk->id, false)))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function kaizens(User $user): array
    {
        return KaizenSuggestion::query()
            ->where('responsible_id', $user->id)
            ->whereIn('status', [KaizenSuggestionStatus::Approved, KaizenSuggestionStatus::InProgress])
            ->get(['id', 'code', 'title', 'planned_completion_date'])
            ->map(fn (KaizenSuggestion $k) => $this->item('kaizen', $k->code, $k->title, 'Uygulamakla görevli olduğunuz kaizen', $k->planned_completion_date, route('kaizen-suggestion.show', $k->id, false)))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function notificationResponses(User $user): array
    {
        return NotificationRecipient::query()
            ->where('user_id', $user->id)
            ->whereNull('archived_at')
            ->whereNull('responded_at')
            ->whereNull('acknowledged_at')
            ->whereHas('message', fn ($q) => $q->whereNotNull('response_options')->orWhere('requires_acknowledgement', true))
            ->with('message:id,title,response_deadline')
            ->limit(50)
            ->get()
            ->map(fn (NotificationRecipient $r) => $this->item('notification', null, $r->message->title, 'Yanıtınız bekleniyor', $r->message->response_deadline, route('notification.index', [], false)))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function registers(User $user): array
    {
        $items = [];
        foreach (app(RegisterRepository::class)->all() as $register) {
            if (! ModulePermission::allows($user, $register->module(), 'view')) {
                continue;
            }
            foreach ($register->myWork($user) as $work) {
                $items[] = [...$this->item($register->key(), $work['code'], $work['title'], $work['reason'], $work['due'], $work['url']), 'label' => $register->singular(), 'icon' => $register->icon()];
            }
        }

        return $items;
    }

    /** @return array<string, mixed> */
    private function item(string $type, ?string $code, ?string $title, string $reason, mixed $due, ?string $url): array
    {
        $dueDate = $due instanceof CarbonInterface ? $due : ($due ? Carbon::parse($due) : null);

        return [
            'type' => $type,
            'code' => $code,
            'title' => (string) $title,
            'reason' => $reason,
            'due_date' => $dueDate?->toDateString(),
            'overdue' => $dueDate !== null && $dueDate->lt(today()),
            'url' => $url,
        ];
    }
}

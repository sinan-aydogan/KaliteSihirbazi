<?php

namespace App\Services\HumanResources\JobApplication;

use App\Enums\InterviewOutcome;
use App\Enums\InterviewStatus;
use App\Enums\JobApplicationStatus;
use App\Enums\Notification\NotificationCategory;
use App\Models\AuditLog;
use App\Models\HumanResources\JobApplication\Interview;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InterviewService
{
    public function __construct(
        private readonly CandidateInvitation $invitation,
        private readonly JobApplicationHireService $hiring,
        private readonly NotificationService $notifications,
    ) {}

    /**
     * Invites the candidate to an interview ("Görüşmeye Çağır").
     *
     * @param  array<string, mixed>  $data  invitation_method_id, interview_type_id, scheduled_at, location, notes, interviewer_ids
     */
    public function invite(JobApplication $application, array $data, User $by): Interview
    {
        if ($application->status === JobApplicationStatus::Hired) {
            throw ValidationException::withMessages(['application' => __('messages.jobApplication.alreadyHired')]);
        }

        $interview = DB::transaction(function () use ($application, $data, $by) {
            $interview = $application->interviews()->create([
                'interview_type_id' => $data['interview_type_id'] ?? null,
                'invitation_method_id' => $data['invitation_method_id'] ?? null,
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'location' => $data['location'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => InterviewStatus::Scheduled,
                'invited_by' => $by->id,
            ]);
            $interview->interviewers()->sync($data['interviewer_ids'] ?? []);

            $application->update(['status' => JobApplicationStatus::InProcess]);

            return $interview;
        });

        $interview->load(['application', 'type', 'invitationMethod', 'interviewers.account']);

        $delivery = $this->invitation->send($interview);
        if ($delivery !== null) {
            $interview->update(['invitation_delivery' => $delivery]);
        }

        $this->notifyInterviewers($interview, $by);

        return $interview;
    }

    /**
     * Edits the interview record (notes, rating, schedule, interviewers).
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Interview $interview, array $data): Interview
    {
        $interviewerIds = $data['interviewer_ids'] ?? null;
        unset($data['interviewer_ids']);

        DB::transaction(function () use ($interview, $data, $interviewerIds) {
            $interview->update($data);
            if (is_array($interviewerIds)) {
                $interview->interviewers()->sync($interviewerIds);
            }
        });

        return $interview;
    }

    /**
     * Concludes the interview ("Görüşmeyi Sonuçlandır"): negative, schedule
     * another interview, or hire (creates the employee).
     *
     * @param  array<string, mixed>  $data  outcome plus the fields of the chosen outcome
     */
    public function conclude(Interview $interview, array $data, User $by): Interview
    {
        if ($interview->isConcluded()) {
            throw ValidationException::withMessages(['outcome' => __('messages.jobApplication.alreadyConcluded')]);
        }

        $outcome = InterviewOutcome::from($data['outcome']);
        $application = $interview->application;

        DB::transaction(function () use ($interview, $application, $outcome, $data, $by) {
            $interview->update([
                'status' => InterviewStatus::Completed,
                'outcome' => $outcome,
                'outcome_reason_id' => $outcome === InterviewOutcome::Negative ? ($data['outcome_reason_id'] ?? null) : null,
                'outcome_note' => $data['outcome_note'] ?? null,
                'concluded_at' => now(),
                'concluded_by' => $by->id,
            ]);

            match ($outcome) {
                InterviewOutcome::Negative => $application->update(['status' => JobApplicationStatus::Rejected]),
                InterviewOutcome::NextRound => $this->invite($application, $data['next'], $by),
                InterviewOutcome::Hired => $this->hiring->hire($application, $data['hire'], $by),
            };

            AuditLog::record($interview, 'concluded', null, ['outcome' => $outcome->value]);
        });

        return $interview->refresh();
    }

    private function notifyInterviewers(Interview $interview, User $by): void
    {
        $users = $interview->interviewers->pluck('account')->filter()->reject(fn (User $u) => $u->is($by));
        if ($users->isEmpty()) {
            return;
        }

        $application = $interview->application;
        $this->notifications->send([
            'title' => 'Görüşme görevlendirmesi: '.$application->full_name,
            'body' => $application->position_applied.' pozisyonu için '.($interview->scheduled_at?->format('d.m.Y H:i') ?? 'planlanacak').' tarihli görüşmede yer alacaksınız.',
            'category' => NotificationCategory::System,
            'action_url' => route('job-application.show', $application, false),
            'subject' => $interview,
        ], $users, $by);
    }
}

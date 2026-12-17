<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Http\Controllers\Controller;
use App\Http\Requests\HumanResources\JobApplication\ConcludeInterviewRequest;
use App\Http\Requests\HumanResources\JobApplication\InterviewPlanRequest;
use App\Http\Requests\HumanResources\JobApplication\UpdateInterviewRequest;
use App\Models\HumanResources\JobApplication\Interview;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Services\HumanResources\JobApplication\CandidateInvitation;
use App\Services\HumanResources\JobApplication\InterviewService;
use App\Services\HumanResources\JobApplication\JobApplicationHireService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class JobApplicationInterviewController extends Controller
{
    public function __construct(private readonly InterviewService $interviews) {}

    public function invite(InterviewPlanRequest $request, JobApplication $jobApplication): RedirectResponse
    {
        $interview = $this->interviews->invite($jobApplication, $request->validated(), $request->user());

        [$type, $key] = match ($interview->invitation_delivery) {
            CandidateInvitation::SENT => ['success', 'invitedSent'],
            CandidateInvitation::FAILED => ['danger', 'invitedSendFailed'],
            CandidateInvitation::SKIPPED => ['info', 'invitedSendSkipped'],
            default => ['success', 'invited'],
        };
        session()->flash('message', ['type' => $type, 'content' => __('messages.jobApplication.'.$key)]);

        return redirect()->back();
    }

    /** Checked as soon as "İşe Alım Yapıldı" is chosen, so a duplicate person is reported before anything is filled in. */
    public function hireCheck(JobApplication $jobApplication, JobApplicationHireService $hiring): JsonResponse
    {
        return response()->json(['conflict' => $hiring->conflictFor($jobApplication)]);
    }

    public function update(UpdateInterviewRequest $request, Interview $interview): RedirectResponse
    {
        $this->interviews->update($interview, $request->validated());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.interviewUpdated')]);

        return redirect()->back();
    }

    public function conclude(ConcludeInterviewRequest $request, Interview $interview): RedirectResponse
    {
        $this->interviews->conclude($interview, $request->validated(), $request->user());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.'.($request->input('outcome') === 'hired' ? 'concludedHired' : 'concluded'))]);

        return redirect()->back();
    }
}

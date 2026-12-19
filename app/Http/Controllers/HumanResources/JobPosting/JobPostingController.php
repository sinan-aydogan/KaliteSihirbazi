<?php

namespace App\Http\Controllers\HumanResources\JobPosting;

use App\Enums\JobApplicationStatus;
use App\Enums\JobPostingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\HumanResources\JobPosting\JobPostingRequest;
use App\Models\Department;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\HumanResources\JobPosting\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class JobPostingController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Modules/HumanResources/JobPosting/IndexPage', [
            'tableData' => $this->tableFilter(
                JobPosting::with(['jobDescription:id,code,name', 'department:id,name'])->withCount('applications'),
                ['job_description_id' => ['relation' => 'jobDescription', 'column' => 'name']],
            )->latest('id')->paginate(10)->withQueryString(),
            ...$this->formOptions(),
        ]);
    }

    public function create(): void
    {
        //
    }

    public function store(JobPostingRequest $request): RedirectResponse
    {
        $data = $request->postingData();
        $posting = JobPosting::create([...$this->withDefaults($data), 'created_by' => $request->user()->id]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobPosting.created', ['title' => $posting->title])]);

        return redirect()->route('job-posting.show', $posting);
    }

    public function show(JobPosting $jobPosting): Response
    {
        $jobPosting->load(['jobDescription', 'department:id,name', 'creator:id,name']);

        return Inertia::render('Modules/HumanResources/JobPosting/ShowPage', [
            'posting' => $jobPosting,
            'salary' => $jobPosting->salaryRange(),
            // Names and statuses only: the candidates' personal data stays on the application page
            'applications' => $jobPosting->applications()->latest('application_date')->latest('id')
                ->get(['id', 'code', 'first_name', 'last_name', 'status', 'application_date', 'expected_salary'])
                ->map(fn ($a) => [
                    'id' => $a->id, 'code' => $a->code, 'full_name' => $a->full_name, 'status' => $a->status->value,
                    'application_date' => $a->application_date?->toDateString(), 'expected_salary' => $a->expected_salary,
                ]),
            'statusLabels' => $this->statusLabels(),
            'applicationStatusLabels' => collect(JobApplicationStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]),
            ...$this->formOptions(),
        ]);
    }

    public function edit(JobPosting $jobPosting): void
    {
        //
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting): RedirectResponse
    {
        $jobPosting->update($this->withDefaults($request->postingData()));

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobPosting.updated')]);

        return redirect()->back();
    }

    /** Publish, close, cancel or return to draft. */
    public function status(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $status = JobPostingStatus::from($request->validate(['status' => ['required', Rule::in(JobPostingStatus::values())]])['status']);
        $jobPosting->update(['status' => $status, ...($status === JobPostingStatus::Open && $jobPosting->opens_at === null ? ['opens_at' => now()->toDateString()] : [])]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobPosting.statusChanged', ['status' => $status->label()])]);

        return redirect()->back();
    }

    public function destroy(JobPosting $jobPosting): RedirectResponse
    {
        if ($jobPosting->applications()->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.jobPosting.deletedHasApplications')]);

            return redirect()->back();
        }

        $jobPosting->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobPosting.deleted')]);

        return redirect()->route('job-posting.index');
    }

    /**
     * A posting without its own department takes the position's.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withDefaults(array $data): array
    {
        if (empty($data['department_id'])) {
            $data['department_id'] = JobDescription::query()->whereKey($data['job_description_id'])->value('department_id');
        }

        return $data;
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'jobDescriptions' => JobDescription::where('status', true)->orderBy('name')
                ->get(['id', 'code', 'name', 'department_id', 'salary_min', 'salary_max', 'is_shift_work', 'shift_details']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'statusLabels' => $this->statusLabels(),
        ];
    }

    /** @return array<string, string> */
    private function statusLabels(): array
    {
        return collect(JobPostingStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all();
    }
}

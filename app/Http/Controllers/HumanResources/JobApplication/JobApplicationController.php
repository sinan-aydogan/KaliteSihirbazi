<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Enums\InterviewOutcome;
use App\Enums\InterviewStatus;
use App\Enums\JobApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\HumanResources\JobApplication\JobApplicationRequest;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\HumanResources\JobApplication\InterviewInvitationMethod;
use App\Models\HumanResources\JobApplication\InterviewOutcomeReason;
use App\Models\HumanResources\JobApplication\InterviewType;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobApplication\JobApplicationSource;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Services\CustomFields\CustomFieldSchema;
use App\Services\HumanResources\JobApplication\JobApplicationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class JobApplicationController extends Controller
{
    public function __construct(private readonly JobApplicationService $applications, private readonly CustomFieldSchema $customFields) {}

    public function index(): Response
    {
        $query = JobApplication::with(['source:id,name', 'referrer:id,name', 'department:id,name']);

        // Personal data is encrypted: it is found only by exact match (hash columns), through ?identity=
        $identity = trim((string) request()->input('identity'));
        if ($identity !== '') {
            $query->where(function (Builder $q) use ($identity) {
                foreach (['national_id', 'phone', 'email'] as $field) {
                    $hash = JobApplication::hashValue($field, $identity);
                    if ($hash !== null) {
                        $q->orWhere($field.'_hash', $hash);
                    }
                }
                $q->orWhereRaw('1 = 0');
            });
        }

        return Inertia::render('Modules/HumanResources/JobApplication/IndexPage', [
            'tableData' => $this->tableFilter($query, [
                'full_name' => function (Builder $q, string $comparator, mixed $value) {
                    $q->whereRaw("LOWER(first_name || ' ' || last_name) LIKE ?", ['%'.mb_strtolower((string) $value).'%']);
                },
                'source.name' => ['relation' => 'source', 'column' => 'name'],
            ])->latest('application_date')->latest('id')->paginate(10)->withQueryString(),
            'identity' => $identity,
            ...$this->formOptions(),
        ]);
    }

    public function create(): void
    {
        //
    }

    public function store(JobApplicationRequest $request): RedirectResponse
    {
        $duplicates = $this->applications->duplicatesOf($request->only(['national_id', 'phone', 'email']));
        $application = $this->applications->create($request->applicationData(), $request->user(), $request->uploads());

        session()->flash('message', [
            'type' => $duplicates->isEmpty() ? 'success' : 'info',
            'content' => __('messages.jobApplication.created', ['name' => $application->full_name])
                .($duplicates->isEmpty() ? '' : ' '.__('messages.jobApplication.duplicate', ['codes' => $duplicates->pluck('code')->implode(', ')])),
        ]);

        return redirect()->route('job-application.show', $application);
    }

    public function show(JobApplication $jobApplication): Response
    {
        $jobApplication->load([
            'source:id,name', 'jobDescription:id,code,name,department_id', 'referrer:id,name,department_id', 'department:id,name', 'hiredEmployee:id,code,name',
            'interviews.type:id,name', 'interviews.invitationMethod:id,name,channel', 'interviews.outcomeReason:id,name',
            'interviews.interviewers.account:id,accountable_id,accountable_type,name',
            'interviews.concludedBy:id,name',
        ]);

        return Inertia::render('Modules/HumanResources/JobApplication/ShowPage', [
            'application' => $jobApplication,
            'statusLabels' => $this->labels(JobApplicationStatus::cases()),
            'interviewStatusLabels' => $this->labels(InterviewStatus::cases()),
            'outcomeLabels' => $this->labels(InterviewOutcome::cases()),
            'files' => $this->files($jobApplication),
            'interviewTypes' => InterviewType::orderBy('sort_order')->get(['id', 'name']),
            'invitationMethods' => InterviewInvitationMethod::orderBy('sort_order')->get(['id', 'key', 'name', 'channel']),
            'outcomeReasons' => InterviewOutcomeReason::orderBy('sort_order')->get(['id', 'name']),
            'canInterview' => $jobApplication->status !== JobApplicationStatus::Hired,
            ...$this->formOptions(),
        ]);
    }

    public function edit(JobApplication $jobApplication): void
    {
        //
    }

    /** Decrypted personal data, for the "Göster" button and the edit form; every call is recorded. */
    public function reveal(JobApplication $jobApplication): JsonResponse
    {
        AuditLog::record($jobApplication, 'sensitive_viewed');

        return response()->json($jobApplication->only(['national_id', 'phone', 'email', 'address']));
    }

    public function update(JobApplicationRequest $request, JobApplication $jobApplication): RedirectResponse
    {
        $this->applications->update($jobApplication, $request->applicationData(), $request->uploads());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.updated')]);

        return redirect()->back();
    }

    public function destroy(JobApplication $jobApplication): RedirectResponse
    {
        $jobApplication->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.deleted')]);

        return redirect()->route('job-application.index');
    }

    public function storeMedia(Request $request, JobApplication $jobApplication): RedirectResponse
    {
        $rules = (new JobApplicationRequest)->rules();
        $request->validate([
            'collection' => ['required', 'in:cv,attachments'],
            'file' => ['required', ...array_filter($rules['cv'], fn ($rule) => $rule !== 'nullable')],
        ]);

        $jobApplication->addMedia($request->file('file'))->toMediaCollection($request->input('collection'));

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.mediaUploaded')]);

        return redirect()->back();
    }

    public function destroyMedia(JobApplication $jobApplication, int $mediaId): RedirectResponse
    {
        $jobApplication->media()->whereKey($mediaId)->first()?->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.mediaDeleted')]);

        return redirect()->back();
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'sources' => JobApplicationSource::orderBy('sort_order')->get(['id', 'name']),
            'jobDescriptions' => JobDescription::where('status', true)->orderBy('name')->get(['id', 'code', 'name', 'department_id']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'employees' => Employee::where('status', 'working')
                ->with('account:id,accountable_id,accountable_type,name')
                ->orderBy('name')
                ->get()
                ->map(fn (Employee $e) => ['id' => $e->id, 'name' => $e->employeeName, 'department_id' => $e->department_id])
                ->values(),
            'customFields' => $this->customFields->fields('job_application_custom_fields'),
            'statusLabels' => $this->labels(JobApplicationStatus::cases()),
        ];
    }

    /**
     * @param  list<\BackedEnum&object>  $cases
     * @return array<string, string>
     */
    private function labels(array $cases): array
    {
        return collect($cases)->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all();
    }

    /** @return list<array<string, mixed>> */
    private function files(JobApplication $application): array
    {
        return $application->media()->get()->map(fn (Media $media) => [
            'id' => $media->id,
            'collection' => $media->collection_name,
            'name' => $media->file_name,
            'size' => $media->size,
            'mime' => $media->mime_type,
            'url' => $media->getUrl(),
        ])->all();
    }
}

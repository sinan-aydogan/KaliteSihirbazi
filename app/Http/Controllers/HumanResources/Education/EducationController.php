<?php

namespace App\Http\Controllers\HumanResources\Education;

use App\Enums\RiskControlEffectiveness;
use App\Http\Controllers\Controller;
use App\Http\Requests\HumanResources\Education\StoreEducationRequest;
use App\Http\Requests\HumanResources\Education\UpdateEducationRequest;
use App\Models\Department;
use App\Models\HumanResources\Education\Education;
use App\Models\HumanResources\Education\EducationInstructor;
use App\Models\HumanResources\Education\EducationPlan;
use App\Models\HumanResources\Education\EducationType;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use App\Services\FileUploadSettingService;
use App\Support\ModulePermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        // İçinde olduğumuz tarih aralığındaki eğitim planlarını al
        $educationPlans = EducationPlan::where('end_date', '>=', now())->select('id', 'name')->get();

        return Inertia::render('Modules/HumanResources/Education/IndexPage', [
            'tableData' => $this->tableFilter(Education::with(['educationPlan', 'educationTypes', 'instructors']), [
                'education_plan.name' => ['relation' => 'educationPlan', 'column' => 'name'],
                'education_types' => ['relation' => 'educationTypes', 'column' => 'name'],
            ])
                ->latest('id')
                ->paginate(10)->withQueryString(),
            'educationPlans' => $educationPlans,
            'instructors' => EducationInstructor::all(['id', 'name']),
            'educationTypes' => EducationType::all(['id', 'name']),
        ]);
    }

    /**
     * Display a listing of the deleted resource.
     *
     * @return Response
     */
    public function deleted()
    {
        return Inertia::render('Modules/HumanResources/Education/DeletedPage', [
            'tableData' => $this->tableFilter(Education::onlyTrashed()
                ->with(['educationPlan', 'educationTypes']), ['education_plan.name' => ['relation' => 'educationPlan', 'column' => 'name']])
                ->latest('deleted_at')
                ->paginate(10)->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function store(StoreEducationRequest $request)
    {
        $education = new Education($request->validated());
        $education->save();

        // Eğitim türlerini bağla
        if ($request->has('education_types')) {
            $education->educationTypes()->sync($request->education_types);
        }

        // Eğitmenleri bağla
        if ($request->has('instructors')) {
            $instructorData = [];
            foreach ($request->instructors as $instructorId => $role) {
                $instructorData[$instructorId] = ['role' => $role];
            }
            $education->instructors()->sync($instructorData);
        }

        // Dokümanları yükle
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $education->addMedia($document)
                    ->toMediaCollection('documents');
            }
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.created', ['education' => $education->name])]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Education $education)
    {
        return Inertia::render('Modules/HumanResources/Education/ShowPage', [
            'data' => $education->load([
                'educationPlan',
                'educationTypes',
                'instructors.media',
                'participations.user',
                'participations.effectivenessEvaluatedBy:id,name',
                'participations.media',
                'problem:id,code,title',
                'capa:id,code,title',
                'media',
            ]),
            'candidateUsers' => Employee::whereHas('account')
                ->with('account:id,accountable_id,accountable_type,name')
                ->get(['id', 'name'])
                ->map(fn (Employee $employee) => [
                    'id' => $employee->account->id,
                    'name' => $employee->account->name ?: $employee->name,
                ])
                ->values(),
            'evaluableUserIds' => $this->evaluableUserIds(request()->user(), $education),
            'quiz' => $this->quizFor(request()->user(), $education),
        ]);
    }

    /**
     * The exam with its answer key and results for the education managers;
     * others only learn whether there is one they can open.
     *
     * @return array<string, mixed>
     */
    private function quizFor(User $viewer, Education $education): array
    {
        $quiz = $education->quiz()->first();
        $manages = ModulePermission::allows($viewer, 'education', 'update');

        return [
            'canManage' => $manages,
            'canOpen' => $quiz !== null && $quiz->is_open && $education->participations()->where('user_id', $viewer->id)->exists(),
            'definition' => $manages ? $quiz?->only('pass_score', 'max_attempts', 'is_open', 'questions') : null,
            'attempts' => $manages && $quiz ? $quiz->attempts()->with('user:id,name')->latest('id')
                ->get(['id', 'user_id', 'score', 'pass_score', 'passed', 'created_at']) : [],
        ];
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return JsonResponse
     */
    public function edit(Education $education)
    {
        return response()->json($education->load([
            'educationPlan:id,name',
            'educationTypes',
            'instructors',
            'media',
        ]));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return RedirectResponse
     */
    public function update(UpdateEducationRequest $request, Education $education)
    {
        $education->update($request->validated());

        // Eğitim türlerini güncelle
        if ($request->has('education_types')) {
            $education->educationTypes()->sync($request->education_types);
        }

        // Eğitmenleri güncelle
        if ($request->has('instructors')) {
            $instructorData = [];
            foreach ($request->instructors as $instructorId => $role) {
                $instructorData[$instructorId] = ['role' => $role];
            }
            $education->instructors()->sync($instructorData);
        }

        // Yeni dokümanları ekle
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $education->addMedia($document)
                    ->toMediaCollection('documents');
            }
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.updated', ['education' => $education->name])]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return RedirectResponse
     */
    public function destroy(Education $education)
    {
        session()->flash('message', ['type' => 'danger', 'content' => __('messages.education.deleted', ['education' => $education->name])]);

        $education->delete();

        return redirect()->route('education.index');
    }

    /**
     * Permanently delete the specified resource from storage.
     *
     * @return RedirectResponse
     */
    public function permanentDestroy(Education $education)
    {
        // Medya dosyalarını da sil
        $education->clearMediaCollection('documents');

        session()->flash('message', ['type' => 'danger', 'content' => __('messages.education.permanentDeleted', ['education' => $education->name])]);

        $education->forceDelete();

        return redirect()->route('education.index');
    }

    /**
     * Restore the specified resource from storage.
     *
     * @return RedirectResponse
     */
    public function restore(Education $education)
    {
        $education->restore();

        session()->flash('message', ['type' => 'info', 'content' => __('messages.education.restored', ['education' => $education->name])]);

        return redirect()->route('education.index');
    }

    /**
     * Eğitime katılımcı ekle
     *
     * @return RedirectResponse
     */
    public function addParticipant(Request $request, Education $education)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $education->participants()->syncWithoutDetaching([
            $request->user_id => [
                'is_attend' => false,
                'status' => false,
                'score' => null,
            ],
        ]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.participantAdded')]);

        return redirect()->back();
    }

    /**
     * Katılımcı bilgilerini güncelle
     *
     * @return RedirectResponse
     */
    public function updateParticipant(Request $request, Education $education, User $user)
    {
        $request->validate([
            'is_attend' => 'required|boolean',
            'status' => 'required|boolean',
            'score' => 'nullable|integer|min:0|max:100',
            'effectiveness_rating' => ['nullable', Rule::enum(RiskControlEffectiveness::class)],
            'effectiveness_note' => 'nullable|string|max:1000',
        ]);

        abort_unless($education->participants()->whereKey($user->id)->exists(), 404);

        $pivotData = [
            'is_attend' => $request->is_attend,
            'status' => $request->status,
            'score' => $request->score,
        ];

        if ($request->has('effectiveness_rating')) {
            $pivotData['effectiveness_rating'] = $request->effectiveness_rating;
            $pivotData['effectiveness_note'] = $request->effectiveness_note;
            $pivotData['effectiveness_evaluated_at'] = now()->toDateString();
            $pivotData['effectiveness_evaluated_by_id'] = auth()->id();
        }

        if ($request->is_attend && $request->status) {
            if ($expiry = $education->participationExpiry()) {
                $pivotData['expires_at'] = $expiry;
            }
        } else {
            $pivotData['expires_at'] = null;
        }

        $education->participants()->updateExistingPivot($user->id, $pivotData);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.participantUpdated')]);

        return redirect()->back();
    }

    /**
     * Training effectiveness (ISO 9001 7.2 c): by the education managers or
     * by the manager of the participant's department, who sees the person
     * at work but has only read access to the education module.
     */
    public function evaluateEffectiveness(Request $request, Education $education, User $user): RedirectResponse
    {
        abort_unless($education->participants()->whereKey($user->id)->exists(), 404);
        abort_unless(in_array($user->id, $this->evaluableUserIds($request->user(), $education), true), 403);

        $data = $request->validate([
            'effectiveness_rating' => ['required', Rule::enum(RiskControlEffectiveness::class)],
            'effectiveness_note' => 'nullable|string|max:1000',
        ]);

        $education->participants()->updateExistingPivot($user->id, [
            ...$data,
            'effectiveness_evaluated_at' => now()->toDateString(),
            'effectiveness_evaluated_by_id' => $request->user()->id,
        ]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.participantUpdated')]);

        return redirect()->back();
    }

    /** @return array<int, int> participants whose effectiveness the user may evaluate */
    private function evaluableUserIds(User $viewer, Education $education): array
    {
        $participantIds = $education->participations()->pluck('user_id')->map(fn ($id) => (int) $id);
        if (ModulePermission::allows($viewer, 'education', 'update')) {
            return $participantIds->values()->all();
        }
        $employee = $viewer->accountable;
        if (! $employee instanceof Employee) {
            return [];
        }
        $departments = Department::where('employee_id', $employee->id)->pluck('id');

        return $departments->isEmpty() ? [] : User::whereIn('id', $participantIds)->where('id', '!=', $viewer->id)
            ->whereHasMorph('accountable', [Employee::class], fn ($q) => $q->whereIn('department_id', $departments))
            ->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
    }

    /**
     * Katılımcı için sertifika/belge yükle
     */
    public function uploadParticipantDocument(Request $request, Education $education, User $user)
    {
        $request->validate([
            'document' => app(FileUploadSettingService::class)->fileValidationRules(
                'education_allowed_file_types', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'],
                'education_max_file_size', ['size' => 10, 'unit' => 'MB'],
            ),
        ]);

        $participation = $education->participants()->whereKey($user->id)->firstOrFail()->pivot;
        $participation->addMedia($request->file('document'))->toMediaCollection('education_documents');

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.participantDocumentUploaded')]);

        return redirect()->back();
    }

    /**
     * Katılımcının belgesini sil
     */
    public function deleteParticipantDocument(Education $education, User $user, int $mediaId)
    {
        $participation = $education->participants()->whereKey($user->id)->firstOrFail()->pivot;
        $media = $participation->media()->find($mediaId);

        if ($media) {
            $media->delete();
            session()->flash('message', ['type' => 'success', 'content' => __('messages.education.mediaDeleted')]);
        }

        return redirect()->back();
    }

    /**
     * Katılımcıyı eğitimden çıkar
     *
     * @return RedirectResponse
     */
    public function removeParticipant(Education $education, User $user)
    {
        abort_unless($education->participants()->whereKey($user->id)->exists(), 404);

        $education->participants()->detach($user->id);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.education.participantRemoved')]);

        return redirect()->back();
    }

    /**
     * Belirli bir medya dosyasını sil
     *
     * @return RedirectResponse
     */
    public function deleteMedia(Education $education, int $mediaId)
    {
        $media = $education->media()->find($mediaId);

        if ($media) {
            $media->delete();
            session()->flash('message', ['type' => 'success', 'content' => __('messages.education.mediaDeleted')]);
        }

        return redirect()->back();
    }
}

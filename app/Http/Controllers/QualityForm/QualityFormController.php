<?php

namespace App\Http\Controllers\QualityForm;

use App\Enums\Document\DocumentVersionStatus;
use App\Enums\QualityForm\FormFieldType;
use App\Enums\QualityForm\ProcedureAccessMode;
use App\Enums\QualityForm\RuleOperator;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityFormProcedure;
use App\Models\QualityForm\QualityFormVersion;
use App\Models\User;
use App\Services\QualityForm\QualityFormSchema;
use App\Services\QualityForm\QualityFormService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class QualityFormController extends Controller
{
    public function __construct(
        private QualityFormService $forms,
        private QualityFormSchema $schema,
    ) {}

    public function index(): Response
    {
        $forms = $this->tableFilter(
            QualityForm::with('document:id,code,name', 'department:id,name', 'currentVersion:id,version,published_at')
                ->withCount(['qualityPoints', 'measurements'])
                ->withExists('draftVersion as has_draft')
        )->latest('id')->paginate(15)->withQueryString();

        return Inertia::render('Modules/QualityForm/Form/IndexPage', [
            'tableData' => $forms,
            'documents' => Document::orderBy('code')->get(['id', 'code', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $form = $this->forms->create($this->validateInfo($request), $request->user());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityForm.created')]);

        return redirect()->route('quality-form.show', $form);
    }

    public function show(Request $request, QualityForm $qualityForm): Response
    {
        $qualityForm->load([
            'document:id,code,name',
            'procedures:id,code,name,document_type_id',
            'procedures.documentType:id,name',
            'department:id,name',
            'creator:id,name',
            'qualityPoints:id,code,name',
            'versions' => fn ($q) => $q->latest('version')->with('creator:id,name', 'publisher:id,name', 'documentVersion:id,version,published_at'),
        ])->loadCount('measurements');

        $approvedRevision = $qualityForm->document->versions()
            ->where('status', DocumentVersionStatus::Approved)
            ->latest('version')
            ->first(['id', 'version', 'published_at']);

        return Inertia::render('Modules/QualityForm/Form/ShowPage', [
            'form' => $qualityForm,
            'versions' => $qualityForm->versions->map(fn (QualityFormVersion $v) => [
                ...$v->only('id', 'version', 'fields', 'rules', 'change_note', 'published_at', 'retired_at', 'created_at'),
                'status' => $v->status->value,
                'status_label' => $v->status->label(),
                'creator' => $v->creator?->name,
                'publisher' => $v->publisher?->name,
                'document_revision' => $v->documentVersion?->version,
            ]),
            'approvedRevision' => $approvedRevision,
            'documents' => $this->attachableDocuments($request->user(), $qualityForm),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'roles' => Role::orderBy('name')->get(['id', 'name']),
            'fieldTypes' => collect(FormFieldType::cases())->map(fn ($c) => ['id' => $c->value, 'label' => $c->label()]),
            'operators' => collect(RuleOperator::cases())->map(fn ($c) => ['id' => $c->value, 'label' => $c->label(), 'symbol' => $c->symbol(), 'needs_value' => $c->needsValue()]),
        ]);
    }

    public function update(Request $request, QualityForm $qualityForm): RedirectResponse
    {
        $request->validate([
            'procedure_ids' => ['nullable', 'array'],
            'procedure_ids.*' => ['integer', 'distinct', 'exists:documents,id'],
            'procedure_access' => ['nullable', 'array'],
            'procedure_access.*.mode' => ['required', Rule::enum(ProcedureAccessMode::class)],
            'procedure_access.*.user_ids' => ['nullable', 'array'],
            'procedure_access.*.user_ids.*' => ['integer', 'exists:users,id'],
            'procedure_access.*.role_ids' => ['nullable', 'array'],
            'procedure_access.*.role_ids.*' => ['integer', 'exists:roles,id'],
        ]);
        $procedures = $request->input('procedure_ids');
        $access = (array) $request->input('procedure_access', []);

        $this->assertProcedures($request->user(), $qualityForm, $procedures ?? [], $access);

        $qualityForm->update([
            ...$this->validateInfo($request, $qualityForm),
            'is_active' => $request->boolean('is_active', $qualityForm->is_active),
        ]);

        if ($procedures !== null || $request->has('procedure_ids')) {
            $before = $this->procedureSnapshot($qualityForm);
            $existing = $qualityForm->procedures()->get()->keyBy('id');
            $qualityForm->procedures()->sync(
                collect($procedures ?? [])->values()->mapWithKeys(fn ($id, $i) => [$id => $this->attachment($i, $access[$id] ?? null, $existing->get($id)?->pivot)])->all()
            );
            $after = $this->procedureSnapshot($qualityForm);
            if ($before !== $after) {
                AuditLog::record($qualityForm, 'procedures_updated', ['procedures' => $before], ['procedures' => $after]);
            }
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityForm.updated')]);

        return redirect()->back();
    }

    public function destroy(QualityForm $qualityForm): RedirectResponse
    {
        if ($qualityForm->measurements()->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.qualityForm.deletedError')]);

            return redirect()->back();
        }

        $qualityForm->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityForm.deleted')]);

        return redirect()->route('quality-form.index');
    }

    /** Opens (or returns) the draft version for editing. */
    public function openDraft(Request $request, QualityForm $qualityForm): RedirectResponse
    {
        $this->forms->draft($qualityForm, $request->user());

        return redirect()->back();
    }

    public function saveDraft(Request $request, QualityForm $qualityForm): RedirectResponse
    {
        $data = $request->validate([...$this->schema->designRules(), 'change_note' => ['nullable', 'string', 'max:1000']]);
        $draft = $this->forms->draft($qualityForm, $request->user());

        $this->forms->saveDraft($draft, $data['fields'], $data['rules'], $data['change_note'] ?? null);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityForm.draftSaved')]);

        return redirect()->back();
    }

    public function publish(Request $request, QualityForm $qualityForm): RedirectResponse
    {
        $draft = $qualityForm->draftVersion()->first();
        abort_unless($draft, 404);

        $version = $this->forms->publish($draft, $request->user());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityForm.published', ['version' => $version->version])]);

        return redirect()->back();
    }

    /** @return array<string, mixed> */
    private function validateInfo(Request $request, ?QualityForm $form = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('quality_forms', 'code')->ignore($form)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'document_id' => ['required', 'exists:documents,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);
    }

    /**
     * The pivot values of one attached procedure: its place and who may open it. What the request does not say about a
     * procedure that was already attached stays as it was.
     *
     * @param  array{mode?: string, user_ids?: array<int, int>, role_ids?: array<int, int>}|null  $given
     * @return array<string, mixed>
     */
    private function attachment(int $position, ?array $given, ?QualityFormProcedure $previous): array
    {
        $mode = $given ? ProcedureAccessMode::from($given['mode']) : ($previous?->access_mode ?? ProcedureAccessMode::Form);
        $custom = $mode === ProcedureAccessMode::Custom;
        $users = $given ? ($given['user_ids'] ?? []) : ($previous?->allowed_user_ids ?? []);
        $roles = $given ? ($given['role_ids'] ?? []) : ($previous?->allowed_role_ids ?? []);

        return [
            'sort_order' => $position,
            'access_mode' => $mode->value,
            'allowed_user_ids' => $custom ? array_values(array_map('intval', $users)) : null,
            'allowed_role_ids' => $custom ? array_values(array_map('intval', $roles)) : null,
        ];
    }

    /** What the audit trail shows: each procedure's code with who may open it. */
    private function procedureSnapshot(QualityForm $form): array
    {
        return $form->procedures()->get()->mapWithKeys(fn (Document $d) => [
            $d->code => $d->pivot->access_mode->value.($d->pivot->access_mode === ProcedureAccessMode::Custom
                ? ' ('.count($d->pivot->allowed_user_ids ?? []).' / '.count($d->pivot->allowed_role_ids ?? []).')'
                : ''),
        ])->all();
    }

    /**
     * A custom list needs someone in it, and the person may only newly attach a document they can see themselves
     * (otherwise the form would hand out a closed document to everyone who uses it).
     *
     * @param  array<int, int>  $ids
     * @param  array<int|string, array<string, mixed>>  $access
     */
    private function assertProcedures(User $user, QualityForm $form, array $ids, array $access): void
    {
        $errors = [];
        $attached = $form->procedures()->pluck('documents.id')->all();

        foreach ($ids as $id) {
            $given = $access[$id] ?? null;
            if ($given && $given['mode'] === ProcedureAccessMode::Custom->value && empty($given['user_ids']) && empty($given['role_ids'])) {
                $errors["procedure_access.$id.user_ids"] = __('messages.qualityForm.customListEmpty');
            }

            if (! in_array($id, $attached, true) && ! $user->can('view', Document::findOrFail($id))) {
                $errors['procedure_ids'] = __('messages.qualityForm.procedureNotAllowed');
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    /** Documents that can be attached as procedures: the ones the person may see, and those already attached. */
    private function attachableDocuments(User $user, QualityForm $form)
    {
        $query = Document::with('documentType:id,name')->orderBy('code');

        if (! $user->hasRole(['Sistem Yöneticisi', 'Kalite Yöneticisi'])) {
            $attached = $form->procedures()->pluck('documents.id');
            $query->where(fn ($q) => $q->visibleTo($user)->orWhereIn('documents.id', $attached));
        }

        return $query->get(['id', 'code', 'name', 'document_type_id']);
    }
}

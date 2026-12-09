<?php

namespace App\Http\Controllers\QualityForm;

use App\Enums\Document\DocumentVersionStatus;
use App\Enums\QualityForm\FormFieldType;
use App\Enums\QualityForm\RuleOperator;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityFormVersion;
use App\Models\User;
use App\Services\QualityForm\QualityFormSchema;
use App\Services\QualityForm\QualityFormService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
            'documents' => Document::with('documentType:id,name')->orderBy('code')->get(['id', 'code', 'name', 'document_type_id']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'roles' => Role::orderBy('name')->get(['id', 'name']),
            'fieldTypes' => collect(FormFieldType::cases())->map(fn ($c) => ['id' => $c->value, 'label' => $c->label()]),
            'operators' => collect(RuleOperator::cases())->map(fn ($c) => ['id' => $c->value, 'label' => $c->label(), 'symbol' => $c->symbol(), 'needs_value' => $c->needsValue()]),
        ]);
    }

    public function update(Request $request, QualityForm $qualityForm): RedirectResponse
    {
        $procedures = $request->validate([
            'procedure_ids' => ['nullable', 'array'],
            'procedure_ids.*' => ['integer', 'distinct', 'exists:documents,id'],
        ])['procedure_ids'] ?? null;

        $qualityForm->update([
            ...$this->validateInfo($request, $qualityForm),
            'is_active' => $request->boolean('is_active', $qualityForm->is_active),
        ]);

        if ($procedures !== null || $request->has('procedure_ids')) {
            $before = $qualityForm->procedures()->pluck('code')->all();
            $qualityForm->procedures()->sync(
                collect($procedures ?? [])->values()->mapWithKeys(fn ($id, $i) => [$id => ['sort_order' => $i]])->all()
            );
            $after = $qualityForm->procedures()->pluck('code')->all();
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
}

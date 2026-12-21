<?php

namespace App\Http\Controllers\QualityForm;

use App\Enums\Document\DocumentActivityAction;
use App\Http\Controllers\Controller;
use App\Models\Document\Document;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\QualityForm\QualityPoint;
use App\Models\User;
use App\Services\Document\DocumentAccessService;
use App\Services\QualityForm\ProcedureAccessService;
use App\Services\QualityForm\QualityFormSchema;
use App\Services\QualityForm\QualityFormService;
use App\Support\ModulePermission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * The quality point terminal: a stripped-down screen for operators on the
 * line. They see only their points, the published forms distributed there,
 * the procedure document, and (if allowed) past records.
 */
class TerminalController extends Controller
{
    public function __construct(
        private QualityFormService $forms,
        private QualityFormSchema $schema,
        private ProcedureAccessService $procedureAccess,
        private DocumentAccessService $documentAccess,
    ) {}

    public function index(Request $request): Response|RedirectResponse
    {
        $points = $this->pointsFor($request->user());

        if ($points->count() === 1) {
            return redirect()->route('terminal.point', $points->first());
        }

        return Inertia::render('Modules/QualityForm/Terminal/IndexPage', [
            'points' => $points->map->only('id', 'code', 'name', 'description')->values(),
        ]);
    }

    public function point(Request $request, QualityPoint $qualityPoint): Response
    {
        $access = $this->access($request->user(), $qualityPoint);

        $forms = $qualityPoint->forms()
            ->where('is_active', true)
            ->whereNotNull('current_version_id')
            ->with('currentVersion:id,version', 'document:id,code,name')
            ->orderBy('code')
            ->get();

        $lastEntries = QualityMeasurement::where('quality_point_id', $qualityPoint->id)
            ->selectRaw('quality_form_id, max(measured_at) as last_at')
            ->groupBy('quality_form_id')
            ->pluck('last_at', 'quality_form_id');

        return Inertia::render('Modules/QualityForm/Terminal/PointPage', [
            'point' => $qualityPoint->only('id', 'code', 'name', 'description'),
            'forms' => $forms->map(fn (QualityForm $f) => [
                ...$f->only('id', 'code', 'name', 'description'),
                'version' => $f->currentVersion->version,
                'document' => $f->document->only('code', 'name'),
                'procedures' => $this->procedureList($request->user(), $qualityPoint, $f),
                'last_at' => $lastEntries[$f->id] ?? null,
            ]),
            'canViewHistory' => $access['history'],
            'pointCount' => $this->pointsFor($request->user())->count(),
        ]);
    }

    public function form(Request $request, QualityPoint $qualityPoint, QualityForm $qualityForm): Response
    {
        $access = $this->access($request->user(), $qualityPoint, $qualityForm);
        $qualityForm->load('currentVersion', 'document:id,code,name');

        $recent = QualityMeasurement::where('quality_point_id', $qualityPoint->id)
            ->where('quality_form_id', $qualityForm->id)
            ->where('user_id', $request->user()->id)
            ->latest('measured_at')
            ->take(5)
            ->get(['id', 'status', 'measured_at']);

        return Inertia::render('Modules/QualityForm/Terminal/EntryPage', [
            'point' => $qualityPoint->only('id', 'code', 'name'),
            'form' => [
                ...$qualityForm->only('id', 'code', 'name', 'description'),
                'version' => $qualityForm->currentVersion->version,
                'fields' => $qualityForm->currentVersion->fields,
                'document' => $qualityForm->document->only('code', 'name'),
                'procedures' => $this->procedureList($request->user(), $qualityPoint, $qualityForm),
            ],
            'recent' => $recent->map(fn ($m) => [
                'id' => $m->id,
                'status' => $m->status->value,
                'status_label' => $m->status->label(),
                'measured_at' => $m->measured_at,
            ]),
            'canViewHistory' => $access['history'],
        ]);
    }

    public function store(Request $request, QualityPoint $qualityPoint, QualityForm $qualityForm): RedirectResponse
    {
        $this->access($request->user(), $qualityPoint, $qualityForm);
        $version = $qualityForm->currentVersion;

        $data = $request->validate($this->schema->entryRules($version), [], $this->schema->entryAttributes($version));

        $measurement = $this->forms->record($qualityPoint, $qualityForm, $request->user(), $data['values'] ?? [], $data['note'] ?? null);

        session()->flash('message', $measurement->triggered_rules || $measurement->status->value !== 'ok'
            ? ['type' => 'warning', 'content' => __('messages.qualityMeasurement.savedNonconforming')]
            : ['type' => 'success', 'content' => __('messages.qualityMeasurement.saved')]);

        return redirect()->back();
    }

    public function history(Request $request, QualityPoint $qualityPoint, QualityForm $qualityForm): Response
    {
        $access = $this->access($request->user(), $qualityPoint, $qualityForm);
        abort_unless($access['history'], 403);

        $fields = $qualityForm->currentVersion->fields;

        $measurements = QualityMeasurement::where('quality_point_id', $qualityPoint->id)
            ->where('quality_form_id', $qualityForm->id)
            ->with('user:id,name', 'version:id,version')
            ->latest('measured_at')
            ->paginate(25)
            ->through(fn (QualityMeasurement $m) => [
                'id' => $m->id,
                'measured_at' => $m->measured_at,
                'user' => $m->user?->name,
                'version' => $m->version->version,
                'status' => $m->status->value,
                'status_label' => $m->status->label(),
                'values' => $m->values,
                'evaluations' => $m->evaluations,
                'note' => $m->note,
            ]);

        return Inertia::render('Modules/QualityForm/Terminal/HistoryPage', [
            'point' => $qualityPoint->only('id', 'code', 'name'),
            'form' => [...$qualityForm->only('id', 'code', 'name'), 'fields' => $fields],
            'tableData' => $measurements,
        ]);
    }

    /**
     * Streams a procedure file of the form inline, so the terminal can show
     * it inside its own viewer. Only approved documents are served, and only to
     * the people the form's attachment lets open it; the opening is written to
     * the document's access trail.
     */
    public function procedure(Request $request, QualityPoint $qualityPoint, QualityForm $qualityForm, Document $document): BinaryFileResponse|RedirectResponse
    {
        $user = $request->user();
        $this->access($user, $qualityPoint, $qualityForm);

        $document = $this->proceduresOf($qualityForm)->firstWhere('id', $document->id);
        abort_unless($document !== null, 404);
        abort_unless($this->procedureAccess->allows($user, $document, $document->pivot), 403, __('messages.qualityForm.procedureLocked'));

        $media = $document->publishedFile();
        abort_unless($media !== null, 404);

        $download = $request->boolean('download');
        $this->documentAccess->record(
            $document,
            $user,
            $download ? DocumentActivityAction::Downloaded : DocumentActivityAction::Viewed,
            $document->publishedVersion(),
            ['via' => 'quality-form', 'file' => $media->file_name, 'form' => $qualityForm->code, 'point' => $qualityPoint->code],
        );

        $path = $media->getPath();
        if (! is_file($path)) {
            return redirect()->away($media->getUrl());
        }

        $mime = $media->mime_type ?: 'application/octet-stream';
        if (str_starts_with($mime, 'text/')) {
            $mime .= '; charset=utf-8';
        }
        $disposition = $download ? 'attachment' : 'inline';

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition.'; filename="'.addslashes($media->file_name).'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * The documents shown as procedures: the ones assigned to the form (each
     * with its `pivot`: who may open it), or the form's own document when none
     * is assigned.
     *
     * @return Collection<int, Document>
     */
    private function proceduresOf(QualityForm $form): Collection
    {
        $assigned = $form->procedures()->with('documentType:id,name')->get();

        return $assigned->isNotEmpty() ? $assigned : collect([$form->document->loadMissing('documentType:id,name')]);
    }

    /** @return array<int, array<string, mixed>> */
    private function procedureList(User $user, QualityPoint $point, QualityForm $form): array
    {
        $list = [];
        foreach ($this->proceduresOf($form) as $d) {
            if (! $this->procedureAccess->allows($user, $d, $d->pivot ?? null)) {
                // The person may not open it: the tab says so, without telling which document it is
                $list[] = ['id' => $d->id, 'locked' => true, 'available' => false, 'code' => null, 'name' => null, 'type' => null, 'mime' => null, 'file_name' => null, 'url' => null];

                continue;
            }

            $media = $d->publishedFile();

            $list[] = [
                'id' => $d->id,
                'locked' => false,
                'code' => $d->code,
                'name' => $d->name,
                'type' => $d->documentType?->getAttribute('name'),
                'available' => $media !== null,
                'mime' => $media?->mime_type,
                'file_name' => $media?->file_name,
                'url' => route('terminal.procedure', [$point, $form, $d]),
            ];
        }

        return $list;
    }

    /** @return Collection<int, QualityPoint> */
    private function pointsFor(User $user)
    {
        $query = ModulePermission::allows($user, 'quality-point', 'update')
            ? QualityPoint::query()
            : $user->qualityPoints();

        return $query->where('quality_points.is_active', true)->orderBy('code')->get();
    }

    /**
     * Operators of the point may enter data; managers of quality points may
     * open any point (to check a form before distributing it).
     *
     * @return array{history: bool}
     */
    private function access(User $user, QualityPoint $point, ?QualityForm $form = null): array
    {
        abort_unless($point->is_active, 404);

        $assignment = $user->qualityPoints()->whereKey($point->id)->first();
        $isManager = ModulePermission::allows($user, 'quality-point', 'update');
        abort_unless($assignment || $isManager, 403);

        if ($form) {
            abort_unless(
                $form->is_active && $form->current_version_id && $point->forms()->whereKey($form->id)->exists(),
                404
            );
        }

        return [
            'history' => $isManager
                || ModulePermission::allows($user, 'quality-measurement', 'view')
                || (bool) $assignment?->pivot->can_view_history,
        ];
    }
}

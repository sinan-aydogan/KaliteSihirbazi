<?php

namespace App\Http\Controllers\QualityForm;

use App\Enums\QualityForm\RuleOperator;
use App\Http\Controllers\Controller;
use App\Models\Notification\NotificationRecipient;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\QualityForm\QualityPoint;
use App\Models\User;
use App\Services\QualityForm\QualityNonconformityService;
use App\Support\ModulePermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QualityMeasurementController extends Controller
{
    public function index(Request $request): Response
    {
        $measurements = $this->filtered($request)
            ->with('form:id,code,name', 'qualityPoint:id,code,name', 'user:id,name', 'version:id,version')
            ->latest('measured_at')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (QualityMeasurement $m) => [
                'id' => $m->id,
                'measured_at' => $m->measured_at,
                'form' => $m->form->only('id', 'code', 'name'),
                'point' => $m->qualityPoint->only('id', 'code', 'name'),
                'user' => $m->user?->name,
                'version' => $m->version->version,
                'status' => $m->status->value,
                'status_label' => $m->status->label(),
                'alerts' => count($m->triggered_rules ?? []),
            ]);

        return Inertia::render('Modules/QualityForm/Measurement/IndexPage', [
            'tableData' => $measurements,
            'filters' => $request->only('form', 'point', 'status', 'from', 'to'),
            'forms' => QualityForm::orderBy('code')->get(['id', 'code', 'name']),
            'points' => QualityPoint::orderBy('code')->get(['id', 'code', 'name']),
        ]);
    }

    public function show(Request $request, QualityMeasurement $qualityMeasurement): Response
    {
        abort_unless($this->canView($request->user(), $qualityMeasurement), 403);

        return Inertia::render('Modules/QualityForm/Measurement/ShowPage', [
            'measurement' => self::present($qualityMeasurement),
            'canOpenProblem' => ModulePermission::allows($request->user(), 'problem', 'create'),
        ]);
    }

    /** Open (or go to) the nonconformity record for this measurement. */
    public function openProblem(Request $request, QualityMeasurement $qualityMeasurement, QualityNonconformityService $nonconformities): RedirectResponse
    {
        $existed = $qualityMeasurement->problems()->exists();
        $problem = $nonconformities->open($qualityMeasurement, $request->user());

        if (! $existed) {
            session()->flash('message', ['type' => 'success', 'content' => __('messages.problem.openedFromMeasurement', ['problem' => $problem->code])]);
        }

        return redirect()->route('problem.show', $problem);
    }

    /** CSV of the filtered records, one column per form field, for audits and Excel. */
    public function export(Request $request): StreamedResponse
    {
        $request->validate(['form' => ['required', 'exists:quality_forms,id']]);
        $form = QualityForm::with('versions:id,quality_form_id,fields')->findOrFail($request->integer('form'));

        $columns = $form->versions->flatMap(fn ($v) => $v->fields)
            ->unique('key')
            ->mapWithKeys(fn ($f) => [$f['key'] => $f['label'].($f['unit'] ?? null ? " ({$f['unit']})" : '')]);

        $query = $this->filtered($request)->with('qualityPoint:id,code,name', 'user:id,name', 'version:id,version')->oldest('measured_at');

        return response()->streamDownload(function () use ($query, $columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tarih', 'Kalite Noktası', 'Giren', 'Form Sürümü', 'Durum', ...$columns->values(), 'Not'], ';');

            $query->chunk(500, function ($rows) use ($out, $columns) {
                foreach ($rows as $m) {
                    fputcsv($out, [
                        $m->measured_at->format('d.m.Y H:i'),
                        $m->qualityPoint->code.' '.$m->qualityPoint->name,
                        $m->user?->name,
                        $m->version->version,
                        $m->status->label(),
                        ...$columns->keys()->map(fn ($key) => self::csvValue($m->values[$key] ?? null)),
                        $m->note,
                    ], ';');
                }
            });

            fclose($out);
        }, "{$form->code}-olcumler.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array<string, mixed> */
    public static function present(QualityMeasurement $m): array
    {
        $m->loadMissing('form:id,code,name,document_id', 'form.document:id,code,name', 'qualityPoint:id,code,name', 'user:id,name', 'version.documentVersion:id,version');

        return [
            'id' => $m->id,
            'measured_at' => $m->measured_at,
            'status' => $m->status->value,
            'status_label' => $m->status->label(),
            'note' => $m->note,
            'user' => $m->user?->name,
            'form' => $m->form->only('id', 'code', 'name'),
            'document' => $m->form->document?->only('id', 'code', 'name'),
            'document_revision' => $m->version->documentVersion?->version,
            'point' => $m->qualityPoint->only('id', 'code', 'name'),
            'version' => $m->version->version,
            'problems' => $m->problems()->get(['id', 'code', 'status'])->map(fn ($p) => [
                'id' => $p->id,
                'code' => $p->code,
                'status_label' => $p->status->label(),
            ]),
            'fields' => collect($m->version->fields)->map(fn ($field) => [
                ...$field,
                'value' => $m->values[$field['key']] ?? null,
                'evaluation' => $m->evaluations[$field['key']]['result'] ?? null,
            ])->values(),
            'triggered_rules' => collect($m->triggered_rules ?? [])->map(function ($rule) use ($m) {
                $field = $m->version->field($rule['field']);
                $operator = RuleOperator::from($rule['operator']);
                $value = match (true) {
                    ! $operator->needsValue() => '',
                    is_bool($rule['value']) => $rule['value'] ? 'Uygun' : 'Uygun değil',
                    default => trim($rule['value'].' '.($field['unit'] ?? '')),
                };

                return [
                    'name' => $rule['name'] ?? null,
                    'condition' => trim(($field['label'] ?? $rule['field']).' '.$operator->symbol().' '.$value),
                    'message' => $rule['message'] ?? null,
                ];
            })->values(),
        ];
    }

    private function canView(User $user, QualityMeasurement $m): bool
    {
        return ModulePermission::allows($user, 'quality-measurement', 'view')
            || $m->user_id === $user->id
            || $user->qualityPoints()->whereKey($m->quality_point_id)->wherePivot('can_view_history', true)->exists()
            || NotificationRecipient::where('user_id', $user->id)
                ->whereHas('message', fn ($q) => $q->where('subject_type', $m->getMorphClass())->where('subject_id', $m->id))
                ->exists();
    }

    /** @return Builder<QualityMeasurement> */
    private function filtered(Request $request): Builder
    {
        return QualityMeasurement::query()
            ->when($request->integer('form'), fn ($q, $id) => $q->where('quality_form_id', $id))
            ->when($request->integer('point'), fn ($q, $id) => $q->where('quality_point_id', $id))
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->when($request->date('from'), fn ($q, $from) => $q->where('measured_at', '>=', $from->startOfDay()))
            ->when($request->date('to'), fn ($q, $to) => $q->where('measured_at', '<=', $to->endOfDay()));
    }

    private static function csvValue(mixed $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'Uygun' : 'Uygun değil',
            is_float($value) => str_replace('.', ',', (string) $value),
            default => (string) $value,
        };
    }
}

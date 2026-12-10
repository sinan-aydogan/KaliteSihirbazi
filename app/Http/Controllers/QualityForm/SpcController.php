<?php

namespace App\Http\Controllers\QualityForm;

use App\Http\Controllers\Controller;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityPoint;
use App\Services\QualityForm\SpcService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

/** SPC page: control charts and capability of a numeric quality form field. */
class SpcController extends Controller
{
    public function index(Request $request, SpcService $spc): Response
    {
        $request->validate([
            'form' => ['nullable', 'exists:quality_forms,id'],
            'field' => ['nullable', 'string', 'max:100'],
            'point' => ['nullable', 'exists:quality_points,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $forms = QualityForm::with('currentVersion:id,quality_form_id,fields')->orderBy('code')->get(['id', 'code', 'name', 'current_version_id']);
        $formOptions = $forms->map(fn (QualityForm $f) => [
            'id' => $f->id, 'label' => $f->code.' — '.$f->name,
            'fields' => array_map(fn ($x) => ['id' => $x['key'], 'label' => $x['label'].($x['unit'] ?? null ? ' ('.$x['unit'].')' : '')], $spc->numericFields($f)),
        ])->filter(fn ($f) => $f['fields'] !== [])->values();

        $from = Carbon::parse($request->input('from', today()->subMonths(3)->toDateString()));
        $to = Carbon::parse($request->input('to', today()->toDateString()));
        $result = null;
        $form = $request->filled('form') ? $forms->firstWhere('id', $request->integer('form')) : null;
        if ($form && $request->filled('field')) {
            $result = $spc->analyse($form, (string) $request->input('field'), $request->integer('point') ?: null, $from, $to);
        }

        return Inertia::render('Modules/QualityForm/Spc/IndexPage', [
            'forms' => $formOptions,
            'points' => QualityPoint::orderBy('code')->get(['id', 'code', 'name'])->map(fn ($p) => ['id' => $p->id, 'label' => $p->code.' — '.$p->name]),
            'filters' => ['form' => $form?->id, 'field' => $request->input('field'), 'point' => $request->integer('point') ?: null, 'from' => $from->toDateString(), 'to' => $to->toDateString()],
            'result' => $result,
            'rules' => SpcService::RULES,
        ]);
    }
}

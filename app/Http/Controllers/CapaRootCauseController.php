<?php

namespace App\Http\Controllers;

use App\Enums\CapaStatus;
use App\Models\Capa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Structured root cause analysis of a CAPA (ISO 9001 10.2.1 b): the 5 Whys
 * chain and the fishbone diagram with the 6M categories.
 */
class CapaRootCauseController extends Controller
{
    public const CATEGORIES = ['man', 'machine', 'method', 'material', 'measurement', 'environment'];

    public function update(Request $request, Capa $capa): RedirectResponse
    {
        abort_if(in_array($capa->status, [CapaStatus::ClosedEffective, CapaStatus::ClosedIneffective], true), 422, 'Kapalı DÖF değiştirilemez.');

        $rules = [
            'whys' => ['present', 'array', 'max:7'],
            'whys.*' => ['nullable', 'string', 'max:1000'],
            'fishbone' => ['present', 'array'],
            'root_cause' => ['nullable', 'string', 'max:5000'],
        ];
        foreach (self::CATEGORIES as $category) {
            $rules["fishbone.$category"] = ['nullable', 'array', 'max:15'];
            $rules["fishbone.$category.*"] = ['nullable', 'string', 'max:500'];
        }
        $data = $request->validate($rules);

        $clean = fn (?array $list) => array_values(array_filter(array_map(fn ($v) => trim((string) $v), $list ?? []), fn ($v) => $v !== ''));
        $analysis = [
            'whys' => $clean($data['whys']),
            'fishbone' => collect(self::CATEGORIES)->mapWithKeys(fn ($c) => [$c => $clean($data['fishbone'][$c] ?? [])])->all(),
        ];

        $capa->update([
            'root_cause_analysis' => $analysis,
            // The conclusion becomes the CAPA's root cause text
            'root_cause' => filled($data['root_cause'] ?? null) ? $data['root_cause'] : $capa->root_cause,
        ]);

        return back(303)->with('message', ['type' => 'success', 'content' => 'Kök neden analizi kaydedildi.']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** Turns electronic signatures for CAPA effectiveness verification on or off. */
class CapaSignatureSettingController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Modules/Capa/Setting/Signature/IndexPage', [
            'value' => Setting::where('code', 'capa_electronic_signature')->value('value') ?? 'off',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['value' => ['required', Rule::in(['on', 'off'])]]);
        Setting::updateOrCreate(['code' => 'capa_electronic_signature'], ['module' => 'capa', 'type' => 'string', 'value' => $data['value']]);

        return back()->with('message', ['type' => 'success', 'content' => 'Elektronik imza ayarı kaydedildi.']);
    }
}

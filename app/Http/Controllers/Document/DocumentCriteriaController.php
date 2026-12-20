<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\StoreDocumentCriteriaSetRequest;
use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentType;
use App\Services\Document\Ai\CriteriaTemplates;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/** Quality criteria sets: what the review agent judges a document on, and the pass mark. */
class DocumentCriteriaController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Modules/Document/Setting/CriteriaPage', [
            'sets' => DocumentCriteriaSet::with(['criteria', 'documentType:id,code,name'])->latest('id')->get()->map(fn (DocumentCriteriaSet $set) => [
                ...$set->only(['id', 'name', 'description', 'document_type_id', 'pass_score', 'version', 'is_active']),
                'document_type' => $set->documentType?->only(['id', 'code', 'name']),
                'criteria' => $set->criteria->map->only(['id', 'name', 'description', 'weight', 'is_mandatory', 'min_score'])->values(),
                'in_use' => DocumentApprovalRule::where('document_criteria_set_id', $set->id)->exists(),
            ]),
            'documentTypes' => DocumentType::orderBy('name')->get(['id', 'code', 'name']),
            'maxCriteria' => DocumentCriteriaSet::MAX_CRITERIA,
            'templates' => collect(CriteriaTemplates::all())->map(fn ($t, $key) => ['key' => $key, 'name' => $t['name']])->values(),
        ]);
    }

    public function store(StoreDocumentCriteriaSetRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $set = DocumentCriteriaSet::create([...collect($data)->except('criteria')->all(), 'created_by' => $request->user()->id]);
        $set->syncCriteria($data['criteria']);

        session()->flash('message', ['type' => 'success', 'content' => 'Kriter seti oluşturuldu.']);

        return redirect()->back();
    }

    public function update(StoreDocumentCriteriaSetRequest $request, DocumentCriteriaSet $documentCriteriaSet): RedirectResponse
    {
        $data = $request->validated();
        $documentCriteriaSet->update(collect($data)->except('criteria')->all());
        $documentCriteriaSet->syncCriteria($data['criteria']);

        session()->flash('message', ['type' => 'success', 'content' => 'Kriter seti güncellendi.']);

        return redirect()->back();
    }

    public function destroy(DocumentCriteriaSet $documentCriteriaSet): RedirectResponse
    {
        if (DocumentApprovalRule::where('document_criteria_set_id', $documentCriteriaSet->id)->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => 'Bu kriter seti bir otomatik onay kuralında kullanılıyor; önce kuralı silin.']);

            return redirect()->back();
        }

        $documentCriteriaSet->delete();
        session()->flash('message', ['type' => 'success', 'content' => 'Kriter seti silindi.']);

        return redirect()->back();
    }

    /** Adds one of the ready-made sets. */
    public function template(string $key): RedirectResponse
    {
        abort_unless(array_key_exists($key, CriteriaTemplates::all()), 404);

        CriteriaTemplates::create($key, auth()->user());
        session()->flash('message', ['type' => 'success', 'content' => 'Örnek kriter seti eklendi. Kurumunuza göre düzenleyebilirsiniz.']);

        return redirect()->back();
    }
}

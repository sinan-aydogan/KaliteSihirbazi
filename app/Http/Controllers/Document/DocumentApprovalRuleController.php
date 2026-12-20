<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\StoreDocumentApprovalRuleRequest;
use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentVersion;
use App\Services\Document\Ai\DocumentAiSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Rule sets that decide what happens to a scored document version, and the two switches (scoring, automatic approval). */
class DocumentApprovalRuleController extends Controller
{
    public function __construct(private readonly DocumentAiSettings $settings) {}

    public function index(): Response
    {
        return Inertia::render('Modules/Document/Setting/ApprovalRulePage', [
            'rules' => DocumentApprovalRule::with(['documentType:id,code,name', 'criteriaSet:id,name,pass_score,version'])->latest('id')->get(),
            'criteriaSets' => DocumentCriteriaSet::where('is_active', true)->orderBy('name')->get(['id', 'name', 'document_type_id', 'pass_score']),
            'documentTypes' => DocumentType::orderBy('name')->get(['id', 'code', 'name']),
            'switches' => ['scoring' => $this->settings->scoringEnabled(), 'auto_approval' => $this->settings->autoApprovalEnabled()],
            'stats' => [
                'auto_approved_today' => DocumentVersion::where('ai_decision', 'auto_approved')->where('updated_at', '>=', now()->startOfDay())->count(),
                'auto_approved_total' => DocumentVersion::where('ai_decision', 'auto_approved')->count(),
                'auto_returned_total' => DocumentVersion::where('ai_decision', 'auto_returned')->count(),
                'revoked_total' => DocumentVersion::where('ai_decision', 'ai_revoked')->count(),
                'daily_limit' => (int) config('ai.documents.auto_approve_daily_limit'),
            ],
        ]);
    }

    public function store(StoreDocumentApprovalRuleRequest $request): RedirectResponse
    {
        DocumentApprovalRule::create([...$request->validated(), 'created_by' => $request->user()->id]);

        return $this->say('Kural seti oluşturuldu.');
    }

    public function update(StoreDocumentApprovalRuleRequest $request, DocumentApprovalRule $documentApprovalRule): RedirectResponse
    {
        $documentApprovalRule->update($request->validated());

        return $this->say('Kural seti güncellendi.');
    }

    public function destroy(DocumentApprovalRule $documentApprovalRule): RedirectResponse
    {
        $documentApprovalRule->delete();

        return $this->say('Kural seti silindi.');
    }

    /** The switches. Turning automatic approval on or off is the emergency stop: off, every version goes to people. */
    public function switches(Request $request): RedirectResponse
    {
        $validated = $request->validate(['scoring' => 'sometimes|boolean', 'auto_approval' => 'sometimes|boolean']);

        if (array_key_exists('scoring', $validated)) {
            $this->settings->setScoring($validated['scoring']);
        }
        if (array_key_exists('auto_approval', $validated)) {
            $this->settings->setAutoApproval($validated['auto_approval']);
            \Log::info('Doküman otomatik onay anahtarı değişti.', ['on' => $validated['auto_approval'], 'user_id' => $request->user()->id]);
        }

        return $this->say('Ayar kaydedildi.');
    }

    private function say(string $content): RedirectResponse
    {
        session()->flash('message', ['type' => 'success', 'content' => $content]);

        return redirect()->back();
    }
}

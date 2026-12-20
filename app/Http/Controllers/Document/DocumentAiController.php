<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Jobs\ReviewDocumentVersionWithAi;
use App\Models\Document\DocumentVersion;
use App\Services\Document\Ai\DocumentAiReview;
use App\Services\Document\Ai\DocumentAiSettings;
use App\Services\Document\Ai\DocumentReviewScorer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/** The AI review of a document version: scoring it on request and taking back an approval the system gave. */
class DocumentAiController extends Controller
{
    public function __construct(private readonly DocumentAiReview $review, private readonly DocumentReviewScorer $scorer, private readonly DocumentAiSettings $settings) {}

    /** Scores the version (again). A version waiting for review is also decided on, as when it is submitted; any other only gets the card. */
    public function score(Request $request, DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('scoreWithAi', $documentVersion);

        if (! $this->settings->scoringEnabled()) {
            return $this->say('danger', 'Doküman yapay zeka değerlendirmesi şu anda kapalı.');
        }
        if (! $this->scorer->setFor($documentVersion)) {
            return $this->say('danger', 'Bu doküman tipi için etkin bir kalite kriter seti tanımlı değil (Doküman Ayarları > Kalite Kriterleri).');
        }

        ReviewDocumentVersionWithAi::start($documentVersion, $request->user());

        return $this->say('success', 'Yapay zeka değerlendirmesi başlatıldı; sonuç birkaç dakika içinde burada görünür.');
    }

    public function revoke(Request $request, DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('revokeAiApproval', $documentVersion);
        $validated = $request->validate(['reason' => 'required|string|max:1000']);

        try {
            $this->review->revoke($documentVersion, $request->user(), $validated['reason']);
        } catch (RuntimeException $e) {
            return $this->say('danger', $e->getMessage());
        }

        return $this->say('success', 'Yapay zeka onayı geri alındı; bir önceki onaylı revizyon yeniden yürürlükte.');
    }

    private function say(string $type, string $content): RedirectResponse
    {
        session()->flash('message', ['type' => $type, 'content' => $content]);

        return redirect()->back();
    }
}

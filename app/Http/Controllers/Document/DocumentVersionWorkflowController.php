<?php

namespace App\Http\Controllers\Document;

use App\Enums\Document\DocumentVersionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\RejectDocumentVersionRequest;
use App\Http\Requests\Document\ReviewDocumentVersionRequest;
use App\Jobs\ReviewDocumentVersionWithAi;
use App\Models\Document\DocumentVersion;
use App\Services\Document\Ai\DocumentAiReview;
use App\Services\Document\DocumentWorkflowService;
use App\Services\ElectronicSignatureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DocumentVersionWorkflowController extends Controller
{
    public function __construct(
        private readonly DocumentWorkflowService $documentWorkflowService,
        private readonly ElectronicSignatureService $signatures,
        private readonly DocumentAiReview $aiReview,
    ) {}

    public function submit(DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('submitForReview', $documentVersion);

        $response = $this->runWorkflowAction(
            fn () => $this->documentWorkflowService->submitForReview($documentVersion, auth()->user()),
            'messages.documentVersion.submitted',
        );

        // the AI review agent scores the version in the background; people can review meanwhile
        if ($documentVersion->fresh()->status === DocumentVersionStatus::InReview && $this->aiReview->applies($documentVersion)) {
            ReviewDocumentVersionWithAi::start($documentVersion, auth()->user());
        }

        return $response;
    }

    public function review(ReviewDocumentVersionRequest $request, DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('review', $documentVersion);
        $request->validate($this->signatures->rules('document'));

        return $this->runWorkflowAction(
            fn () => $this->signed($documentVersion, $request->boolean('approved') ? 'reviewed' : 'review_rejected', $request->validated('note'), fn () => $this->documentWorkflowService->review(
                $documentVersion,
                auth()->user(),
                $request->boolean('approved'),
                $request->validated('note'),
            )),
            'messages.documentVersion.reviewed',
        );
    }

    public function approve(Request $request, DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('approve', $documentVersion);
        $request->validate($this->signatures->rules('document'));

        return $this->runWorkflowAction(
            fn () => $this->signed($documentVersion, 'approved', null, fn () => $this->documentWorkflowService->approve($documentVersion, auth()->user())),
            'messages.documentVersion.approved',
        );
    }

    public function reject(RejectDocumentVersionRequest $request, DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('reject', $documentVersion);
        $request->validate($this->signatures->rules('document'));

        return $this->runWorkflowAction(
            fn () => $this->signed($documentVersion, 'rejected', $request->validated('reason'), fn () => $this->documentWorkflowService->reject($documentVersion, auth()->user(), $request->validated('reason'))),
            'messages.documentVersion.rejected',
        );
    }

    public function acknowledge(DocumentVersion $documentVersion): RedirectResponse
    {
        $this->authorize('acknowledge', $documentVersion);

        return $this->runWorkflowAction(
            fn () => $this->documentWorkflowService->acknowledge($documentVersion, auth()->user()),
            'messages.documentVersion.acknowledged',
        );
    }

    /** Runs the step and, when signatures are switched on, signs it in the same transaction. */
    private function signed(DocumentVersion $version, string $meaning, ?string $note, callable $step): mixed
    {
        return DB::transaction(function () use ($version, $meaning, $note, $step) {
            $result = $step();
            if ($this->signatures->required('document')) {
                $this->signatures->sign(request()->user(), $version, $meaning, $note, request());
            }

            return $result;
        });
    }

    /**
     * The Policy layer lets a global admin attempt any workflow action
     * regardless of the version's current state (their `before()` bypass
     * skips the state check baked into each ability). The service still
     * enforces valid transitions, so an admin acting on a stale/mismatched
     * state hits this guard instead of an uncaught 500.
     */
    private function runWorkflowAction(callable $action, string $successMessageKey): RedirectResponse
    {
        try {
            $action();
        } catch (RuntimeException $exception) {
            session()->flash('message', ['type' => 'danger', 'content' => $exception->getMessage()]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __($successMessageKey)]);

        return redirect()->back();
    }
}

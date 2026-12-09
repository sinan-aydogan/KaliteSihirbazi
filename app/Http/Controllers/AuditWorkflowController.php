<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompleteAuditRequest;
use App\Models\Audit;
use App\Services\Audit\AuditChecklistService;
use App\Services\Audit\AuditWorkflowService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AuditWorkflowController extends Controller
{
    public function __construct(
        private readonly AuditWorkflowService $auditWorkflowService,
        private readonly AuditChecklistService $auditChecklistService,
    ) {}

    public function start(Audit $audit)
    {
        return $this->runWorkflowAction(
            fn () => $this->auditWorkflowService->start($audit),
            'messages.audit.started',
        );
    }

    public function complete(CompleteAuditRequest $request, Audit $audit)
    {
        return $this->runWorkflowAction(
            // Answers still on screen are saved with the completion, so nothing typed is lost
            fn () => DB::transaction(function () use ($request, $audit) {
                $this->auditChecklistService->answerMany($audit, $request->validated('answers') ?? [], $request->user());
                $this->auditWorkflowService->complete($audit, $request->validated());
            }),
            'messages.audit.completed',
        );
    }

    public function cancel(Audit $audit)
    {
        return $this->runWorkflowAction(
            fn () => $this->auditWorkflowService->cancel($audit),
            'messages.audit.cancelled',
        );
    }

    private function runWorkflowAction(callable $action, string $successMessageKey)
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

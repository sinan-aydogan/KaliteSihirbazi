<?php

namespace App\Http\Controllers;

use App\Enums\NonconformityDisposition;
use App\Http\Requests\RecordImmediateActionRequest;
use App\Models\Problem;
use App\Services\Problem\ProblemWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class ProblemWorkflowController extends Controller
{
    public function __construct(private readonly ProblemWorkflowService $problemWorkflowService) {}

    public function recordImmediateAction(RecordImmediateActionRequest $request, Problem $problem)
    {
        return $this->runWorkflowAction(
            fn () => $this->problemWorkflowService->recordImmediateAction($problem, $request->validated('immediate_action'), auth()->user()),
            'messages.problem.immediateActionRecorded',
        );
    }

    public function markUnderReview(Problem $problem)
    {
        return $this->runWorkflowAction(
            fn () => $this->problemWorkflowService->markUnderReview($problem),
            'messages.problem.markedUnderReview',
        );
    }

    public function closeWithoutCapa(Problem $problem)
    {
        return $this->runWorkflowAction(
            fn () => $this->problemWorkflowService->closeWithoutCapa($problem),
            'messages.problem.closedWithoutCapa',
        );
    }

    public function close(Problem $problem)
    {
        return $this->runWorkflowAction(
            fn () => $this->problemWorkflowService->close($problem),
            'messages.problem.closed',
        );
    }

    public function recordDisposition(Request $request, Problem $problem)
    {
        $validated = $request->validate([
            'disposition' => ['required', Rule::enum(NonconformityDisposition::class)],
            'disposition_note' => ['nullable', 'string', 'max:2000'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
        ]);

        $disposition = NonconformityDisposition::from($validated['disposition']);
        if (! empty($validated['supplier_id'])) {
            $problem->supplier_id = (int) $validated['supplier_id'];
        }
        if ($disposition === NonconformityDisposition::ReturnToSupplier && ! $problem->supplier_id) {
            return back()->withErrors(['supplier_id' => __('messages.supplier.returnNeedsSupplier')]);
        }

        return $this->runWorkflowAction(
            fn () => $this->problemWorkflowService->recordDisposition(
                $problem,
                $disposition,
                $validated['disposition_note'] ?? null,
                $request->user(),
            ),
            'messages.problem.dispositionRecorded',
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

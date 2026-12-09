<?php

namespace App\Http\Controllers;

use App\Enums\ChecklistAnswerResult;
use App\Http\Requests\AnswerAuditChecklistAnswerRequest;
use App\Models\Audit;
use App\Models\AuditChecklistAnswer;
use App\Services\Audit\AuditChecklistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class AuditChecklistAnswerController extends Controller
{
    public function __construct(private readonly AuditChecklistService $auditChecklistService) {}

    public function update(AnswerAuditChecklistAnswerRequest $request, AuditChecklistAnswer $auditChecklistAnswer): RedirectResponse
    {
        try {
            $this->auditChecklistService->answer(
                $auditChecklistAnswer,
                $request->validated(),
                auth()->user(),
                $request->file('evidence', [])
            );
        } catch (RuntimeException $exception) {
            session()->flash('message', ['type' => 'danger', 'content' => $exception->getMessage()]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.auditChecklistAnswer.saved')]);

        return redirect()->back();
    }

    /** Saves every answer of the audit that was changed on screen. */
    public function updateMany(Request $request, Audit $audit): RedirectResponse
    {
        $data = $request->validate([
            'answers' => 'required|array',
            'answers.*.id' => 'required|integer',
            'answers.*.answer' => ['nullable', Rule::enum(ChecklistAnswerResult::class)],
            'answers.*.value' => 'nullable|string|max:5000',
            'answers.*.notes' => 'nullable|string|max:5000',
        ]);

        try {
            $count = $this->auditChecklistService->answerMany($audit, $data['answers'], $request->user());
        } catch (RuntimeException $exception) {
            session()->flash('message', ['type' => 'danger', 'content' => $exception->getMessage()]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.auditChecklistAnswer.savedMany', ['count' => $count])]);

        return redirect()->back();
    }
}

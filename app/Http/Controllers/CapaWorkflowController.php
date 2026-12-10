<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerifyCapaRequest;
use App\Models\Capa;
use App\Services\Capa\CapaWorkflowService;
use App\Services\ElectronicSignatureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CapaWorkflowController extends Controller
{
    public function __construct(
        private readonly CapaWorkflowService $capaWorkflowService,
        private readonly ElectronicSignatureService $signatures,
    ) {}

    public function submitForVerification(Capa $capa): RedirectResponse
    {
        return $this->runWorkflowAction(
            fn () => $this->capaWorkflowService->submitForVerification($capa),
            'messages.capa.submittedForVerification',
        );
    }

    public function verify(VerifyCapaRequest $request, Capa $capa): RedirectResponse
    {
        $request->validate($this->signatures->rules('capa'));

        return $this->runWorkflowAction(
            fn () => DB::transaction(function () use ($request, $capa) {
                $this->capaWorkflowService->verify(
                    $capa,
                    auth()->user(),
                    $request->boolean('is_effective'),
                    $request->validated('notes'),
                );
                if ($this->signatures->required('capa')) {
                    $this->signatures->sign($request->user(), $capa, $request->boolean('is_effective') ? 'verified_effective' : 'verified_ineffective', $request->validated('notes'), $request);
                }
            }),
            'messages.capa.verified',
        );
    }

    public function reopen(Capa $capa): RedirectResponse
    {
        return $this->runWorkflowAction(
            fn () => $this->capaWorkflowService->reopen($capa),
            'messages.capa.reopened',
        );
    }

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

<?php

namespace App\Http\Controllers;

use App\Enums\Supplier\SupplierApprovalStatus;
use App\Models\Supplier;
use App\Models\SupplierEvaluationCriterion;
use App\Services\Supplier\SupplierEvaluationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

/** Supplier evaluations, approval status, SCARs and the evaluation criteria (ISO 9001 8.4). */
class SupplierEvaluationController extends Controller
{
    public function __construct(private readonly SupplierEvaluationService $service) {}

    public function store(Request $request, Supplier $supplier): RedirectResponse
    {
        $data = $request->validate([
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'evaluated_at' => ['required', 'date'],
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.criterion_id' => ['required', 'integer', 'exists:supplier_evaluation_criteria,id'],
            'scores.*.score' => ['required', 'integer', 'between:1,5'],
            'scores.*.note' => ['nullable', 'string', 'max:1000'],
            'decision' => ['nullable', Rule::enum(SupplierApprovalStatus::class)],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        return $this->run(function () use ($supplier, $data, $request) {
            $evaluation = $this->service->evaluate($supplier, $data, $request->user());

            return __('messages.supplier.evaluated', ['code' => $evaluation->code, 'score' => rtrim(rtrim(number_format((float) $evaluation->total_score, 2, ',', ''), '0'), ','), 'grade' => $evaluation->grade]);
        });
    }

    public function approval(Request $request, Supplier $supplier): RedirectResponse
    {
        $data = $request->validate([
            'approval_status' => ['required', Rule::enum(SupplierApprovalStatus::class)],
            'approval_note' => ['nullable', 'string', 'max:2000'],
            'evaluation_period_months' => ['nullable', 'integer', 'between:1,60'],
            'next_evaluation_date' => ['nullable', 'date'],
        ]);

        return $this->run(function () use ($supplier, $data, $request) {
            $supplier->fill(array_filter([
                'evaluation_period_months' => $data['evaluation_period_months'] ?? null,
            ], fn ($v) => $v !== null));
            if (array_key_exists('next_evaluation_date', $data)) {
                $supplier->next_evaluation_date = $data['next_evaluation_date'];
            }
            $this->service->changeApproval($supplier, SupplierApprovalStatus::from($data['approval_status']), $data['approval_note'] ?? null, $request->user());

            return __('messages.supplier.approvalUpdated', ['supplier' => $supplier->name]);
        });
    }

    public function scar(Request $request, Supplier $supplier): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'responsible_id' => ['required', 'exists:users,id'],
            'due_date' => ['required', 'date'],
            'problem_id' => ['nullable', 'exists:problems,id'],
        ]);

        return $this->run(function () use ($supplier, $data, $request) {
            $capa = $this->service->requestScar($supplier, $data, $request->user());

            return __('messages.supplier.scarRequested', ['code' => $capa->code]);
        });
    }

    /* ---------- Criteria ---------- */

    public function criteria(): Response
    {
        return Inertia::render('Modules/BusinessManagement/Supplier/CriteriaPage', [
            'criteria' => SupplierEvaluationCriterion::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeCriterion(Request $request): RedirectResponse
    {
        SupplierEvaluationCriterion::create($this->criterionData($request));

        return $this->flash(__('messages.supplier.criterionSaved'));
    }

    public function updateCriterion(Request $request, SupplierEvaluationCriterion $criterion): RedirectResponse
    {
        $criterion->update($this->criterionData($request));

        return $this->flash(__('messages.supplier.criterionSaved'));
    }

    public function destroyCriterion(SupplierEvaluationCriterion $criterion): RedirectResponse
    {
        // Past evaluations keep the criterion's name and weight on their score rows
        $criterion->delete();

        return $this->flash(__('messages.supplier.criterionDeleted'));
    }

    /** @return array<string, mixed> */
    private function criterionData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'weight' => ['required', 'integer', 'between:1,100'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function run(callable $action): RedirectResponse
    {
        try {
            return $this->flash($action());
        } catch (RuntimeException $e) {
            return $this->flash($e->getMessage(), 'danger');
        }
    }

    private function flash(string $message, string $type = 'success'): RedirectResponse
    {
        session()->flash('message', ['type' => $type, 'content' => $message]);

        return redirect()->back();
    }
}

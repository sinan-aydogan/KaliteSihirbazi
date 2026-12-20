<?php

namespace App\Http\Controllers;

use App\Enums\NonconformityDisposition;
use App\Http\Requests\StoreProblemRequest;
use App\Http\Requests\UpdateProblemRequest;
use App\Models\AiAgent;
use App\Models\CustomerComplaint;
use App\Models\Department;
use App\Models\HumanResources\Education\EducationPlan;
use App\Models\Problem;
use App\Models\ProblemSourceType;
use App\Models\Risk;
use App\Models\Supplier;
use App\Models\User;
use App\Services\CustomerComplaint\CustomerComplaintWorkflowService;
use App\Services\Problem\ProblemWorkflowService;
use App\Services\Risk\RiskWorkflowService;
use Inertia\Inertia;

class ProblemController extends Controller
{
    public function __construct(
        private readonly ProblemWorkflowService $problemWorkflowService,
        private readonly RiskWorkflowService $riskWorkflowService,
        private readonly CustomerComplaintWorkflowService $customerComplaintWorkflowService,
    ) {}

    public function index()
    {
        $problems = $this->tableFilter(Problem::withCount('capas')->with(['detectedBy:id,name', 'department:id,name', 'problemSourceType:id,name']))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Modules/Problem/IndexPage', [
            'tableData' => $problems,
            'departments' => Department::all(['id', 'name']),
            'problemSourceTypes' => ProblemSourceType::orderBy('sort_order')->get(['id', 'name']),
            'suppliers' => Supplier::orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(StoreProblemRequest $request)
    {
        $problem = $this->problemWorkflowService->create($request->validated(), auth()->user());

        if ($problem->risk_id) {
            $this->riskWorkflowService->registerRealization(Risk::findOrFail($problem->risk_id), $problem);
        }

        if ($problem->customer_complaint_id) {
            $this->customerComplaintWorkflowService->linkProblem(CustomerComplaint::findOrFail($problem->customer_complaint_id), $problem);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.problem.created', ['problem' => $problem->code])]);

        return redirect()->back();
    }

    public function show(Problem $problem)
    {
        $problem->load([
            'detectedBy:id,name',
            'department:id,name',
            'capas.responsible:id,name',
            'audit:id,code,title',
            'checklistAnswer.question:id,question',
            'risk:id,code,title',
            'customerComplaint:id,code,title',
            'problemSourceType:id,name',
            'immediateActionBy:id,name',
            'trainings.educationPlan:id,name',
            'qualityMeasurement:id,quality_point_id,quality_form_id,measured_at,status',
            'qualityMeasurement.qualityPoint:id,code,name',
            'qualityMeasurement.form:id,code,name',
            'dispositionBy:id,name',
            'supplier:id,code,name,approval_status',
        ]);

        return Inertia::render('Modules/Problem/ShowPage', [
            'problem' => $problem,
            'aiAllowed' => AiAgent::accessibleFor('problem', auth()->user()),
            'users' => User::all(['id', 'name']),
            'educationPlans' => EducationPlan::where('end_date', '>=', now())->get(['id', 'name']),
            'dispositions' => NonconformityDisposition::options(),
            'suppliers' => Supplier::orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function edit(Problem $problem)
    {
        return response()->json($problem);
    }

    public function update(UpdateProblemRequest $request, Problem $problem)
    {
        $this->problemWorkflowService->update($problem, $request->validated());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.problem.updated', ['problem' => $problem->code])]);

        return redirect()->back();
    }

    public function destroy(Problem $problem)
    {
        if ($problem->capas()->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.problem.deletedError', ['problem' => $problem->code])]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.problem.deleted', ['problem' => $problem->code])]);

        $problem->delete();

        return redirect()->route('problem.index');
    }
}

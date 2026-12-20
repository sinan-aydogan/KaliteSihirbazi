<?php

namespace App\Http\Controllers;

use App\Enums\ProblemStatus;
use App\Http\Requests\StoreCapaRequest;
use App\Http\Requests\UpdateCapaRequest;
use App\Models\AiAgent;
use App\Models\Capa;
use App\Models\CapaSourceType;
use App\Models\HumanResources\Education\EducationPlan;
use App\Models\Problem;
use App\Models\Supplier;
use App\Models\User;
use App\Services\Capa\CapaWorkflowService;
use App\Services\ElectronicSignatureService;
use Inertia\Inertia;

class CapaController extends Controller
{
    public function __construct(private readonly CapaWorkflowService $capaWorkflowService) {}

    public function index()
    {
        $capas = $this->tableFilter(Capa::withCount('actions')->with(['responsible:id,name', 'openedBy:id,name', 'capaSourceType:id,name', 'problem:id,code']))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Modules/Capa/IndexPage', [
            'tableData' => $capas,
            'users' => User::all(['id', 'name']),
            'capaSourceTypes' => CapaSourceType::orderBy('sort_order')->get(['id', 'name']),
            // Nonconformities a CAPA can be raised for: the ones still open, plus any already linked
            'problems' => Problem::query()
                ->whereNotIn('status', [ProblemStatus::Closed, ProblemStatus::ClosedWithoutCapa])
                ->orWhereHas('capas')
                ->latest('id')
                ->get(['id', 'code', 'title']),
            'suppliers' => Supplier::orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(StoreCapaRequest $request)
    {
        $capa = $this->capaWorkflowService->create($request->validated(), auth()->user());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.capa.created', ['capa' => $capa->code])]);

        return redirect()->back();
    }

    public function show(Capa $capa)
    {
        $capa->load([
            'responsible:id,name',
            'openedBy:id,name',
            'problem:id,code,title',
            'supplier:id,code,name',
            'actions.responsible:id,name',
            'verifications.verifiedBy:id,name',
            'capaSourceType:id,name',
            'trainings.educationPlan:id,name',
        ]);

        return Inertia::render('Modules/Capa/ShowPage', [
            'capa' => $capa,
            'aiAllowed' => AiAgent::accessibleFor('capa', auth()->user()),
            'users' => User::all(['id', 'name']),
            'capaSourceTypes' => CapaSourceType::orderBy('sort_order')->get(['id', 'name']),
            'educationPlans' => EducationPlan::where('end_date', '>=', now())->get(['id', 'name']),
            'requiresSignature' => app(ElectronicSignatureService::class)->required('capa'),
            'signatures' => app(ElectronicSignatureService::class)->listFor($capa),
        ]);
    }

    public function edit(Capa $capa)
    {
        return response()->json($capa);
    }

    public function update(UpdateCapaRequest $request, Capa $capa)
    {
        $previousProblemId = $capa->problem_id;
        $capa->update($request->validated());

        if ($capa->problem_id && $capa->problem_id !== $previousProblemId) {
            $this->capaWorkflowService->linkedToProblem($capa);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.capa.updated', ['capa' => $capa->code])]);

        return redirect()->back();
    }

    public function destroy(Capa $capa)
    {
        if ($capa->actions()->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.capa.deletedError', ['capa' => $capa->code])]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.capa.deleted', ['capa' => $capa->code])]);

        $capa->delete();

        return redirect()->route('capa.index');
    }
}

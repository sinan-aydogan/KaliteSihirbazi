<?php

namespace App\Http\Controllers;

use App\Enums\Supplier\SupplierApprovalStatus;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use App\Models\SupplierEvaluationCriterion;
use App\Models\SupplierTag;
use App\Models\SupplierType;
use App\Models\User;
use App\Services\Supplier\SupplierEvaluationService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $query = Supplier::with('types', 'tags');
        if (request()->filled('approval_status')) {
            $query->where('approval_status', request('approval_status'));
        }
        if (request()->boolean('evaluation_due')) {
            $query->whereDate('next_evaluation_date', '<=', today()->addDays(30));
        }
        $suppliers = $this->tableFilter($query, [
            'types' => ['relation' => 'types', 'column' => 'name'],
            'tags' => ['relation' => 'tags', 'column' => 'name'],
        ])->latest('id')->paginate(10)->withQueryString();
        $supplierTypes = SupplierType::all();
        $supplierTags = SupplierTag::all();

        return Inertia::render('Modules/BusinessManagement/Supplier/IndexPage', [
            'tableData' => $suppliers,
            'supplierTypes' => $supplierTypes,
            'supplierTags' => $supplierTags,
            'approvalStatuses' => SupplierApprovalStatus::options(),
            'filters' => request()->only('approval_status', 'evaluation_due'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function store(StoreSupplierRequest $request)
    {
        $validated = $request->validated();
        $supplier = Supplier::create($validated);

        $supplier->types()->sync($validated['types'] ?? []);
        $supplier->tags()->sync($validated['tags'] ?? []);

        session()->flash('message', [
            'type' => 'success',
            'content' => __('messages.supplier.created', ['supplier' => $supplier->name]),
        ]);

        return redirect()->back()->with(['supplier' => $supplier]);
    }

    /** Supplier detail: approval status, evaluations, nonconformities, SCARs. */
    public function show(Supplier $supplier, SupplierEvaluationService $evaluations): Response
    {
        $supplier->load([
            'types:id,name',
            'tags:id,name',
            'approvalChangedBy:id,name',
            'evaluations.evaluator:id,name',
            'evaluations.scores',
            'problems' => fn ($q) => $q->latest('id')->limit(50)->select('id', 'code', 'title', 'status', 'severity', 'disposition', 'supplier_id', 'detected_date', 'created_at'),
            'capas' => fn ($q) => $q->latest('id')->limit(50)->with('responsible:id,name')->select('id', 'code', 'title', 'status', 'supplier_id', 'problem_id', 'responsible_id', 'due_date', 'created_at'),
            'complaints' => fn ($q) => $q->latest('id')->limit(50)->select('id', 'code', 'title', 'status', 'supplier_id', 'received_date'),
        ]);

        return Inertia::render('Modules/BusinessManagement/Supplier/ShowPage', [
            'supplier' => $supplier,
            'metrics' => $evaluations->metrics($supplier, now()->subYear(), now()),
            'criteria' => SupplierEvaluationCriterion::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(['id', 'name', 'description', 'weight']),
            'approvalStatuses' => SupplierApprovalStatus::options(),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        $supplier->load('types', 'tags');

        return response()->json($supplier);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $validated = $request->validated();
        $supplier->update($validated);

        $supplier->types()->sync($validated['types'] ?? []);
        $supplier->tags()->sync($validated['tags'] ?? []);

        session()->flash('message', [
            'type' => 'success',
            'content' => __('messages.supplier.updated', ['supplier' => $supplier->name]),
        ]);

        return redirect()->back()->with(['supplier' => $supplier]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier)
    {
        if ($supplier->complaints()->exists() || $supplier->problems()->exists() || $supplier->capas()->exists() || $supplier->evaluations()->exists()) {
            session()->flash('message', [
                'type' => 'danger',
                'content' => __('messages.supplier.deletedError', ['supplier' => $supplier->name]),
            ]);

            return redirect()->back();
        }

        try {
            $supplier->delete();

            session()->flash('message', [
                'type' => 'success',
                'content' => __('messages.supplier.deleted', ['supplier' => $supplier->name]),
            ]);

            return redirect()->back();
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'content' => __('messages.supplier.delete_failed', ['supplier' => $supplier->name]),
            ]);

            return redirect()->back();
        }
    }
}

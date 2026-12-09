<?php

namespace App\Http\Controllers\QualityForm;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityPoint;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class QualityPointController extends Controller
{
    public function index(): Response
    {
        $points = $this->tableFilter(
            QualityPoint::with('department:id,name', 'forms:id,code,name')
                ->withCount(['users', 'measurements'])
        )->orderBy('code')->paginate(15)->withQueryString();

        return Inertia::render('Modules/QualityForm/Point/IndexPage', [
            'tableData' => $points,
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'forms' => QualityForm::orderBy('code')->get(['id', 'code', 'name', 'current_version_id']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $point = QualityPoint::create($data['point']);
            $this->syncAssignments($point, $data);
        });

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityPoint.created')]);

        return redirect()->back();
    }

    public function edit(QualityPoint $qualityPoint): JsonResponse
    {
        $qualityPoint->load('forms:id', 'users:id');

        return response()->json([
            ...$qualityPoint->only('id', 'code', 'name', 'description', 'department_id', 'is_active'),
            'form_ids' => $qualityPoint->forms->pluck('id'),
            'user_ids' => $qualityPoint->users->pluck('id'),
            'history_user_ids' => $qualityPoint->users->filter(fn ($u) => $u->pivot->can_view_history)->pluck('id')->values(),
        ]);
    }

    public function update(Request $request, QualityPoint $qualityPoint): RedirectResponse
    {
        $data = $this->validated($request, $qualityPoint);

        DB::transaction(function () use ($qualityPoint, $data) {
            $qualityPoint->update($data['point']);
            $this->syncAssignments($qualityPoint, $data);
        });

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityPoint.updated')]);

        return redirect()->back();
    }

    public function destroy(QualityPoint $qualityPoint): RedirectResponse
    {
        if ($qualityPoint->measurements()->exists()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.qualityPoint.deletedError')]);

            return redirect()->back();
        }

        $qualityPoint->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.qualityPoint.deleted')]);

        return redirect()->back();
    }

    /** @return array{point: array<string, mixed>, form_ids: list<int>, user_ids: list<int>, history_user_ids: list<int>} */
    private function validated(Request $request, ?QualityPoint $point = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('quality_points', 'code')->ignore($point)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'is_active' => ['boolean'],
            'form_ids' => ['array'],
            'form_ids.*' => ['integer', 'exists:quality_forms,id'],
            'user_ids' => ['array'],
            'user_ids.*' => ['integer', 'exists:users,id'],
            'history_user_ids' => ['array'],
            'history_user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        return [
            'point' => [
                'code' => $data['code'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'department_id' => $data['department_id'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ],
            'form_ids' => array_map('intval', $data['form_ids'] ?? []),
            'user_ids' => array_map('intval', $data['user_ids'] ?? []),
            'history_user_ids' => array_map('intval', $data['history_user_ids'] ?? []),
        ];
    }

    /** @param  array{form_ids: list<int>, user_ids: list<int>, history_user_ids: list<int>}  $data */
    private function syncAssignments(QualityPoint $point, array $data): void
    {
        $point->forms()->sync($data['form_ids']);

        // Anyone allowed to see history is also an operator of the point.
        $userIds = array_unique([...$data['user_ids'], ...$data['history_user_ids']]);
        $point->users()->sync(collect($userIds)->mapWithKeys(fn ($id) => [
            $id => ['can_view_history' => in_array($id, $data['history_user_ids'], true)],
        ])->all());
    }
}

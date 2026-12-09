<?php

namespace App\Http\Controllers;

use App\Enums\Quality\ObjectiveFrequency;
use App\Enums\Quality\ObjectiveStatus;
use App\Enums\Quality\QualityIndicator;
use App\Models\Department;
use App\Models\QualityObjective;
use App\Models\QualityObjectiveMeasurement;
use App\Models\User;
use App\Services\Quality\QualityObjectiveService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

/** Quality objectives and their periodic measurements (ISO 9001 6.2, 9.1.3). */
class QualityObjectiveController extends Controller
{
    public function __construct(private readonly QualityObjectiveService $service) {}

    public function index(): Response
    {
        $objectives = $this->tableFilter(QualityObjective::with(['owner:id,name', 'department:id,name'])
            ->withCount(['measurements', 'measurements as achieved_count' => fn ($q) => $q->where('achieved', true)]))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $objectives->getCollection()->each(function ($o) {
            $latest = QualityObjectiveMeasurement::where('quality_objective_id', $o->getKey())->latest('period_start')->first();
            $o->setAttribute('latest_value', $latest?->value);
            $o->setAttribute('latest_achieved', $latest?->achieved);
        });

        return Inertia::render('Modules/QualityObjective/IndexPage', [
            'tableData' => $objectives,
            ...$this->formOptions(),
        ]);
    }

    public function create(): void
    {
        abort(404);
    }

    public function store(Request $request): RedirectResponse
    {
        $objective = QualityObjective::create($this->validated($request));
        $this->service->measureFinishedPeriods($objective);

        return $this->flash(__('messages.qualityObjective.created', ['code' => $objective->code]), redirect()->route('quality-objective.show', $objective));
    }

    public function show(QualityObjective $qualityObjective): Response
    {
        $objective = $qualityObjective->load(['owner:id,name', 'department:id,name', 'measurements.recordedBy:id,name', 'measurements.capa:id,code,status']);
        $byStart = $objective->measurements->keyBy(fn (QualityObjectiveMeasurement $m): string => $m->period_start->toDateString());
        $today = CarbonImmutable::today();

        $periods = collect($this->service->periods($objective))->map(function (array $p) use ($objective, $byStart, $today) {
            $measurement = $byStart->get($p['start']->toDateString());
            $current = $p['start']->lte($today) && $p['end']->gte($today);

            return [
                'start' => $p['start']->toDateString(),
                'end' => $p['end']->toDateString(),
                'finished' => $p['end']->lt($today),
                'current' => $current,
                'measurement' => $measurement,
                // What the system computes right now, as a preview for the running period
                'computed' => ($current || ! $measurement) && $p['start']->lte($today)
                    ? $this->service->computedValue($objective, $p['start'], $p['end']->gt($today) ? $today : $p['end'])
                    : null,
            ];
        })->values();

        return Inertia::render('Modules/QualityObjective/ShowPage', [
            'objective' => $objective,
            'periods' => $periods,
            ...$this->formOptions(),
        ]);
    }

    public function edit(QualityObjective $qualityObjective): JsonResponse
    {
        return response()->json($qualityObjective);
    }

    public function update(Request $request, QualityObjective $qualityObjective): RedirectResponse
    {
        $data = $this->validated($request);
        $qualityObjective->update($data);

        // A new target or direction changes which past values met it
        $qualityObjective->measurements()->get()->each(
            fn (QualityObjectiveMeasurement $m) => $m->update(['achieved' => $qualityObjective->meets((float) $m->value)])
        );

        return $this->flash(__('messages.qualityObjective.updated', ['code' => $qualityObjective->code]));
    }

    public function destroy(QualityObjective $qualityObjective): RedirectResponse
    {
        if ($qualityObjective->measurements()->exists()) {
            return $this->flash(__('messages.qualityObjective.deleteHasMeasurements', ['code' => $qualityObjective->code]), null, 'danger');
        }
        $qualityObjective->delete();

        return $this->flash(__('messages.qualityObjective.deleted', ['code' => $qualityObjective->code]), redirect()->route('quality-objective.index'));
    }

    public function measure(Request $request, QualityObjective $qualityObjective): RedirectResponse
    {
        $data = $request->validate([
            'period_start' => ['required', 'date'],
            'value' => ['required', 'numeric'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $measurement = $this->service->record($qualityObjective, $data, $request->user());
        } catch (RuntimeException $e) {
            return $this->flash($e->getMessage(), null, 'danger');
        }

        return $this->flash(__($measurement->achieved ? 'messages.qualityObjective.measuredAchieved' : 'messages.qualityObjective.measuredMissed'));
    }

    public function refresh(QualityObjective $qualityObjective): RedirectResponse
    {
        $count = $this->service->measureFinishedPeriods($qualityObjective);

        return $this->flash(__('messages.qualityObjective.refreshed', ['count' => $count]));
    }

    public function capa(Request $request, QualityObjectiveMeasurement $measurement): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'responsible_id' => ['required', 'exists:users,id'],
            'due_date' => ['required', 'date'],
        ]);

        try {
            $capa = $this->service->raiseCapa($measurement, $data, $request->user());
        } catch (RuntimeException $e) {
            return $this->flash($e->getMessage(), null, 'danger');
        }

        return $this->flash(__('messages.qualityObjective.capaRaised', ['code' => $capa->code]));
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'indicator' => ['required', Rule::enum(QualityIndicator::class)],
            'unit' => ['nullable', 'string', 'max:30'],
            'direction' => ['required', Rule::in(['higher', 'lower'])],
            'baseline' => ['nullable', 'numeric'],
            'target' => ['required', 'numeric'],
            'frequency' => ['required', Rule::enum(ObjectiveFrequency::class)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'plan' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', Rule::enum(ObjectiveStatus::class)],
        ]);
        $data['status'] ??= ObjectiveStatus::Active->value;
        $indicator = QualityIndicator::from($data['indicator']);
        if ($indicator->isAutomatic() && ! filled($data['unit'] ?? null)) {
            $data['unit'] = $indicator->unit();
        }

        return $data;
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'indicators' => QualityIndicator::options(),
            'frequencies' => ObjectiveFrequency::options(),
            'statuses' => ObjectiveStatus::options(),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ];
    }

    private function flash(string $message, ?RedirectResponse $to = null, string $type = 'success'): RedirectResponse
    {
        session()->flash('message', ['type' => $type, 'content' => $message]);

        return $to ?? redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\Quality\ManagementReviewStatus;
use App\Enums\Quality\ReviewDecisionCategory;
use App\Enums\Quality\ReviewDecisionStatus;
use App\Models\ManagementReview;
use App\Models\ManagementReviewDecision;
use App\Models\User;
use App\Services\Quality\ManagementReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

/** Management reviews (ISO 9001 9.3): inputs collected from the system, comments, decisions, minutes. */
class ManagementReviewController extends Controller
{
    public function __construct(private readonly ManagementReviewService $service) {}

    public function index(): Response
    {
        $reviews = $this->tableFilter(ManagementReview::with('chair:id,name')->withCount(['decisions', 'participants']))
            ->latest('review_date')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Modules/ManagementReview/IndexPage', [
            'tableData' => $reviews,
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): void
    {
        abort(404);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $review = ManagementReview::create([...collect($data)->except('participants')->all(), 'status' => ManagementReviewStatus::Draft]);
        $review->participants()->sync($data['participants'] ?? []);
        $this->service->collect($review);

        return $this->flash(__('messages.managementReview.created', ['code' => $review->code]), redirect()->route('management-review.show', $review));
    }

    public function show(ManagementReview $managementReview): Response
    {
        $managementReview->load([
            'chair:id,name', 'completedBy:id,name', 'participants:id,name',
            'decisions.responsible:id,name', 'decisions.capa:id,code,status',
        ]);

        return Inertia::render('Modules/ManagementReview/ShowPage', [
            'review' => $managementReview,
            'sections' => ManagementReviewService::SECTIONS,
            'categories' => ReviewDecisionCategory::options(),
            'decisionStatuses' => ReviewDecisionStatus::options(),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Printable minutes of the review. */
    public function print(ManagementReview $managementReview): Response
    {
        $managementReview->load([
            'chair:id,name', 'completedBy:id,name', 'participants:id,name',
            'decisions.responsible:id,name', 'decisions.capa:id,code,status',
        ]);

        return Inertia::render('Modules/ManagementReview/PrintPage', [
            'review' => $managementReview,
            'sections' => ManagementReviewService::SECTIONS,
            'categories' => ReviewDecisionCategory::options(),
            'decisionStatuses' => ReviewDecisionStatus::options(),
            'company' => (string) config('app.name'),
        ]);
    }

    public function edit(ManagementReview $managementReview): JsonResponse
    {
        return response()->json($managementReview->load('participants:id'));
    }

    public function update(Request $request, ManagementReview $managementReview): RedirectResponse
    {
        return $this->run(function () use ($request, $managementReview) {
            $this->service->assertDraft($managementReview);
            $data = $this->validated($request);
            $periodChanged = $managementReview->period_start->toDateString() !== $data['period_start'] || $managementReview->period_end->toDateString() !== $data['period_end'];
            $managementReview->update(collect($data)->except('participants')->all());
            $managementReview->participants()->sync($data['participants'] ?? []);
            if ($periodChanged) {
                $this->service->collect($managementReview);
            }

            return __('messages.managementReview.updated', ['code' => $managementReview->code]);
        });
    }

    public function destroy(ManagementReview $managementReview): RedirectResponse
    {
        if ($managementReview->isCompleted()) {
            return $this->flash(__('messages.managementReview.completedLocked'), null, 'danger');
        }
        $managementReview->delete();

        return $this->flash(__('messages.managementReview.deleted', ['code' => $managementReview->code]), redirect()->route('management-review.index'));
    }

    public function collect(ManagementReview $managementReview): RedirectResponse
    {
        return $this->run(function () use ($managementReview) {
            $this->service->collect($managementReview);

            return __('messages.managementReview.collected');
        });
    }

    public function notes(Request $request, ManagementReview $managementReview): RedirectResponse
    {
        $data = $request->validate([
            'input_notes' => ['nullable', 'array'],
            'input_notes.*' => ['nullable', 'string', 'max:10000'],
            'conclusion' => ['nullable', 'string', 'max:20000'],
        ]);

        return $this->run(function () use ($managementReview, $data) {
            $this->service->assertDraft($managementReview);
            $notes = collect((array) ($data['input_notes'] ?? []))->only(ManagementReviewService::SECTIONS)->filter(fn ($v) => filled($v))->all();
            $managementReview->update(['input_notes' => $notes, 'conclusion' => $data['conclusion'] ?? null]);

            return __('messages.managementReview.notesSaved');
        });
    }

    public function complete(Request $request, ManagementReview $managementReview): RedirectResponse
    {
        return $this->run(function () use ($request, $managementReview) {
            $this->service->complete($managementReview, $request->user());

            return __('messages.managementReview.completed', ['code' => $managementReview->code]);
        });
    }

    /* ---------- Decisions (9.3.3) ---------- */

    public function storeDecision(Request $request, ManagementReview $managementReview): RedirectResponse
    {
        $data = $this->decisionData($request);

        return $this->run(function () use ($managementReview, $data) {
            $this->service->assertDraft($managementReview);
            $managementReview->decisions()->create([...$data, 'status' => ReviewDecisionStatus::Open]);

            return __('messages.managementReview.decisionSaved');
        });
    }

    /** Decisions are followed up after the review is completed: status and result stay editable. */
    public function updateDecision(Request $request, ManagementReviewDecision $decision): RedirectResponse
    {
        $locked = $decision->review->isCompleted();
        $data = $locked
            ? $request->validate([
                'status' => ['required', Rule::enum(ReviewDecisionStatus::class)],
                'result' => ['nullable', 'string', 'max:5000'],
            ])
            : $this->decisionData($request, true);

        if (isset($data['status'])) {
            $data['completed_at'] = $data['status'] === ReviewDecisionStatus::Completed->value
                ? ($decision->completed_at ?? now())
                : null;
        }
        $decision->update($data);

        return $this->flash(__('messages.managementReview.decisionSaved'));
    }

    public function destroyDecision(ManagementReviewDecision $decision): RedirectResponse
    {
        return $this->run(function () use ($decision) {
            $this->service->assertDraft($decision->review);
            $decision->delete();

            return __('messages.managementReview.decisionDeleted');
        });
    }

    public function decisionCapa(Request $request, ManagementReviewDecision $decision): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
        ]);

        return $this->run(function () use ($request, $decision, $data) {
            $capa = $this->service->decisionToCapa($decision, $data, $request->user());

            return __('messages.managementReview.capaRaised', ['code' => $capa->code]);
        });
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'review_date' => ['required', 'date'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'chair_id' => ['nullable', 'exists:users,id'],
            'participants' => ['nullable', 'array'],
            'participants.*' => ['integer', 'exists:users,id'],
        ]);
    }

    /** @return array<string, mixed> */
    private function decisionData(Request $request, bool $withStatus = false): array
    {
        return $request->validate([
            'category' => ['required', Rule::enum(ReviewDecisionCategory::class)],
            'description' => ['required', 'string', 'max:5000'],
            'responsible_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            ...($withStatus ? [
                'status' => ['sometimes', Rule::enum(ReviewDecisionStatus::class)],
                'result' => ['nullable', 'string', 'max:5000'],
            ] : []),
        ]);
    }

    private function run(callable $action): RedirectResponse
    {
        try {
            return $this->flash($action());
        } catch (RuntimeException $e) {
            return $this->flash($e->getMessage(), null, 'danger');
        }
    }

    private function flash(string $message, ?RedirectResponse $to = null, string $type = 'success'): RedirectResponse
    {
        session()->flash('message', ['type' => $type, 'content' => $message]);

        return $to ?? redirect()->back();
    }
}

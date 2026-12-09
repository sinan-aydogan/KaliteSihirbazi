<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\Audit\AuditTrailPresenter;
use App\Support\ModulePermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The general audit trail: a system-wide list for administrators, and the
 * history of a single record shown on its detail page.
 */
class AuditTrailController extends Controller
{
    public function __construct(private AuditTrailPresenter $presenter) {}

    public function index(Request $request): Response
    {
        $aliases = collect(config('audit.models'))->pluck('alias')->all();
        $filters = $request->validate([
            'model' => ['nullable', Rule::in($aliases)],
            'record_id' => ['nullable', 'integer'],
            'user_id' => ['nullable', 'integer'],
            'event' => ['nullable', 'string', 'max:50'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $logs = AuditLog::query()
            ->when($filters['model'] ?? null, function ($q, $alias) use ($filters) {
                $class = AuditTrailPresenter::classForAlias($alias);
                // A record's history includes its child records (subject)
                $q->where(fn ($w) => $w->where('auditable_type', $class)->orWhere('subject_type', $class));
                if ($filters['record_id'] ?? null) {
                    $q->where(fn ($w) => $w
                        ->where(fn ($a) => $a->where('auditable_type', $class)->where('auditable_id', $filters['record_id']))
                        ->orWhere(fn ($s) => $s->where('subject_type', $class)->where('subject_id', $filters['record_id'])));
                }
            })
            ->when($filters['user_id'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filters['event'] ?? null, fn ($q, $e) => $q->where('event', $e))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->where('created_at', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->where('created_at', '<', now()->parse($d)->addDay()))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return Inertia::render('Setting/AuditTrail/IndexPage', [
            'logs' => [
                'data' => $this->presenter->present($logs->items()),
                'links' => $logs->linkCollection(),
                'total' => $logs->total(),
                'from' => $logs->firstItem(),
                'to' => $logs->lastItem(),
            ],
            'filters' => $filters,
            'models' => collect(config('audit.models'))->map(fn ($m) => ['id' => $m['alias'], 'label' => $m['label']])
                ->sortBy('label', SORT_LOCALE_STRING)->values(),
            'users' => User::orderBy('name')->get(['id', 'name'])->map(fn ($u) => ['id' => $u->id, 'label' => $u->name]),
            'events' => collect(__('audit.events'))->map(fn ($label, $id) => ['id' => $id, 'label' => $label])->unique('label')->values(),
        ]);
    }

    /** History of one record (and its child records), for its detail page. */
    public function show(Request $request, string $model, int $id): JsonResponse
    {
        $class = AuditTrailPresenter::classForAlias($model);
        abort_unless($class !== null, 404);

        $module = AuditTrailPresenter::config($class)['module'];
        abort_unless(
            ModulePermission::allows($request->user(), $module, 'view') || ModulePermission::allows($request->user(), 'audit-trail', 'view'),
            403
        );

        $logs = AuditLog::query()
            ->where(fn ($q) => $q
                ->where(fn ($s) => $s->where('subject_type', $class)->where('subject_id', $id))
                ->orWhere(fn ($a) => $a->where('auditable_type', $class)->where('auditable_id', $id)))
            ->latest('id')
            ->paginate(30);

        return response()->json([
            'data' => $this->presenter->present($logs->items()),
            'has_more' => $logs->hasMorePages(),
            'total' => $logs->total(),
        ]);
    }
}

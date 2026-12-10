<?php

namespace App\Http\Controllers\Register;

use App\Enums\CapaType;
use App\Http\Controllers\Controller;
use App\Models\Capa;
use App\Models\CapaSourceType;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Registers\RegisterRepository;
use App\Services\Capa\CapaWorkflowService;
use App\Support\ModulePermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

/**
 * List, form and detail page of every register (see App\Registers). The
 * register key comes from the route's defaults.
 */
class RegisterController extends Controller
{
    public function __construct(private readonly RegisterRepository $registers) {}

    public function index(Request $request): Response
    {
        $register = $this->register($request);
        $query = $register->model()::query()->with($register->with());

        $records = $this->tableFilter($register->scope($query, $this->user($request)))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $user = $this->user($request);

        return Inertia::render('Register/IndexPage', [
            'register' => $this->describe($register, $request),
            'tableData' => $records,
            'extra' => $register->indexData($register->scope($register->model()::query(), $user), $user),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $register = $this->register($request);
        $user = $this->user($request);
        $data = $register->prepare($request->validate($register->rules($register->canManage($user))), null, $user);

        $record = DB::transaction(function () use ($register, $data, $user) {
            $record = $register->model()::create($data);
            $register->saved($record, true, $user);

            return $record;
        });

        session()->flash('message', ['type' => 'success', 'content' => $register->singular().' kaydedildi.']);

        return redirect()->route($register->key().'.show', $record->getKey());
    }

    public function show(Request $request, string $id): Response
    {
        $register = $this->register($request);
        $record = $this->find($register, $request, $id);

        $extra = $register->showData($record, $this->user($request));
        if ($source = $register->capaSource()) {
            $extra['capas'] = Capa::query()
                ->where('capa_source_type_id', CapaSourceType::where('key', $source['key'])->value('id'))
                ->where('source_id', $record->getKey())
                ->with('responsible:id,name')
                ->get(['id', 'code', 'title', 'status', 'due_date', 'responsible_id']);
            $extra['capaTitle'] = $register->capaTitle($record);
            $extra['users'] = User::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return Inertia::render('Register/ShowPage', [
            'register' => $this->describe($register, $request),
            'record' => $record,
            'extra' => $extra,
        ]);
    }

    public function edit(Request $request, string $id): JsonResponse
    {
        $register = $this->register($request);

        return response()->json($this->find($register, $request, $id));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $register = $this->register($request);
        $record = $this->find($register, $request, $id);
        $user = $this->user($request);
        $data = $register->prepare($request->validate($register->rules($register->canManage($user))), $record, $user);

        DB::transaction(function () use ($register, $record, $data, $user) {
            $record->update($data);
            $register->saved($record, false, $user);
        });

        session()->flash('message', ['type' => 'success', 'content' => $register->singular().' güncellendi.']);

        return back(303);
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $register = $this->register($request);
        $record = $this->find($register, $request, $id);

        if ($reason = $register->deleteBlocker($record)) {
            session()->flash('message', ['type' => 'danger', 'content' => $reason]);

            return back(303);
        }

        $record->delete();
        session()->flash('message', ['type' => 'success', 'content' => $register->singular().' silindi.']);

        return redirect()->route($register->key().'.index');
    }

    /** Runs a record action of the register (approve, acknowledge, ...). */
    public function action(Request $request, string $id, string $action): RedirectResponse
    {
        $register = $this->register($request);
        $rules = $register->actions()[$action] ?? null;
        abort_if($rules === null, 404);
        $record = $this->find($register, $request, $id);
        $user = $this->user($request);
        abort_unless($register->canRunAction($action, $record, $user), 403);

        $data = $request->validate($rules);
        try {
            $message = DB::transaction(fn () => $register->runAction($action, $record, $data, $user));
        } catch (RuntimeException $e) {
            session()->flash('message', ['type' => 'danger', 'content' => $e->getMessage()]);

            return back(303);
        }
        session()->flash('message', ['type' => 'success', 'content' => $message ?: $register->singular().' güncellendi.']);

        return back(303);
    }

    /** Open a corrective action (DÖF) linked to the record. */
    public function raiseCapa(Request $request, string $id, CapaWorkflowService $capas): RedirectResponse
    {
        $register = $this->register($request);
        $source = $register->capaSource();
        abort_unless($source !== null, 404);
        abort_unless(ModulePermission::allows($this->user($request), 'capa', 'create'), 403);
        $record = $this->find($register, $request, $id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'type' => ['required', Rule::enum(CapaType::class)],
            'responsible_id' => ['required', 'exists:users,id'],
            'due_date' => ['required', 'date'],
        ]);

        $capa = $capas->create([
            ...$data,
            'description' => ($data['description'] ?? null) ?: $data['title'],
            'capa_source_type_id' => CapaSourceType::where('key', $source['key'])->value('id'),
            'source_id' => $record->getKey(),
        ], $this->user($request));

        session()->flash('message', ['type' => 'success', 'content' => "{$capa->code} DÖF kaydı açıldı."]);

        return back(303);
    }

    private function register(Request $request): Register
    {
        return $this->registers->get((string) $request->route()?->defaults['register']);
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function find(Register $register, Request $request, string $id): Model
    {
        $query = $register->model()::query()->with($register->with());

        return $register->scope($query, $this->user($request))->findOrFail($id);
    }

    /** @return array<string, mixed> */
    private function describe(Register $register, Request $request): array
    {
        $user = $this->user($request);

        return [
            'key' => $register->key(),
            'title' => $register->title(),
            'singular' => $register->singular(),
            'subtitle' => $register->subtitle(),
            'icon' => $register->icon(),
            'titleField' => $register->titleField(),
            'help' => $register->help(),
            'fields' => array_map(fn (Field $f) => $f->schema(), $register->fields()),
            'indexExtensions' => $register->indexExtensions(),
            'extensions' => [...$register->extensions(), ...($register->capaSource() ? ['LinkedCapas'] : [])],
            'meta' => $register->meta(),
            'can' => [
                'create' => ModulePermission::allows($user, $register->module(), 'create'),
                'update' => ModulePermission::allows($user, $register->module(), 'update'),
                'delete' => ModulePermission::allows($user, $register->module(), 'delete'),
            ],
        ];
    }
}

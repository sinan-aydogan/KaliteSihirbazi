<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Http\Controllers\Controller;
use App\Models\HumanResources\JobApplication\JobApplicationLookup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * CRUD of one option list under Modül Ayarları (interview types, invitation
 * methods, sources, negative-outcome reasons). Protected (seeded) rows can be
 * renamed but not deleted; rows in use cannot be deleted either.
 */
abstract class JobApplicationLookupController extends Controller
{
    /** @return class-string<JobApplicationLookup> */
    abstract protected function model(): string;

    /** Route prefix, e.g. "interview-type". */
    abstract protected function routeBase(): string;

    abstract protected function title(): string;

    /** @return array<string, mixed> extra validation rules */
    protected function extraRules(): array
    {
        return [];
    }

    public function index(): Response
    {
        $model = $this->model();

        return Inertia::render('Modules/HumanResources/JobApplication/Setting/LookupPage', [
            'tableData' => $this->tableFilter($model::query())->orderBy('sort_order')->orderBy('id')->paginate(10)->withQueryString(),
            'lookup' => [
                'title' => $this->title(),
                'routeBase' => $this->routeBase(),
                'hasChannel' => array_key_exists('channel', $this->extraRules()),
            ],
        ]);
    }

    public function create(): void
    {
        //
    }

    public function show(int $id): void
    {
        //
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $model = $this->model();

        $model::create([
            ...$data,
            'key' => $this->uniqueKey($data['name']),
            'is_protected' => false,
            'sort_order' => $data['sort_order'] ?? ($model::max('sort_order') + 1),
        ]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplicationLookup.created')]);

        return redirect()->back();
    }

    public function edit(int $id): JsonResponse
    {
        $model = $this->model();

        return response()->json($model::findOrFail($id));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $model = $this->model();
        $record = $model::findOrFail($id);
        $record->update($request->validate($this->rules()));

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplicationLookup.updated')]);

        return redirect()->back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $model = $this->model();
        $record = $model::findOrFail($id);

        if ($record->is_protected) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.jobApplicationLookup.deletedErrorProtected')]);

            return redirect()->back();
        }

        if ($record->isInUse()) {
            session()->flash('message', ['type' => 'danger', 'content' => __('messages.jobApplicationLookup.deletedError')]);

            return redirect()->back();
        }

        $record->delete();
        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplicationLookup.deleted')]);

        return redirect()->back();
    }

    /** @return array<string, mixed> */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            ...$this->extraRules(),
        ];
    }

    private function uniqueKey(string $name): string
    {
        $model = $this->model();
        $base = Str::slug($name, '_') ?: 'secenek';
        $key = $base;
        for ($n = 2; $model::where('key', $key)->exists(); $n++) {
            $key = "{$base}_{$n}";
        }

        return $key;
    }
}

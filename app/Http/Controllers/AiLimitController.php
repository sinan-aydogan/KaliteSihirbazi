<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\AiLimit;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/** Monthly AI limits (system, service, agent or user), with this month's usage next to each. */
class AiLimitController extends Controller
{
    public function index(): Response
    {
        $limits = AiLimit::orderBy('scope')->orderBy('id')->get()->map(function (AiLimit $limit) {
            $used = $limit->used();

            return [
                ...$limit->only(['id', 'scope', 'scope_id', 'max_requests', 'max_tokens', 'max_cost', 'warn_percent', 'block_at_limit', 'note', 'is_active']),
                'target' => $limit->targetLabel(),
                'used' => $used,
                'ratio' => round($limit->ratio($used), 4),
                'state' => $limit->state($used),
                'boosted' => $limit->boosted(),
                'boost_percent' => $limit->boosted() ? $limit->boost_percent : null,
                'boost_until' => $limit->boosted() ? $limit->boost_until->toIso8601String() : null,
                'effective' => ['requests' => $limit->effective('requests'), 'tokens' => $limit->effective('tokens'), 'cost' => $limit->effective('cost')],
            ];
        });

        return Inertia::render('Setting/Ai/Limit/IndexPage', [
            'limits' => $limits,
            'providers' => AiProvider::orderBy('name')->get(['id', 'name']),
            'agents' => AiAgent::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'currency' => config('ai.pricing.currency', 'USD'),
            'canBoost' => (bool) auth()->user()?->isSystemAdministrator(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        AiLimit::create($data + ['created_by_id' => $request->user()->id]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiLimit.created')]);

        return redirect()->back();
    }

    public function update(Request $request, AiLimit $aiLimit): RedirectResponse
    {
        $aiLimit->update($this->validated($request, $aiLimit));

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiLimit.updated')]);

        return redirect()->back();
    }

    public function destroy(AiLimit $aiLimit): RedirectResponse
    {
        $aiLimit->delete();

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiLimit.deleted')]);

        return redirect()->back();
    }

    /** A system administrator raises a limit for a while (e.g. 50 % for 3 days) instead of editing it. */
    public function boost(Request $request, AiLimit $aiLimit): RedirectResponse
    {
        abort_unless($request->user()->isSystemAdministrator(), 403);

        $data = $request->validate([
            'percent' => 'required|integer|min:10|max:500',
            'hours' => 'required|integer|min:1|max:720',
        ]);

        $aiLimit->update(['boost_percent' => $data['percent'], 'boost_until' => now()->addHours($data['hours'])]);
        AuditLog::record($aiLimit, 'limit_boosted', null, ['percent' => $data['percent'], 'hours' => $data['hours']]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.aiLimit.boosted')]);

        return redirect()->back();
    }

    public function clearBoost(Request $request, AiLimit $aiLimit): RedirectResponse
    {
        abort_unless($request->user()->isSystemAdministrator(), 403);

        $aiLimit->update(['boost_percent' => null, 'boost_until' => null]);

        session()->flash('message', ['type' => 'info', 'content' => __('messages.aiLimit.boostCleared')]);

        return redirect()->back();
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?AiLimit $limit = null): array
    {
        $data = $request->validate([
            'scope' => ['required', Rule::in(AiLimit::SCOPES)],
            'scope_id' => ['nullable', 'integer', 'required_unless:scope,global'],
            'max_requests' => 'nullable|integer|min:0',
            'max_tokens' => 'nullable|integer|min:0',
            'max_cost' => 'nullable|numeric|min:0',
            'warn_percent' => 'required|integer|min:1|max:100',
            'block_at_limit' => 'boolean',
            'note' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        if ($data['scope'] === 'global') {
            $data['scope_id'] = null;
        } else {
            $exists = match ($data['scope']) {
                'provider' => AiProvider::whereKey($data['scope_id'])->exists(),
                'agent' => AiAgent::whereKey($data['scope_id'])->exists(),
                default => User::whereKey($data['scope_id'])->exists(),
            };
            if (! $exists) {
                throw ValidationException::withMessages(['scope_id' => 'Seçilen kayıt bulunamadı.']);
            }
        }

        if (($data['max_requests'] ?? null) === null && ($data['max_tokens'] ?? null) === null && ($data['max_cost'] ?? null) === null) {
            throw ValidationException::withMessages(['max_requests' => 'En az bir üst sınır (istek, token veya maliyet) girilmelidir.']);
        }

        $duplicate = AiLimit::where('scope', $data['scope'])->where('scope_id', $data['scope_id'])->when($limit, fn ($q) => $q->where('id', '!=', $limit->id))->exists();
        if ($duplicate) {
            throw ValidationException::withMessages(['scope' => 'Bu kapsam için zaten bir limit tanımlı.']);
        }

        return $data;
    }
}

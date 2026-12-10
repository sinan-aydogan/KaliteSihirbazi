<?php

use App\Models\Context\ContextIssue;
use App\Models\Context\InterestedParty;
use App\Models\User;
use App\Registers\Context\InterestedPartyRegister;
use App\Services\Ims\ImsMetrics;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
});

test('swot sets internal or external and the list shows the matrix', function () {
    $this->actingAs($this->manager)->post(route('context-issue.store'), [
        'title' => 'Nitelikli kaynakçı bulmak zor', 'origin' => 'internal', 'swot' => 'threat', 'pestle' => 'social', 'scope' => 'integrated', 'impact' => 'high', 'is_active' => true,
    ])->assertRedirect();
    $this->post(route('context-issue.store'), [
        'title' => 'Deneyimli ekip', 'origin' => 'external', 'swot' => 'strength', 'pestle' => 'economic', 'scope' => 'quality', 'impact' => 'medium', 'is_active' => true,
    ])->assertRedirect();

    $threat = ContextIssue::where('swot', 'threat')->firstOrFail();
    $strength = ContextIssue::where('swot', 'strength')->firstOrFail();
    expect($threat->origin)->toBe('external')->and($threat->pestle)->toBe('social')->and($threat->review_date)->not->toBeNull()
        ->and($strength->origin)->toBe('internal')->and($strength->pestle)->toBeNull();

    $this->get(route('context-issue.index'))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('register.indexExtensions', ['SwotMatrix'])
        ->where('extra.swot.3.items.0.title', 'Nitelikli kaynakçı bulmak zor')
        ->where('extra.swot.0.items.0.title', 'Deneyimli ekip'));
});

test('interested party strategy comes from influence and interest', function () {
    expect(InterestedPartyRegister::strategy('high', 'high'))->toBe('manage_closely')
        ->and(InterestedPartyRegister::strategy('high', 'low'))->toBe('keep_satisfied')
        ->and(InterestedPartyRegister::strategy('medium', 'high'))->toBe('keep_informed')
        ->and(InterestedPartyRegister::strategy('low', 'medium'))->toBe('monitor');

    $this->actingAs($this->manager)->post(route('interested-party.store'), [
        'name' => 'Ana müşteri', 'category' => 'customer', 'origin' => 'external', 'scope' => 'quality', 'needs' => 'Zamanında, PPM < 50',
        'influence' => 'high', 'interest' => 'high', 'strategy' => 'monitor', 'is_active' => true,
    ])->assertRedirect();
    expect(InterestedParty::firstOrFail()->strategy)->toBe('manage_closely');

    $this->get(route('interested-party.index'))->assertInertia(fn (AssertableInertia $p) => $p->where('extra.grid.0.items.0.name', 'Ana müşteri'));
    expect(app(ImsMetrics::class)->contextSummary(now()->subMonth(), now())['parties_added'])->toBe(1);
});

test('employees do not see the context registers', function () {
    $worker = User::factory()->create();
    $worker->assignRole(RoleTemplates::defaultEmployeeRole());

    $this->actingAs($worker)->get(route('context-issue.index'))->assertForbidden();
    $this->get(route('interested-party.index'))->assertForbidden();
});

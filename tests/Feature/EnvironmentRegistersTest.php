<?php

use App\Enums\Quality\QualityIndicator;
use App\Models\Compliance\LegalRequirement;
use App\Models\Environment\EnvironmentalAspect;
use App\Models\Environment\ResourceConsumption;
use App\Models\Environment\WasteRecord;
use App\Models\Ohs\OhsIncident;
use App\Models\User;
use App\Services\Ims\ImsMetrics;
use App\Services\Quality\QualityIndicatorCalculator;
use Carbon\CarbonImmutable;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->user = User::factory()->create();
    $this->user->assignRole('Çevre Sorumlusu');
});

test('aspect significance comes from the score or a legal requirement', function () {
    $this->actingAs($this->user)->post(route('environmental-aspect.store'), [
        'activity' => 'Boyahane', 'aspect' => 'VOC emisyonu', 'impact' => 'Hava kirliliği', 'condition' => 'normal',
        'severity' => 3, 'probability' => 3, 'frequency' => 3, 'status' => 'open',
    ])->assertRedirect();
    $law = LegalRequirement::create(['title' => 'Hava Kalitesi Yönetmeliği', 'scope' => 'environment', 'type' => 'regulation', 'compliance_status' => 'compliant', 'evaluation_interval_months' => 12]);
    $this->post(route('environmental-aspect.store'), [
        'activity' => 'Kazan', 'aspect' => 'Baca gazı', 'impact' => 'Hava kirliliği', 'condition' => 'normal', 'legal_requirement_id' => $law->id,
        'severity' => 1, 'probability' => 2, 'frequency' => 2, 'status' => 'open',
    ])->assertRedirect();

    [$voc, $boiler] = EnvironmentalAspect::orderBy('id')->get();
    expect($voc->score)->toBe(27)->and($voc->significant)->toBeTrue()
        ->and($boiler->score)->toBe(4)->and($boiler->significant)->toBeTrue();

    $this->get(route('environmental-aspect.show', $boiler->id))->assertInertia(fn (AssertableInertia $p) => $p->where('record.legal_requirement.title', 'Hava Kalitesi Yönetmeliği'));
});

test('a waste code ending in a star is hazardous and long storage reaches the start page', function () {
    $this->actingAs($this->user)->post(route('waste.store'), [
        'waste_code' => '150110*', 'waste_name' => 'Kontamine ambalaj', 'category' => 'packaging', 'quantity' => 120, 'unit' => 'kg', 'stored_at' => today()->subMonths(6)->toDateString(),
    ])->assertRedirect();
    $this->post(route('waste.store'), ['waste_code' => 'abc', 'waste_name' => 'x', 'category' => 'other', 'quantity' => 1, 'unit' => 'kg', 'stored_at' => today()->toDateString()])
        ->assertSessionHasErrors('waste_code');

    $waste = WasteRecord::firstOrFail();
    expect($waste->hazardous)->toBeTrue()->and($waste->waste_code)->toBe('15 01 10*');

    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.waste', 1));
});

test('consumption is stored for the month with the unit of the resource', function () {
    $this->actingAs($this->user)->post(route('consumption.store'), ['period' => '2026-11-17', 'resource' => 'electricity', 'quantity' => 18250.5, 'cost' => 54000])->assertRedirect();

    $c = ResourceConsumption::firstOrFail();
    expect($c->period->toDateString())->toBe('2026-11-01')->and($c->unit)->toBe('kWh');
});

test('OHS and environment figures feed indicators and the management review', function () {
    OhsIncident::create(['type' => 'accident', 'title' => 'Kaza', 'occurred_at' => '2026-03-10 09:00', 'description' => 'x', 'lost_days' => 4, 'sgk_notified_at' => '2026-03-11']);
    OhsIncident::create(['type' => 'near_miss', 'title' => 'Ramak', 'occurred_at' => '2026-03-12 09:00', 'description' => 'x']);
    WasteRecord::create(['waste_code' => '15 01 10*', 'waste_name' => 'Ambalaj', 'category' => 'packaging', 'hazardous' => true, 'quantity' => 0.5, 'unit' => 'ton', 'stored_at' => '2026-03-01', 'disposed_at' => '2026-03-20', 'disposal_method' => 'recycling']);
    WasteRecord::create(['waste_code' => '20 03 01', 'waste_name' => 'Evsel', 'category' => 'domestic', 'hazardous' => false, 'quantity' => 500, 'unit' => 'kg', 'stored_at' => '2026-03-02', 'disposed_at' => '2026-03-20', 'disposal_method' => 'landfill']);
    ResourceConsumption::create(['period' => '2026-03-01', 'resource' => 'electricity', 'quantity' => 1000, 'unit' => 'kWh']);
    LegalRequirement::create(['title' => 'A', 'scope' => 'ohs', 'type' => 'law', 'compliance_status' => 'compliant', 'evaluation_interval_months' => 12]);
    LegalRequirement::create(['title' => 'B', 'scope' => 'environment', 'type' => 'law', 'compliance_status' => 'non_compliant', 'evaluation_interval_months' => 12]);

    $calc = app(QualityIndicatorCalculator::class);
    $from = CarbonImmutable::parse('2026-03-01');
    $to = CarbonImmutable::parse('2026-03-31');
    $I = QualityIndicator::class;
    expect($calc->value($I::WorkAccidentCount, $from, $to))->toBe(1.0)
        ->and($calc->value($I::LostWorkDays, $from, $to))->toBe(4.0)
        ->and($calc->value($I::WasteQuantity, $from, $to))->toBe(1000.0)
        ->and($calc->value($I::HazardousWasteQuantity, $from, $to))->toBe(500.0)
        ->and($calc->value($I::RecycledWasteRate, $from, $to))->toBe(50.0)
        ->and($calc->value($I::ElectricityConsumption, $from, $to))->toBe(1000.0)
        ->and($calc->value($I::WaterConsumption, $from, $to))->toBeNull()
        ->and($calc->value($I::LegalComplianceRate, $from, $to))->toBe(50.0);

    $ims = app(ImsMetrics::class);
    expect($ims->ohsSummary($from, $to))->toMatchArray(['accidents' => 1, 'near_misses' => 1, 'lost_days' => 4, 'sgk_late' => 0])
        ->and($ims->environmentSummary($from, $to)['consumption'])->toBe(['Elektrik (kWh)' => 1000.0])
        ->and($ims->legalSummary()['non_compliant'])->toBe(1);
});

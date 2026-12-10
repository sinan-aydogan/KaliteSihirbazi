<?php

use App\Enums\Quality\QualityIndicator;
use App\Models\Customer;
use App\Models\Customer\CustomerSurvey;
use App\Models\User;
use App\Services\Quality\QualityIndicatorCalculator;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
    $this->customer = Customer::create(['name' => 'Test Müşteri']);
});

test('average and nps group are computed; summary and indicators follow', function () {
    $post = fn (array $data) => $this->actingAs($this->manager)->post(route('customer-survey.store'), [
        'customer_id' => $this->customer->id, 'survey_date' => today()->toDateString(), 'channel' => 'email', ...$data,
    ])->assertSessionHasNoErrors();

    $post(['score_quality' => 5, 'score_delivery' => 4, 'score_price' => 3, 'nps' => 9, 'average' => 1, 'nps_group' => 'detractor']);
    $post(['score_quality' => 2, 'score_delivery' => 3, 'nps' => 5]);
    $post(['score_quality' => 4, 'nps' => 8]);

    $first = CustomerSurvey::orderBy('id')->firstOrFail();
    expect($first->average)->toBe(4.0)->and($first->nps_group)->toBe('promoter');

    // averages: 4.0, 2.5, 4.0 => 3.5; NPS: 1 promoter, 1 detractor of 3 => 0
    $this->get(route('customer-survey.index'))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('extra.count', 3)->where('extra.average', 3.5)->where('extra.nps', 0)
        ->where('extra.criteria.0.average', 3.67));

    $calc = app(QualityIndicatorCalculator::class);
    expect($calc->value(QualityIndicator::CustomerSatisfactionScore, today()->subMonth(), today()))->toBe(3.5)
        ->and($calc->value(QualityIndicator::NetPromoterScore, today()->subMonth(), today()))->toBe(0.0);
});

test('scores outside 1-5 are refused', function () {
    $this->actingAs($this->manager)->post(route('customer-survey.store'), [
        'customer_id' => $this->customer->id, 'survey_date' => today()->toDateString(), 'channel' => 'email', 'score_quality' => 6, 'nps' => 11,
    ])->assertSessionHasErrors(['score_quality', 'nps']);
});

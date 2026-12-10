<?php

use App\Models\MeasurementDevice\MeasurementDevice;
use App\Models\Msa\MsaStudy;
use App\Models\User;
use App\Services\Quality\GageRrService;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
    $this->device = MeasurementDevice::create(['code' => 'KMP-01']);
});

/** 2 operators x 2 parts x 2 trials; every range 0.2, operator means 1.6 / 1.7, part means 1.15 / 2.15 */
function msaData(): array
{
    return [
        [[1.0, 1.2], [2.0, 2.2]],
        [[1.1, 1.3], [2.1, 2.3]],
    ];
}

test('gauge r&r follows the average and range method', function () {
    $r = app(GageRrService::class)->analyse(msaData(), 2, 2, 2, 6.0);

    $ev = 0.2 * 0.8862;
    $pv = 1.0 * 0.7071;
    expect(round($r['ev'], 5))->toBe(round($ev, 5))
        ->and($r['av'])->toBe(0.0) // (0.1 x K2)^2 is smaller than EV^2/(n r)
        ->and(round($r['grr'], 5))->toBe(round($ev, 5))
        ->and(round($r['pv'], 5))->toBe(round($pv, 5))
        ->and($r['grr_pct'])->toBe(round(100 * $ev / sqrt($ev ** 2 + $pv ** 2), 2))
        ->and($r['grr_tol_pct'])->toBe(round(100 * 6 * $ev / 6, 2))
        ->and($r['ndc'])->toBe(5)
        ->and($r['judged_on'])->toBe('tolerance')
        ->and($r['decision'])->toBe('conditional');

    expect(app(GageRrService::class)->analyse([[[1, null]]], 2, 2, 2, null))->toBeNull();
});

test('a study is created, measured and judged', function () {
    $this->actingAs($this->manager)->post(route('msa-study.store'), [
        'title' => 'Kumpas GR&R', 'measurement_device_id' => $this->device->id, 'characteristic' => 'Çap',
        'operator_count' => 2, 'part_count' => 2, 'trial_count' => 2, 'operator_names' => 'Ali, Ayşe',
        'grr_percent' => 1, 'decision' => 'acceptable',
    ])->assertSessionHasNoErrors();
    $study = MsaStudy::sole();
    expect($study->decision)->toBeNull()->and($study->grr_percent)->toBeNull();

    $this->post(route('msa-study.action', ['id' => $study->id, 'action' => 'measurements']), ['measurements' => msaData()])
        ->assertSessionHasNoErrors();
    $study->refresh();
    expect($study->decision)->toBe('conditional') // judged on total variation: 24.3 %
        ->and((float) $study->grr_percent)->toBe(24.31);

    // A tolerance turns the judgement to the tolerance
    $this->put(route('msa-study.update', $study->id), [...$study->only('title', 'measurement_device_id', 'operator_count', 'part_count', 'trial_count'), 'tolerance' => 1])
        ->assertSessionHasNoErrors();
    expect($study->refresh()->decision)->toBe('unacceptable');

    $this->get(route('msa-study.show', $study->id))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('extra.operators', ['Ali', 'Ayşe'])->where('extra.results.ndc', 5));
});

test('production staff can only view studies', function () {
    $study = MsaStudy::create(['title' => 'X', 'measurement_device_id' => $this->device->id, 'operator_count' => 2, 'part_count' => 2, 'trial_count' => 2]);
    $viewer = User::factory()->create();
    $viewer->givePermissionTo('msa-study.view');

    $this->actingAs($viewer)->get(route('msa-study.show', $study->id))->assertOk();
    $this->post(route('msa-study.action', ['id' => $study->id, 'action' => 'measurements']), ['measurements' => msaData()])->assertForbidden();
});

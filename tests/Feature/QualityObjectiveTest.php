<?php

use App\Enums\Quality\ObjectiveFrequency;
use App\Enums\Quality\QualityIndicator;
use App\Models\Capa;
use App\Models\Notification\NotificationMessage;
use App\Models\Problem;
use App\Models\QualityObjective;
use App\Models\QualityObjectiveMeasurement;
use App\Models\User;
use App\Services\Quality\QualityObjectiveService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Notification;

function objective(array $attributes = []): QualityObjective
{
    return QualityObjective::create([
        'title' => 'Müşteri şikâyetlerini azaltmak',
        'indicator' => 'manual',
        'unit' => 'adet',
        'direction' => 'lower',
        'target' => 5,
        'frequency' => 'quarterly',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        ...$attributes,
    ]);
}

function objectiveProblem(string $date): Problem
{
    return Problem::create([
        'title' => 'Uygunsuzluk '.$date,
        'description' => 'Test',
        'problem_source_type_id' => problemSourceTypeId('internal'),
        'severity' => 'low',
        'detected_by_id' => User::factory()->create()->id,
        'detected_date' => $date,
    ]);
}

test('an objective gets a code and its periods follow the frequency', function () {
    $objective = objective();
    $periods = app(QualityObjectiveService::class)->periods($objective);

    expect($objective->code)->toStartWith('HDF-')
        ->and($periods)->toHaveCount(4)
        ->and($periods[0]['start']->toDateString())->toBe('2026-01-01')
        ->and($periods[0]['end']->toDateString())->toBe('2026-03-31')
        ->and($periods[3]['end']->toDateString())->toBe('2026-12-31');

    $objective->update(['frequency' => ObjectiveFrequency::Monthly]);
    expect(app(QualityObjectiveService::class)->periods($objective->refresh()))->toHaveCount(12);
});

test('creating an objective through the form stores it and opens its page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('quality-objective.store'), [
        'title' => 'DÖF etkinliği',
        'indicator' => 'capa_effectiveness_rate',
        'direction' => 'higher',
        'unit' => '%',
        'target' => 90,
        'frequency' => 'yearly',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'owner_id' => $user->id,
    ])->assertRedirect(route('quality-objective.show', QualityObjective::sole()));

    $this->get(route('quality-objective.show', QualityObjective::sole()))->assertInertia(fn ($page) => $page
        ->component('Modules/QualityObjective/ShowPage')
        ->has('periods', 1)
        ->where('objective.indicator', 'capa_effectiveness_rate'));
});

test('a manual value is judged against the target and a miss notifies the owner once', function () {
    Notification::fake();
    $owner = User::factory()->create();
    $objective = objective(['owner_id' => $owner->id]);

    $this->actingAs($owner)->post(route('quality-objective.measure', $objective), [
        'period_start' => '2026-01-01', 'value' => 3,
    ])->assertSessionHas('message.type', 'success');
    expect(QualityObjectiveMeasurement::sole()->achieved)->toBeTrue()
        ->and(NotificationMessage::count())->toBe(0);

    $this->post(route('quality-objective.measure', $objective), ['period_start' => '2026-04-01', 'value' => 8]);
    $missed = QualityObjectiveMeasurement::whereDate('period_start', '2026-04-01')->sole();
    expect($missed->achieved)->toBeFalse()
        ->and(NotificationMessage::sole()->recipients()->pluck('user_id')->all())->toBe([$owner->id]);

    // Correcting the value does not notify again
    $this->post(route('quality-objective.measure', $objective), ['period_start' => '2026-04-01', 'value' => 9]);
    expect(NotificationMessage::count())->toBe(1)
        ->and(QualityObjectiveMeasurement::count())->toBe(2);
});

test('a value for a date that is not a period start is rejected', function () {
    $user = User::factory()->create();
    $objective = objective();

    $this->actingAs($user)->post(route('quality-objective.measure', $objective), ['period_start' => '2026-02-15', 'value' => 1])
        ->assertSessionHas('message.type', 'danger');
    expect(QualityObjectiveMeasurement::count())->toBe(0);
});

test('automatic objectives measure their finished periods from system records', function () {
    $this->travelTo('2026-07-10');
    objectiveProblem('2026-01-15');
    objectiveProblem('2026-02-20');
    objectiveProblem('2026-05-05');
    objectiveProblem('2026-07-02'); // current period, not measured yet

    $objective = objective(['indicator' => QualityIndicator::NonconformityCount, 'target' => 1]);

    $this->artisan('qms:measure-objectives')->assertSuccessful();

    $values = $objective->measurements()->orderBy('period_start')->get();
    expect($values)->toHaveCount(2)
        ->and((float) $values[0]->value)->toBe(2.0)
        ->and($values[0]->achieved)->toBeFalse()
        ->and($values[0]->source)->toBe('auto')
        ->and((float) $values[1]->value)->toBe(1.0)
        ->and($values[1]->achieved)->toBeTrue();

    // Running again stores nothing new
    $this->artisan('qms:measure-objectives')->assertSuccessful();
    expect($objective->measurements()->count())->toBe(2);
});

test('changing the target re-evaluates past measurements', function () {
    $user = User::factory()->create();
    $objective = objective();
    app(QualityObjectiveService::class)->record($objective, ['period_start' => '2026-01-01', 'value' => 7], $user);
    expect(QualityObjectiveMeasurement::sole()->achieved)->toBeFalse();

    $this->actingAs($user)->put(route('quality-objective.update', $objective), [
        'title' => $objective->title,
        'indicator' => 'manual',
        'unit' => 'adet',
        'direction' => 'lower',
        'frequency' => 'quarterly',
        'target' => 10,
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
    ])->assertSessionHas('message.type', 'success');

    expect(QualityObjectiveMeasurement::sole()->achieved)->toBeTrue();
});

test('a missed period can be turned into a CAPA once and the objective then cannot be deleted', function () {
    $user = User::factory()->create();
    $objective = objective();
    $measurement = app(QualityObjectiveService::class)->record($objective, ['period_start' => '2026-01-01', 'value' => 9], $user);

    $this->actingAs($user)->post(route('quality-objective.capa', $measurement), [
        'title' => 'Şikâyet hedefi aşıldı',
        'responsible_id' => $user->id,
        'due_date' => '2026-12-31',
    ])->assertSessionHas('message.type', 'success');

    $capa = Capa::sole();
    expect($measurement->refresh()->capa_id)->toBe($capa->id)
        ->and($capa->description)->toContain($objective->code);

    $this->post(route('quality-objective.capa', $measurement), [
        'title' => 'Tekrar', 'responsible_id' => $user->id, 'due_date' => '2026-12-31',
    ])->assertSessionHas('message.type', 'danger');
    expect(Capa::count())->toBe(1);

    $this->delete(route('quality-objective.destroy', $objective))->assertSessionHas('message.type', 'danger');
    expect(QualityObjective::count())->toBe(1);
});

test('owners are reminded when a manual objective has no value for the last finished period', function () {
    Notification::fake();
    $this->travelTo('2026-04-03');
    $owner = User::factory()->create();
    objective(['owner_id' => $owner->id, 'title' => 'Elle izlenen hedef']);

    $this->artisan('qms:scan-due-dates')->assertSuccessful();

    $message = NotificationMessage::sole();
    expect($message->body)->toContain('Elle izlenen hedef')
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$owner->id]);
});

test('quality objectives need their own permission', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $objective = objective();
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('quality-objective.index'))->assertForbidden();

    $user->givePermissionTo('quality-objective.view');
    $this->get(route('quality-objective.index'))->assertOk();
    $this->get(route('quality-objective.show', $objective))->assertOk();
    $this->post(route('quality-objective.measure', $objective), ['period_start' => '2026-01-01', 'value' => 1])->assertForbidden();
});

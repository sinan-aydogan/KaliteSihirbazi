<?php

use App\Models\Fmea\Fmea;
use App\Models\Fmea\FmeaItem;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
    $this->fmea = Fmea::create(['title' => 'Kaynak hattı PFMEA', 'fmea_type' => 'process', 'status' => 'active']);
});

function fmeaRow(array $extra = []): array
{
    return ['fmea_id' => test()->fmea->id, 'step' => 'Punta kaynak', 'failure_mode' => 'Eksik punta', 'effect' => 'Montajda kopma',
        'severity' => 9, 'cause' => 'Elektrot aşınması', 'occurrence' => 4, 'detection' => 6, ...$extra];
}

test('rpn and action priority are computed, also after the action', function () {
    $this->actingAs($this->manager)->post(route('fmea-item.store'), fmeaRow([
        'recommended_action' => 'Elektrot değişim sayacı', 'responsible_id' => $this->manager->id, 'target_date' => '2027-01-15',
        'rpn' => 1, 'action_priority' => 'L',
    ]))->assertRedirect()->assertSessionHasNoErrors();

    $row = FmeaItem::firstOrFail();
    expect($row->rpn)->toBe(216)->and($row->action_priority)->toBe('H')->and($row->new_rpn)->toBeNull();

    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.fmea-item', 1));

    $this->put(route('fmea-item.update', $row->id), fmeaRow([
        'recommended_action' => 'Elektrot değişim sayacı', 'action_taken' => 'Sayaç devrede', 'completed_at' => '2027-01-10',
        'new_severity' => 9, 'new_occurrence' => 2, 'new_detection' => 3,
    ]))->assertRedirect();
    $row->refresh();
    expect($row->new_rpn)->toBe(54)->and($row->new_action_priority)->toBe('L');

    $this->get(route('fmea.show', $this->fmea->id))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('extra.items.0.failure_mode', 'Eksik punta')->where('extra.canAddItems', true));
});

test('scores must be between 1 and 10 and a study with rows cannot be deleted', function () {
    $this->actingAs($this->manager)->post(route('fmea-item.store'), fmeaRow(['severity' => 11]))->assertSessionHasErrors('severity');
    FmeaItem::create([...fmeaRow(), 'rpn' => 216, 'action_priority' => 'H']);

    $this->delete(route('fmea.destroy', $this->fmea->id));
    expect(Fmea::find($this->fmea->id))->not->toBeNull();
});

test('action priority follows the configured table', function () {
    expect(FmeaItem::actionPriority(10, 1, 10))->toBe('L')
        ->and(FmeaItem::actionPriority(8, 8, 1))->toBe('H')
        ->and(FmeaItem::actionPriority(5, 5, 5))->toBe('L')
        ->and(FmeaItem::actionPriority(3, 9, 9))->toBe('M');
});

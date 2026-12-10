<?php

use App\Enums\CapaType;
use App\Models\Capa;
use App\Models\ManagementReview;
use App\Models\ManagementReviewDecision;
use App\Models\Notification\NotificationMessage;
use App\Models\Problem;
use App\Models\QualityObjective;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Notification;

function reviewData(array $attributes = []): array
{
    return [
        'title' => '2026 Yönetimin Gözden Geçirmesi',
        'review_date' => '2026-12-20',
        'period_start' => '2026-01-01',
        'period_end' => '2026-12-31',
        ...$attributes,
    ];
}

function createReview(User $user, array $attributes = []): ManagementReview
{
    test()->actingAs($user)->post(route('management-review.store'), reviewData($attributes))->assertSessionHas('message.type', 'success');

    return ManagementReview::latest('id')->first();
}

test('creating a review collects the 9.3.2 inputs for the period', function () {
    $chair = User::factory()->create();
    $other = User::factory()->create();
    Problem::create([
        'title' => 'Dönem içi uygunsuzluk', 'description' => 'x', 'problem_source_type_id' => problemSourceTypeId('internal'),
        'severity' => 'high', 'detected_by_id' => $chair->id, 'detected_date' => '2026-03-01',
    ]);
    Problem::create([
        'title' => 'Dönem dışı', 'description' => 'x', 'problem_source_type_id' => problemSourceTypeId('internal'),
        'severity' => 'low', 'detected_by_id' => $chair->id, 'detected_date' => '2025-03-01',
    ]);
    QualityObjective::create([
        'title' => 'Şikâyet azaltma', 'indicator' => 'manual', 'direction' => 'lower', 'target' => 5,
        'frequency' => 'yearly', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31',
    ]);

    $review = createReview($chair, ['chair_id' => $chair->id, 'participants' => [$chair->id, $other->id]]);

    expect($review->code)->toStartWith('YGG-')
        ->and($review->participants()->count())->toBe(2)
        ->and($review->inputs_collected_at)->not->toBeNull()
        ->and($review->inputs)->toHaveKeys(['previous_actions', 'customer', 'objectives', 'process_conformity', 'nonconformity_capa', 'monitoring', 'audits', 'suppliers', 'risks', 'improvement', 'training'])
        ->and($review->inputs['nonconformity_capa']['problems_opened'])->toBe(1)
        ->and($review->inputs['objectives'])->toHaveCount(1)
        ->and($review->inputs['objectives'][0]['title'])->toBe('Şikâyet azaltma');

    $this->get(route('management-review.show', $review))->assertInertia(fn ($page) => $page
        ->component('Modules/ManagementReview/ShowPage')
        ->has('sections', 16));
    $this->get(route('management-review.print', $review))->assertInertia(fn ($page) => $page
        ->component('Modules/ManagementReview/PrintPage'));
});

test('open decisions of earlier reviews become an input of the next one', function () {
    $user = User::factory()->create();
    $first = createReview($user, ['period_start' => '2025-01-01', 'period_end' => '2025-12-31', 'review_date' => '2026-01-15']);
    ManagementReviewDecision::create([
        'management_review_id' => $first->id, 'category' => 'resource', 'description' => 'Yeni ölçüm cihazı alınacak',
        'responsible_id' => $user->id, 'due_date' => '2026-06-30', 'status' => 'open',
    ]);

    $second = createReview($user);

    expect($second->inputs['previous_actions']['total'])->toBe(1)
        ->and($second->inputs['previous_actions']['open'])->toBe(1)
        ->and($second->inputs['previous_actions']['items'][0]['description'])->toBe('Yeni ölçüm cihazı alınacak');
});

test('a review needs a conclusion to complete and is then locked', function () {
    $user = User::factory()->create();
    $review = createReview($user);

    $this->post(route('management-review.complete', $review))->assertSessionHas('message.type', 'danger');
    expect($review->refresh()->status->value)->toBe('draft');

    $this->post(route('management-review.notes', $review), [
        'input_notes' => ['context_changes' => 'Yeni müşteri şartnamesi', 'resources' => 'Yeterli'],
        'conclusion' => 'KYS uygun, yeterli ve etkindir.',
    ])->assertSessionHas('message.type', 'success');
    $this->post(route('management-review.decision.store', $review), [
        'category' => 'improvement', 'description' => 'Tedarikçi denetimleri artırılacak', 'responsible_id' => $user->id, 'due_date' => '2027-03-31',
    ])->assertSessionHas('message.type', 'success');

    $this->post(route('management-review.complete', $review))->assertSessionHas('message.type', 'success');
    $review->refresh();
    expect($review->status->value)->toBe('completed')
        ->and($review->completed_by_id)->toBe($user->id)
        ->and($review->input_notes['context_changes'])->toBe('Yeni müşteri şartnamesi');

    // Locked: inputs, notes, new decisions and deletion are refused
    $this->post(route('management-review.collect', $review))->assertSessionHas('message.type', 'danger');
    $this->post(route('management-review.notes', $review), ['conclusion' => 'değişti'])->assertSessionHas('message.type', 'danger');
    $this->post(route('management-review.decision.store', $review), ['category' => 'resource', 'description' => 'Geç karar'])->assertSessionHas('message.type', 'danger');
    $this->delete(route('management-review.destroy', $review))->assertSessionHas('message.type', 'danger');
    expect($review->refresh()->conclusion)->toBe('KYS uygun, yeterli ve etkindir.')
        ->and($review->decisions()->count())->toBe(1);

    // ...but decisions are still followed up
    $decision = $review->decisions()->sole();
    $this->put(route('management-review.decision.update', $decision), [
        'category' => 'resource', 'description' => 'Değiştirilmeye çalışıldı', 'status' => 'completed', 'result' => '4 tedarikçi denetlendi',
    ])->assertSessionHas('message.type', 'success');
    $decision->refresh();
    expect($decision->status->value)->toBe('completed')
        ->and($decision->result)->toBe('4 tedarikçi denetlendi')
        ->and($decision->description)->toBe('Tedarikçi denetimleri artırılacak')
        ->and($decision->completed_at)->not->toBeNull();
});

test('a decision becomes a preventive CAPA assigned to its responsible person', function () {
    $user = User::factory()->create();
    $review = createReview($user);
    $decision = ManagementReviewDecision::create([
        'management_review_id' => $review->id, 'category' => 'system_change', 'description' => 'Proses haritası güncellenecek',
        'status' => 'open',
    ]);

    // No responsible person yet
    $this->post(route('management-review.decision.capa', $decision), ['title' => 'Proses haritası', 'due_date' => '2027-01-31'])
        ->assertSessionHas('message.type', 'danger');

    $decision->update(['responsible_id' => $user->id]);
    $this->post(route('management-review.decision.capa', $decision), ['title' => 'Proses haritası', 'due_date' => '2027-01-31'])
        ->assertSessionHas('message.type', 'success');

    $capa = Capa::sole();
    expect($decision->refresh()->capa_id)->toBe($capa->id)
        ->and($capa->type)->toBe(CapaType::Preventive)
        ->and($capa->responsible_id)->toBe($user->id)
        ->and($capa->description)->toContain($review->code);
});

test('responsible people are reminded of decisions coming due', function () {
    Notification::fake();
    $this->travelTo('2026-12-10');
    $user = User::factory()->create();
    $review = createReview($user);
    ManagementReviewDecision::create([
        'management_review_id' => $review->id, 'category' => 'resource', 'description' => 'Ek kalite teknisyeni',
        'responsible_id' => $user->id, 'due_date' => '2026-12-14', 'status' => 'open',
    ]);
    ManagementReviewDecision::create([
        'management_review_id' => $review->id, 'category' => 'resource', 'description' => 'Uzak termin',
        'responsible_id' => $user->id, 'due_date' => '2027-06-01', 'status' => 'open',
    ]);

    $this->artisan('qms:scan-due-dates')->assertSuccessful();

    $message = NotificationMessage::sole();
    expect($message->body)->toContain('Ek kalite teknisyeni')
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$user->id]);
});

test('management reviews need their own permission', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $user = User::factory()->create();
    $review = ManagementReview::create(reviewData());

    $this->actingAs($user)->get(route('management-review.index'))->assertForbidden();

    $user->givePermissionTo('management-review.view');
    $this->get(route('management-review.show', $review))->assertOk();
    $this->get(route('management-review.print', $review))->assertOk();
    $this->post(route('management-review.collect', $review))->assertForbidden();
    $this->post(route('management-review.complete', $review))->assertForbidden();
});

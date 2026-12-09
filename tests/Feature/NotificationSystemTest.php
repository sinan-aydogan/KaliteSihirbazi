<?php

use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use App\Jobs\DeliverNotification;
use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\Notification\NotificationMessage;
use App\Models\Notification\NotificationRecipient;
use App\Models\User;
use App\Notifications\NotificationMessageMail;
use App\Services\Notification\NotificationService;
use App\Services\Notification\OrganizationHierarchyService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

/** A user linked to an employee in the given department. */
function staffUser(?Department $department = null): User
{
    $employee = Employee::factory()->create(['department_id' => $department?->id]);
    $user = User::factory()->create();
    $user->accountable()->associate($employee)->save();

    return $user;
}

/** Production dept (managed by $manager) with a sub-department, plus an unrelated dept. */
function productionTeam(): array
{
    $manager = staffUser();
    $production = Department::create(['code' => 'URT', 'name' => 'Üretim', 'employee_id' => $manager->accountable_id]);
    $line = Department::create(['code' => 'HAT1', 'name' => 'Hat 1', 'department_id' => $production->id]);
    $sales = Department::create(['code' => 'SAT', 'name' => 'Satış']);

    $manager->accountable->update(['department_id' => $production->id]);

    return [
        'manager' => $manager,
        'operator' => staffUser($production),
        'lineWorker' => staffUser($line),
        'salesPerson' => staffUser($sales),
        'production' => $production,
        'line' => $line,
    ];
}

test('subordinates are everyone in the managed departments and their sub-departments', function () {
    $team = productionTeam();

    $ids = app(OrganizationHierarchyService::class)->subordinateUserIds($team['manager']);

    expect($ids->sort()->values()->all())->toBe(collect([$team['operator']->id, $team['lineWorker']->id])->sort()->values()->all());
});

test('the service creates one in-app row per recipient and queues e-mail deliveries', function () {
    Queue::fake();
    $users = User::factory()->count(2)->create();

    $message = app(NotificationService::class)->send([
        'title' => 'Kalibrasyon yaklaşıyor',
        'channels' => [NotificationChannel::Mail],
    ], $users);

    expect($message->recipients)->toHaveCount(2)
        ->and($message->channels)->toBe(['mail', 'database'])
        ->and(NotificationRecipient::first()->deliveries()->first()->status)->toBe(NotificationDeliveryStatus::Pending);

    Queue::assertPushed(DeliverNotification::class, 2);
});

test('a dedupe key prevents the same system notification being sent twice', function () {
    $user = User::factory()->create();
    $service = app(NotificationService::class);

    $first = $service->send(['title' => 'A', 'dedupe_key' => 'due:capa:1'], [$user]);
    $second = $service->send(['title' => 'A', 'dedupe_key' => 'due:capa:1'], [$user]);

    expect($first)->not->toBeNull()
        ->and($second)->toBeNull()
        ->and(NotificationMessage::count())->toBe(1);
});

test('the mail delivery job sends the e-mail and records it as sent', function () {
    Notification::fake();
    $user = User::factory()->create();

    app(NotificationService::class)->send(['title' => 'Test', 'channels' => [NotificationChannel::Mail]], [$user]);

    Notification::assertSentTo($user, NotificationMessageMail::class);
    expect(NotificationRecipient::first()->deliveries()->first())
        ->status->toBe(NotificationDeliveryStatus::Sent)
        ->attempts->toBe(1);
});

test('a user sees only their own notifications and opening one marks it read', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    app(NotificationService::class)->send(['title' => 'Merhaba'], [$owner]);
    $recipient = NotificationRecipient::first();

    $this->actingAs($other)->get(route('notification.show', $recipient))->assertForbidden();

    $this->actingAs($owner)->get(route('notification.show', $recipient))->assertOk();
    expect($recipient->fresh()->read_at)->not->toBeNull();

    $this->actingAs($owner)->getJson(route('notification.feed'))
        ->assertOk()
        ->assertJsonPath('unread', 0)
        ->assertJsonCount(1, 'items');
});

test('a recipient can answer with one of the preset responses', function () {
    $user = User::factory()->create();
    app(NotificationService::class)->send([
        'title' => 'Cuma çalışması',
        'response_options' => ['Geliyorum', 'Gelemiyorum'],
    ], [$user]);
    $recipient = NotificationRecipient::first();

    expect($recipient->message->requires_acknowledgement)->toBeTrue();

    $this->actingAs($user)
        ->post(route('notification.respond', $recipient), ['response_key' => 'nope'])
        ->assertSessionHasErrors('response_key');

    $this->actingAs($user)
        ->post(route('notification.respond', $recipient), ['response_key' => 'option_2', 'response_note' => 'Raporluyum'])
        ->assertSessionHasNoErrors();

    $recipient->refresh();
    expect($recipient->response_key)->toBe('option_2')
        ->and($recipient->acknowledged_at)->not->toBeNull()
        ->and($recipient->message->responseLabel($recipient->response_key))->toBe('Gelemiyorum');
});

test('answers are refused after the response deadline', function () {
    $user = User::factory()->create();
    app(NotificationService::class)->send([
        'title' => 'Cuma çalışması',
        'response_options' => ['Geliyorum', 'Gelemiyorum'],
        'response_deadline' => now()->addHour(),
    ], [$user]);
    $recipient = NotificationRecipient::first();

    $this->travel(2)->hours();

    $this->actingAs($user)
        ->post(route('notification.respond', $recipient), ['response_key' => 'option_1'])
        ->assertSessionHasErrors('response_key');
});

test('a manager can send to their team and sees who read and answered', function () {
    Queue::fake();
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $team = productionTeam();
    $team['manager']->givePermissionTo('notification.create');

    $this->actingAs($team['manager'])->post(route('notification.sent.store'), [
        'title' => 'Cuma çalışması',
        'body' => 'Bu cuma 08:00 vardiyası çalışılacak.',
        'priority' => 'high',
        'audience' => ['mode' => 'custom', 'department_ids' => [$team['production']->id]],
        'response_options' => ['Geliyorum', 'Gelemiyorum'],
        'send_mail' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $message = NotificationMessage::firstOrFail();
    expect($message->recipients()->pluck('user_id')->sort()->values()->all())
        ->toBe(collect([$team['operator']->id, $team['lineWorker']->id])->sort()->values()->all());

    $recipient = $message->recipients()->where('user_id', $team['operator']->id)->first();
    app(NotificationService::class)->respond($recipient, 'option_1');

    $this->actingAs($team['manager'])->get(route('notification.sent.show', $message))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Modules/Notification/MessagePage')
            ->where('stats.total', 2)
            ->where('stats.responded', 1)
            ->where('stats.responses.option_1', 1));

    // Somebody else's message stays private
    $this->actingAs($team['operator'])->get(route('notification.sent.show', $message))->assertForbidden();
});

test('a manager cannot address people outside the departments they manage', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $team = productionTeam();
    $team['manager']->givePermissionTo('notification.create');

    $this->actingAs($team['manager'])->post(route('notification.sent.store'), [
        'title' => 'Duyuru',
        'priority' => 'normal',
        'audience' => ['mode' => 'custom', 'user_ids' => [$team['salesPerson']->id]],
    ])->assertSessionHasErrors('audience');

    expect(NotificationMessage::count())->toBe(0);
});

test('the notification center is limited to its permission and lists every message', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $user = User::factory()->create();
    $admin = User::factory()->create();
    $admin->givePermissionTo('notification-center.view');
    $message = app(NotificationService::class)->send(['title' => 'Sistem'], [$user]);

    $this->actingAs($user)->get(route('notification.center.index'))->assertForbidden();

    $this->actingAs($admin)->get(route('notification.center.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('tableData.data.0.title', 'Sistem'));
    $this->actingAs($admin)->get(route('notification.center.show', $message))->assertOk();
});

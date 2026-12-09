<?php

use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use App\Enums\Notification\NotificationDispatchStatus;
use App\Jobs\DeliverNotification;
use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\Notification\NotificationAudienceList;
use App\Models\Notification\NotificationDelivery;
use App\Models\Notification\NotificationMessage;
use App\Models\User;
use App\Services\Notification\AudienceResolver;
use App\Services\Notification\NotificationService;
use App\Services\Sms\PhoneNumber;
use App\Services\Sms\SmsManager;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;

function audienceUser(?Department $department = null, array $contact = []): User
{
    $employee = Employee::factory()->create(['department_id' => $department?->id, 'contact_info' => $contact]);
    $user = User::factory()->create();
    $user->accountable()->associate($employee)->save();

    return $user;
}

/** Quality (sender's dept) with a lab sub-department, plus production and accounting. */
function audienceCompany(): array
{
    $quality = Department::create(['code' => 'KAL', 'name' => 'Kalite']);
    $lab = Department::create(['code' => 'LAB', 'name' => 'Laboratuvar', 'department_id' => $quality->id]);
    $production = Department::create(['code' => 'URT', 'name' => 'Üretim']);
    $accounting = Department::create(['code' => 'MUH', 'name' => 'Muhasebe']);

    return [
        'sender' => audienceUser($quality),
        'qualityPerson' => audienceUser($quality),
        'labPerson' => audienceUser($lab),
        'operator' => audienceUser($production),
        'operator2' => audienceUser($production),
        'accountant' => audienceUser($accounting),
        'quality' => $quality,
        'production' => $production,
        'accounting' => $accounting,
    ];
}

function resolveAudience(User $sender, array $audience): array
{
    return app(AudienceResolver::class)->resolve($sender, $audience)->sort()->values()->all();
}

function ids(...$users): array
{
    return collect($users)->map->id->sort()->values()->all();
}

test('everyone except a department and a person', function () {
    $c = audienceCompany();

    expect(resolveAudience($c['sender'], [
        'mode' => 'all',
        'exclude_department_ids' => [$c['accounting']->id],
        'exclude_user_ids' => [$c['operator2']->id],
    ]))->toBe(ids($c['qualityPerson'], $c['labPerson'], $c['operator']));
});

test('my department includes sub-departments but not the sender', function () {
    $c = audienceCompany();

    expect(resolveAudience($c['sender'], ['mode' => 'my_department']))
        ->toBe(ids($c['qualityPerson'], $c['labPerson']));
});

test('departments alone or people alone are enough, and naming yourself includes you', function () {
    $c = audienceCompany();

    expect(resolveAudience($c['sender'], ['mode' => 'custom', 'department_ids' => [$c['production']->id]]))
        ->toBe(ids($c['operator'], $c['operator2']))
        ->and(resolveAudience($c['sender'], ['mode' => 'custom', 'user_ids' => [$c['sender']->id, $c['accountant']->id]]))
        ->toBe(ids($c['sender'], $c['accountant']));
});

test('a saved list is resolved at send time', function () {
    $c = audienceCompany();
    $list = NotificationAudienceList::create([
        'owner_id' => $c['sender']->id,
        'name' => 'Üretim, ikinci operatör hariç',
        'definition' => ['mode' => 'custom', 'department_ids' => [$c['production']->id], 'exclude_user_ids' => [$c['operator2']->id]],
    ]);
    $newcomer = audienceUser($c['production']);

    expect(resolveAudience($c['sender'], ['mode' => 'list', 'list_id' => $list->id]))
        ->toBe(ids($c['operator'], $newcomer));

    // Someone else's list is not usable
    expect(fn () => resolveAudience($c['operator'], ['mode' => 'list', 'list_id' => $list->id]))
        ->toThrow(ValidationException::class);
});

test('a sender who picks themself receives the notification', function () {
    Queue::fake();
    $c = audienceCompany();

    $this->actingAs($c['sender'])->post(route('notification.sent.store'), [
        'title' => 'Deneme',
        'priority' => 'normal',
        'audience' => ['mode' => 'custom', 'user_ids' => [$c['sender']->id], 'department_ids' => [$c['production']->id]],
    ])->assertSessionHasNoErrors();

    $message = NotificationMessage::firstOrFail();
    expect($message->recipients()->pluck('user_id')->sort()->values()->all())
        ->toBe(ids($c['sender'], $c['operator'], $c['operator2']))
        ->and($message->dispatch_status)->toBe(NotificationDispatchStatus::Completed)
        ->and($message->audience['mode'])->toBe('custom');
});

test('the audience preview counts people and lists are saved and deleted by their owner', function () {
    $c = audienceCompany();

    $this->actingAs($c['sender'])->postJson(route('notification.sent.preview'), [
        'audience' => ['mode' => 'all', 'exclude_department_ids' => [$c['production']->id]],
    ])->assertOk()->assertJson(['count' => 3]);

    $this->actingAs($c['sender'])->post(route('notification.sent.lists.store'), [
        'name' => 'Kalite ekibi',
        'audience' => ['mode' => 'my_department'],
    ])->assertSessionHasNoErrors();

    $list = NotificationAudienceList::firstOrFail();
    $this->actingAs($c['operator'])->delete(route('notification.sent.lists.destroy', $list))->assertForbidden();
    $this->actingAs($c['sender'])->delete(route('notification.sent.lists.destroy', $list))->assertRedirect();
    expect(NotificationAudienceList::count())->toBe(0);
});

test('dispatch status follows the deliveries and failed ones can be resent', function () {
    Queue::fake();
    Notification::fake();
    $c = audienceCompany();
    $c['operator2']->update(['email' => '']);

    $message = app(NotificationService::class)->send(
        ['title' => 'Vardiya', 'channels' => [NotificationChannel::Mail]],
        [$c['operator'], $c['operator2']],
        $c['sender'],
    );
    expect($message->dispatch_status)->toBe(NotificationDispatchStatus::Queued);

    NotificationDelivery::all()->each(fn ($d) => app()->call([new DeliverNotification($d->id), 'handle']));

    $message->refresh();
    $counts = app(NotificationService::class)->deliveryCounts($message);
    expect($message->dispatch_status)->toBe(NotificationDispatchStatus::Completed)
        ->and($message->dispatch_started_at)->not->toBeNull()
        ->and($message->dispatch_finished_at)->not->toBeNull()
        ->and($counts['sent'])->toBe(1)
        ->and($counts['skipped'])->toBe(1)
        ->and($counts['channels']['mail']['total'])->toBe(2);

    $this->actingAs($c['sender'])->get(route('notification.sent.show', $message))
        ->assertInertia(fn ($page) => $page
            ->where('dispatch.status', 'completed')
            ->where('dispatch.counts.sent', 1)
            ->where('canResend', true));

    $this->actingAs($c['sender'])->post(route('notification.sent.resend', $message))->assertRedirect();
    Queue::assertPushed(DeliverNotification::class, 3);
    expect($message->refresh()->dispatch_status)->toBe(NotificationDispatchStatus::Queued)
        ->and(NotificationDelivery::where('status', NotificationDeliveryStatus::Pending)->count())->toBe(1);

    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $this->actingAs($c['operator'])->post(route('notification.sent.resend', $message))->assertForbidden();
});

test('phone numbers are normalized to the 905 form', function () {
    expect(PhoneNumber::normalize('0532 123 45 67'))->toBe('905321234567')
        ->and(PhoneNumber::normalize('+90 (532) 123-4567'))->toBe('905321234567')
        ->and(PhoneNumber::normalize('5321234567'))->toBe('905321234567')
        ->and(PhoneNumber::normalize('0212 123 45 67'))->toBeNull()
        ->and(PhoneNumber::normalize(null))->toBeNull();
});

test('sms goes through the configured provider to the employee work phone', function () {
    Queue::fake();
    config([
        'sms.driver' => 'netgsm',
        'sms.sender' => 'KALITE',
        'sms.drivers.netgsm.api_key' => 'key',
        'sms.drivers.netgsm.base_url' => 'https://netgsm.test',
    ]);
    Http::fake([
        'netgsm.test/auth/v3/token/refresh' => Http::response(['access_token' => 'tok', 'expires_in' => 3600]),
        'netgsm.test/sms/v3/send' => Http::response(['jobId' => 'J1', 'status' => 'QUEUED', 'accepted' => 1, 'rejected' => 0], 202),
    ]);
    $c = audienceCompany();
    $withPhone = audienceUser($c['production'], ['work' => ['phone' => '0532 111 22 33']]);

    $message = app(NotificationService::class)->send(
        ['title' => 'Hat durdu', 'body' => 'Yoğunluk düşük', 'channels' => [NotificationChannel::Sms]],
        [$withPhone, $c['operator']],
    );
    NotificationDelivery::all()->each(fn ($d) => app()->call([new DeliverNotification($d->id), 'handle']));

    Http::assertSent(fn ($request) => str_ends_with($request->url(), '/sms/v3/send')
        && $request->hasHeader('Authorization', 'Bearer tok')
        && $request['sender'] === 'KALITE'
        && $request['messages'][0]['recipient'] === '+905321112233'
        && $request['messages'][0]['text'] === 'Hat durdu: Yoğunluk düşük');

    $counts = app(NotificationService::class)->deliveryCounts($message);
    expect($counts['sent'])->toBe(1)
        ->and($counts['skipped'])->toBe(1)
        ->and(NotificationDelivery::where('status', NotificationDeliveryStatus::Sent)->value('provider_reference'))->toBe('J1')
        ->and(NotificationChannel::available())->toContain(NotificationChannel::Sms);
});

test('İleti Merkezi and Verimor payloads', function (string $driver, array $config, string $path, $response, string $reference) {
    config(['sms.driver' => $driver, 'sms.sender' => 'KALITE', "sms.drivers.$driver" => $config + ['base_url' => 'https://sms.test']]);
    Http::fake(["sms.test$path" => $response]);

    expect(app(SmsManager::class)->gateway()->send('905321112233', 'Merhaba'))->toBe($reference);

    Http::assertSent(fn ($request) => $driver === 'iletimerkezi'
        ? $request['request']['order']['message']['receipents']['number'] === ['905321112233']
        : $request['messages'][0]['dest'] === '905321112233');
})->with([
    'iletimerkezi' => ['iletimerkezi', ['key' => 'k', 'hash' => 'h'], '/v1/send-sms/json',
        fn () => Http::response(['response' => ['status' => ['code' => 200, 'message' => 'İşlem başarılı'], 'order' => ['id' => '42']]]), '42'],
    'verimor' => ['verimor', ['username' => '908501234567', 'password' => 'p'], '/v2/send.json',
        fn () => Http::response('20212'), '20212'],
]);

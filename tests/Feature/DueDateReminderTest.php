<?php

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationPriority;
use App\Models\Capa;
use App\Models\HumanResources\Employee\Employee;
use App\Models\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTask;
use App\Models\MeasurementDevice\MeasurementDevice;
use App\Models\Notification\NotificationMessage;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => Notification::fake());

function dueCapa(User $responsible, $dueDate): Capa
{
    return Capa::create([
        'title' => 'Etiket hatası',
        'type' => 'corrective',
        'description' => 'Yanlış etiket',
        'opened_by_id' => $responsible->id,
        'responsible_id' => $responsible->id,
        'due_date' => $dueDate,
    ]);
}

test('an upcoming capa due date notifies its responsible once', function () {
    $responsible = User::factory()->create();
    $capa = dueCapa($responsible, today()->addDays(2));
    dueCapa($responsible, today()->addDays(20)); // too far away

    $this->artisan('qms:scan-due-dates')->assertSuccessful();
    $this->artisan('qms:scan-due-dates')->assertSuccessful();

    $message = NotificationMessage::sole();
    expect($message->category)->toBe(NotificationCategory::DueDate)
        ->and($message->priority)->toBe(NotificationPriority::Normal)
        ->and($message->subject->is($capa))->toBeTrue()
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$responsible->id])
        ->and($message->channels)->toContain('mail');
});

test('once the due date passes, an overdue reminder follows with high priority', function () {
    $responsible = User::factory()->create();
    dueCapa($responsible, today()->addDay());

    $this->artisan('qms:scan-due-dates');
    $this->travel(3)->days();
    $this->artisan('qms:scan-due-dates');

    expect(NotificationMessage::count())->toBe(2)
        ->and(NotificationMessage::latest('id')->first()->priority)->toBe(NotificationPriority::High);
});

test('closed capas are not reminded', function () {
    $responsible = User::factory()->create();
    dueCapa($responsible, today()->addDay())->update(['status' => 'closed_effective', 'closed_at' => now()]);

    $this->artisan('qms:scan-due-dates');

    expect(NotificationMessage::count())->toBe(0);
});

test('an upcoming calibration notifies the calibration supervisor through their user account', function () {
    $employee = Employee::factory()->create(['department_id' => null]);
    $user = User::factory()->create();
    $user->accountable()->associate($employee)->save();

    $device = MeasurementDevice::create(['code' => 'MD-010', 'calibration_supervisor_id' => $employee->id]);
    MeasurementDeviceCalibrationTask::create([
        'planned_date' => today()->addDays(5),
        'measurement_device_id' => $device->id,
        'status' => false,
    ]);

    $this->artisan('qms:scan-due-dates');

    $message = NotificationMessage::sole();
    expect($message->title)->toContain('MD-010')
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$user->id]);
});

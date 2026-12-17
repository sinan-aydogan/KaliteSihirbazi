<?php

use App\Enums\InterviewOutcome;
use App\Enums\InterviewStatus;
use App\Enums\JobApplicationStatus;
use App\Models\AuditLog;
use App\Models\HumanResources\Employee\Employee;
use App\Models\HumanResources\JobApplication\Interview;
use App\Models\HumanResources\JobApplication\InterviewInvitationMethod;
use App\Models\HumanResources\JobApplication\InterviewType;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function makeJobDescription(string $name = 'Kalite Kontrol Uzmanı'): JobDescription
{
    return JobDescription::create([
        'code' => 'JD-'.fake()->unique()->numerify('###'), 'name' => $name,
        'responsibilities' => [], 'powers' => [], 'requirements' => [], 'skills' => [],
        'working_conditions' => [], 'working_tools' => [], 'working_hours' => [],
        'overtime_status' => [], 'travel_status' => [],
    ]);
}

function applicationPayload(array $overrides = []): array
{
    return [
        'first_name' => 'Ayşe',
        'last_name' => 'Yılmaz',
        'position_applied' => 'Kalite Mühendisi',
        'application_date' => '2026-12-01',
        'national_id' => '10000000146',
        'phone' => '0532 123 45 67',
        'email' => 'Ayse@Example.com',
        'address' => 'Kadıköy, İstanbul',
        ...$overrides,
    ];
}

test('personal data is encrypted at rest and decrypted by the model', function () {
    $application = JobApplication::factory()->create([
        'national_id' => '10000000146', 'phone' => '05321234567', 'email' => 'ayse@example.com', 'address' => 'Kadıköy',
    ]);

    $row = DB::table('job_applications')->where('id', $application->id)->first();
    foreach (['national_id', 'phone', 'email', 'address'] as $column) {
        expect($row->$column)->not->toContain('10000000146')->not->toContain('05321234567')->not->toContain('ayse@example.com')->not->toContain('Kadıköy');
    }
    expect($application->fresh()->national_id)->toBe('10000000146')
        ->and($application->fresh()->masked_phone)->toBe('*********67')
        ->and($application->fresh()->masked_email)->toBe('a***@example.com');
});

test('hash columns allow exact match lookups across spellings', function () {
    $application = JobApplication::factory()->create(['phone' => '0532 123 45 67', 'email' => 'Ayse@Example.com']);

    expect(JobApplication::whereSensitive('phone', '+90 532 123 45 67')->first()?->id)->toBe($application->id)
        ->and(JobApplication::whereSensitive('email', 'ayse@example.com')->first()?->id)->toBe($application->id)
        ->and(JobApplication::whereSensitive('email', 'other@example.com')->exists())->toBeFalse();
});

test('sensitive columns never reach the audit trail', function () {
    $application = JobApplication::factory()->create(['national_id' => '10000000146']);

    $log = AuditLog::where('auditable_id', $application->id)->where('event', 'created')->first();
    expect(array_keys($log->new_values))->not->toContain('national_id', 'phone', 'email', 'address', 'national_id_hash');
});

test('an application can be created with a cv and flags a duplicate person', function () {
    Storage::fake('private_media');
    $this->actingAs($user = User::factory()->create());
    JobApplication::factory()->create(['national_id' => '10000000146']);

    $this->post(route('job-application.store'), applicationPayload([
        'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
    ]))->assertRedirect();

    $application = JobApplication::latest('id')->first();
    expect($application->code)->toStartWith('BAS-')
        ->and($application->created_by)->toBe($user->id)
        ->and($application->getMedia('cv'))->toHaveCount(1)
        ->and(session('message.type'))->toBe('info');
});

test('an invalid tckn is rejected', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('job-application.store'), applicationPayload(['national_id' => '12345678901']))
        ->assertSessionHasErrors('national_id');
});

test('custom fields are validated and stored with the application', function () {
    Setting::where('code', 'job_application_custom_fields')->update(['value' => json_encode([
        ['key' => 'lisans', 'label' => 'Sürücü Belgesi', 'type' => 'select', 'required' => true, 'options' => ['B', 'C']],
    ])]);
    $this->actingAs(User::factory()->create());

    $this->post(route('job-application.store'), applicationPayload())->assertSessionHasErrors('custom_values.lisans');
    $this->post(route('job-application.store'), applicationPayload(['custom_values' => ['lisans' => 'Z']]))->assertSessionHasErrors('custom_values.lisans');
    $this->post(route('job-application.store'), applicationPayload(['custom_values' => ['lisans' => 'B']]))->assertSessionHasNoErrors();

    expect(JobApplication::latest('id')->first()->custom_values)->toBe(['lisans' => 'B']);
});

test('custom field designer saves normalized fields', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('job-application-setting.custom-fields.update'), ['fields' => [
            ['label' => 'Askerlik Durumu', 'type' => 'select', 'required' => true, 'options' => ['Yapıldı', 'Muaf']],
        ]])->assertSessionHasNoErrors();

    $saved = json_decode(Setting::where('code', 'job_application_custom_fields')->value('value'), true);
    expect($saved[0]['key'])->toBe('askerlik_durumu');
});

test('the list searches by exact sensitive value and shows masked data', function () {
    $application = JobApplication::factory()->create(['phone' => '05321234567']);
    JobApplication::factory()->create(['phone' => '05329999999']);

    $this->actingAs(User::factory()->create())
        ->get(route('job-application.index', ['identity' => '+90 532 123 45 67']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Modules/HumanResources/JobApplication/IndexPage', false)
            ->has('tableData.data', 1)
            ->where('tableData.data.0.id', $application->id)
            ->where('tableData.data.0.masked_phone', '*********67')
            ->missing('tableData.data.0.phone'));
});

test('revealing personal data returns it and is recorded', function () {
    $application = JobApplication::factory()->create(['national_id' => '10000000146']);

    $this->actingAs(User::factory()->create())
        ->getJson(route('job-application.reveal', $application))
        ->assertOk()->assertJsonPath('national_id', '10000000146');

    expect(AuditLog::where('auditable_id', $application->id)->where('event', 'sensitive_viewed')->exists())->toBeTrue();
});

test('inviting by e-mail sends the invitation, records the interview and the interviewers', function () {
    Mail::fake();
    $application = JobApplication::factory()->create(['email' => 'aday@example.com']);
    $interviewer = Employee::factory()->create(['department_id' => null]);
    $method = InterviewInvitationMethod::where('key', 'email')->first();
    $type = InterviewType::where('key', 'online')->first();

    $this->actingAs(User::factory()->create())
        ->post(route('job-application.invite', $application), [
            'invitation_method_id' => $method->id,
            'interview_type_id' => $type->id,
            'scheduled_at' => now()->addDays(3)->format('Y-m-d H:i'),
            'location' => 'https://meet.example.com/x',
            'interviewer_ids' => [$interviewer->id],
        ])->assertSessionHasNoErrors();

    $interview = Interview::first();
    expect($interview->status)->toBe(InterviewStatus::Scheduled)
        ->and($interview->invitation_delivery)->toBe('sent')
        ->and($interview->interviewers->pluck('id')->all())->toBe([$interviewer->id])
        ->and($application->fresh()->status)->toBe(JobApplicationStatus::InProcess);
});

test('a phone-call invitation is only recorded', function () {
    $application = JobApplication::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('job-application.invite', $application), [
            'invitation_method_id' => InterviewInvitationMethod::where('key', 'phone')->value('id'),
            'interview_type_id' => InterviewType::where('key', 'phone')->value('id'),
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i'),
        ])->assertSessionHasNoErrors();

    expect(Interview::first()->invitation_delivery)->toBeNull();
});

test('concluding negative rejects the application', function () {
    $interview = Interview::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('job-application-interview.conclude', $interview), ['outcome' => 'negative', 'outcome_note' => 'Uygun değil'])
        ->assertSessionHasNoErrors();

    expect($interview->fresh()->outcome)->toBe(InterviewOutcome::Negative)
        ->and($interview->fresh()->status)->toBe(InterviewStatus::Completed)
        ->and($interview->application->fresh()->status)->toBe(JobApplicationStatus::Rejected);
});

test('concluding with a next round plans a new interview', function () {
    $interview = Interview::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('job-application-interview.conclude', $interview), [
            'outcome' => 'next_round',
            'next' => [
                'invitation_method_id' => InterviewInvitationMethod::where('key', 'phone')->value('id'),
                'interview_type_id' => InterviewType::where('key', 'face_to_face')->value('id'),
                'scheduled_at' => now()->addWeek()->format('Y-m-d H:i'),
            ],
        ])->assertSessionHasNoErrors();

    expect(Interview::count())->toBe(2)
        ->and($interview->fresh()->outcome)->toBe(InterviewOutcome::NextRound)
        ->and($interview->application->fresh()->status)->toBe(JobApplicationStatus::InProcess);
});

test('concluding as hired creates the employee from the candidate', function () {
    $application = JobApplication::factory()->create([
        'first_name' => 'Mehmet', 'last_name' => 'Kaya', 'phone' => '05321234567', 'email' => 'mehmet@example.com',
    ]);
    $interview = Interview::factory()->create(['job_application_id' => $application->id]);

    $this->actingAs(User::factory()->create())
        ->post(route('job-application-interview.conclude', $interview), [
            'outcome' => 'hired',
            'hire' => ['code' => 'EMP-900', 'employment_date' => '2027-01-04', 'employment_type' => 'fullTime'],
        ])->assertSessionHasNoErrors();

    $employee = Employee::where('code', 'EMP-900')->first();
    expect($employee->name)->toBe('Mehmet Kaya')
        ->and($employee->contact_info['personal']['email'])->toBe('mehmet@example.com')
        ->and($application->fresh()->status)->toBe(JobApplicationStatus::Hired)
        ->and($application->fresh()->hired_employee_id)->toBe($employee->id);
});

test('a failed hire rolls the conclusion back', function () {
    Employee::factory()->create(['code' => 'EMP-900', 'department_id' => null]);
    $interview = Interview::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('job-application-interview.conclude', $interview), [
            'outcome' => 'hired', 'hire' => ['code' => 'EMP-900', 'employment_date' => '2027-01-04'],
        ])->assertSessionHasErrors('hire.code');

    expect($interview->fresh()->outcome)->toBeNull();
});

test('a taken employee code is reported with the name of the employee who owns it', function () {
    Employee::factory()->create(['code' => 'EMP-901', 'name' => 'Ali Veli', 'department_id' => null]);
    $interview = Interview::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('job-application-interview.conclude', $interview), [
            'outcome' => 'hired', 'hire' => ['code' => 'EMP-901', 'employment_date' => '2027-01-04'],
        ])->assertSessionHasErrors(['hire.code' => 'Bu sicil / kimlik numarası zaten Ali Veli adlı çalışanda kayıtlı. Farklı bir numara girin.']);
});

test('a concluded interview cannot be concluded twice', function () {
    $interview = Interview::factory()->create(['outcome' => 'negative']);

    $this->actingAs(User::factory()->create())
        ->post(route('job-application-interview.conclude', $interview), ['outcome' => 'negative'])
        ->assertSessionHasErrors('outcome');
});

test('the show page lists the interviews with the referring employee', function () {
    $referrer = Employee::factory()->create(['department_id' => null, 'status' => 'working']);
    $application = JobApplication::factory()->create(['referrer_employee_id' => $referrer->id]);
    Interview::factory()->create(['job_application_id' => $application->id]);

    $this->actingAs(User::factory()->create())
        ->get(route('job-application.show', $application))->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Modules/HumanResources/JobApplication/ShowPage', false)
            ->where('application.referrer.id', $referrer->id)
            ->has('application.interviews', 1)
            ->missing('application.national_id'));
});

test('lookup lists are managed from the settings and protect defaults', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('interview-type.store'), ['name' => 'Grup Görüşmesi'])->assertSessionHasNoErrors();
    $custom = InterviewType::where('key', 'grup_gorusmesi')->first();
    expect($custom)->not->toBeNull()->and($custom->is_protected)->toBeFalse();

    $this->delete(route('interview-type.destroy', InterviewType::where('key', 'online')->first()));
    expect(InterviewType::where('key', 'online')->exists())->toBeTrue();

    $this->delete(route('interview-type.destroy', $custom));
    expect(InterviewType::where('key', 'grup_gorusmesi')->exists())->toBeFalse();
});

test('a lookup option in use cannot be deleted', function () {
    $this->actingAs(User::factory()->create());
    $type = InterviewType::create(['key' => 'x', 'name' => 'X', 'is_protected' => false, 'sort_order' => 9]);
    Interview::factory()->create(['interview_type_id' => $type->id]);

    $this->delete(route('interview-type.destroy', $type));

    expect(InterviewType::where('key', 'x')->exists())->toBeTrue();
});

test('the module is hidden from users without the permission when permissions are enforced', function () {
    config(['permission_modules.enforced' => true]);

    $this->actingAs(User::factory()->create())
        ->get(route('job-application.index'))
        ->assertForbidden();
});

test('the position can be picked from the job descriptions and takes their name', function () {
    $description = makeJobDescription('Kalite Kontrol Uzmanı');
    $this->actingAs(User::factory()->create());

    $this->post(route('job-application.store'), applicationPayload(['job_description_id' => $description->id, 'position_applied' => 'Elle yazılan']))
        ->assertSessionHasNoErrors();

    $application = JobApplication::latest('id')->first();
    expect($application->job_description_id)->toBe($description->id)
        ->and($application->position_applied)->toBe('Kalite Kontrol Uzmanı');
});

test('the position can be typed as free text when it is not a job description (Diğer)', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('job-application.store'), applicationPayload(['job_description_id' => null, 'position_applied' => 'Yaz Stajyeri']))
        ->assertSessionHasNoErrors();

    $application = JobApplication::latest('id')->first();
    expect($application->job_description_id)->toBeNull()
        ->and($application->position_applied)->toBe('Yaz Stajyeri');
});

test('a position is required: either a job description or a typed text', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('job-application.store'), applicationPayload(['position_applied' => null]))
        ->assertSessionHasErrors('position_applied');
});

test('switching an application to free text clears its job description link', function () {
    $description = makeJobDescription();
    $application = JobApplication::factory()->create(['job_description_id' => $description->id, 'position_applied' => $description->name]);

    $this->actingAs(User::factory()->create())
        ->put(route('job-application.update', $application), applicationPayload(['job_description_id' => null, 'position_applied' => 'Serbest Pozisyon']))
        ->assertSessionHasNoErrors();

    expect($application->fresh()->job_description_id)->toBeNull()
        ->and($application->fresh()->position_applied)->toBe('Serbest Pozisyon');
});

test('hiring is refused when an employee already carries the candidate\'s T.C. no, and nothing changes', function () {
    Employee::factory()->create(['code' => '10000000146', 'name' => 'Ayşe Mevcut', 'department_id' => null]);
    $application = JobApplication::factory()->create(['national_id' => '10000000146']);
    $interview = Interview::factory()->create(['job_application_id' => $application->id]);
    $user = User::factory()->create();

    $this->actingAs($user)->getJson(route('job-application.hire-check', $application))
        ->assertOk()->assertJsonPath('conflict', fn ($m) => str_contains($m, 'Ayşe Mevcut'));

    $this->actingAs($user)
        ->post(route('job-application-interview.conclude', $interview), [
            'outcome' => 'hired', 'hire' => ['code' => 'NEW-1', 'employment_date' => '2027-01-04'],
        ])->assertSessionHasErrors('hire.national_id');

    expect($interview->fresh()->outcome)->toBeNull()
        ->and($application->fresh()->status)->not->toBe(JobApplicationStatus::Hired)
        ->and(Employee::where('code', 'NEW-1')->exists())->toBeFalse();
});

test('hiring is refused when an earlier application with the same T.C. no was already hired', function () {
    $employee = Employee::factory()->create(['code' => 'EMP-777', 'department_id' => null]);
    JobApplication::factory()->create(['national_id' => '10000000146', 'hired_employee_id' => $employee->id]);
    $application = JobApplication::factory()->create(['national_id' => '10000000146']);

    $this->actingAs(User::factory()->create())->getJson(route('job-application.hire-check', $application))
        ->assertJsonPath('conflict', fn ($m) => str_contains($m, 'daha önce işe alınmış'));
});

test('no conflict is reported for a new person', function () {
    $application = JobApplication::factory()->create(['national_id' => '10000000146']);

    $this->actingAs(User::factory()->create())->getJson(route('job-application.hire-check', $application))
        ->assertOk()->assertJsonPath('conflict', null);
});

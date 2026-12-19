<?php

use App\Enums\JobPostingStatus;
use App\Models\Department;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Models\User;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia as Assert;

function postingDescription(array $overrides = []): JobDescription
{
    return JobDescription::create([
        'code' => 'JD-'.fake()->unique()->numerify('###'), 'name' => 'Operatör', 'responsibilities' => [], 'powers' => [],
        'requirements' => ['Meslek lisesi mezunu'], 'skills' => [], 'working_conditions' => [], 'working_tools' => [],
        'working_hours' => [], 'overtime_status' => [], 'travel_status' => [], ...$overrides,
    ]);
}

function postingPayload(JobDescription $description, array $overrides = []): array
{
    return ['title' => 'Vardiya Operatörü', 'job_description_id' => $description->id, 'headcount' => 2, ...$overrides];
}

test('a posting is created for a job description and takes its department and a code', function () {
    $department = Department::create(['code' => 'URT', 'name' => 'Üretim', 'type' => 'main']);
    $description = postingDescription(['department_id' => $department->id]);
    $this->actingAs($user = User::factory()->create());

    $this->post(route('job-posting.store'), postingPayload($description, ['extra_requirements' => ['Forklift ehliyeti', '  ', 'B sınıfı ehliyet']]))
        ->assertSessionHasNoErrors()->assertRedirect();

    $posting = JobPosting::firstOrFail();
    expect($posting->code)->toStartWith('ILN-')
        ->and($posting->status)->toBe(JobPostingStatus::Draft)
        ->and($posting->department_id)->toBe($department->id)
        ->and($posting->created_by)->toBe($user->id)
        ->and($posting->extra_requirements)->toBe(['Forklift ehliyeti', 'B sınıfı ehliyet']);
});

test('the same position can be advertised again with different requirements', function () {
    $description = postingDescription();
    $this->actingAs(User::factory()->create());

    $this->post(route('job-posting.store'), postingPayload($description, ['extra_requirements' => ['Forklift ehliyeti']]))->assertSessionHasNoErrors();
    $this->post(route('job-posting.store'), postingPayload($description, ['title' => 'Operatör (gece)', 'extra_requirements' => ['Gece çalışabilir']]))->assertSessionHasNoErrors();

    expect(JobPosting::where('job_description_id', $description->id)->count())->toBe(2)
        ->and(JobPosting::pluck('code')->unique())->toHaveCount(2);
});

test('posting dates and pay range are validated', function () {
    $description = postingDescription();
    $this->actingAs(User::factory()->create());

    $this->post(route('job-posting.store'), postingPayload($description, ['opens_at' => '2026-12-20', 'closes_at' => '2026-12-10']))->assertSessionHasErrors('closes_at');
    $this->post(route('job-posting.store'), postingPayload($description, ['salary_min' => 50000, 'salary_max' => 40000]))->assertSessionHasErrors('salary_max');
    $this->post(route('job-posting.store'), postingPayload($description, ['job_description_id' => 99999]))->assertSessionHasErrors('job_description_id');
});

test('the pay range of a posting falls back to its job description', function () {
    $description = postingDescription(['salary_min' => 30000, 'salary_max' => 40000]);
    $inherits = JobPosting::factory()->create(['job_description_id' => $description->id]);
    $own = JobPosting::factory()->create(['job_description_id' => $description->id, 'salary_min' => 45000, 'salary_max' => 55000]);

    expect($inherits->salaryRange())->toBe(['min' => 30000.0, 'max' => 40000.0])
        ->and($own->salaryRange())->toBe(['min' => 45000.0, 'max' => 55000.0]);
});

test('a job description stores pay and shift information', function () {
    $this->actingAs(User::factory()->create());
    $description = postingDescription();

    $this->put(route('job-description.update', $description), [
        'code' => $description->code, 'name' => 'Operatör', 'salary_min' => 30000, 'salary_max' => 38000,
        'is_shift_work' => true, 'shift_details' => '3 vardiya, haftalık dönüşümlü',
    ])->assertSessionHasNoErrors();

    expect($description->fresh())
        ->salary_min->toBe(30000.0)->salary_max->toBe(38000.0)
        ->is_shift_work->toBeTrue()->shift_details->toBe('3 vardiya, haftalık dönüşümlü');

    $this->put(route('job-description.update', $description), [
        'code' => $description->code, 'name' => 'Operatör', 'salary_min' => 40000, 'salary_max' => 30000,
    ])->assertSessionHasErrors('salary_max');
});

test('a posting is published, closed and reopened, and publishing stamps its start date', function () {
    $this->actingAs(User::factory()->create());
    $posting = JobPosting::factory()->create(['status' => JobPostingStatus::Draft, 'opens_at' => null]);

    $this->patch(route('job-posting.status', $posting), ['status' => 'open'])->assertSessionHasNoErrors();
    expect($posting->fresh()->status)->toBe(JobPostingStatus::Open)->and($posting->fresh()->opens_at)->not->toBeNull();

    $this->patch(route('job-posting.status', $posting), ['status' => 'closed']);
    expect($posting->fresh()->status)->toBe(JobPostingStatus::Closed);

    $this->patch(route('job-posting.status', $posting), ['status' => 'bogus'])->assertSessionHasErrors('status');
});

test('an application to a posting takes the posting\'s position, a pool application has none', function () {
    $this->actingAs(User::factory()->create());
    $description = postingDescription(['name' => 'Kalite Operatörü']);
    $posting = JobPosting::factory()->create(['job_description_id' => $description->id]);
    $base = ['first_name' => 'Ayşe', 'last_name' => 'Yılmaz', 'application_date' => '2026-12-01'];

    // the position sent along is ignored: the posting decides
    $this->post(route('job-application.store'), [...$base, 'job_posting_id' => $posting->id, 'position_applied' => 'Başka'])->assertSessionHasNoErrors();
    $this->post(route('job-application.store'), [...$base, 'position_applied' => 'Genel başvuru'])->assertSessionHasNoErrors();

    $viaPosting = JobApplication::where('job_posting_id', $posting->id)->firstOrFail();
    $pool = JobApplication::whereNull('job_posting_id')->firstOrFail();
    expect($viaPosting->job_description_id)->toBe($description->id)
        ->and($viaPosting->position_applied)->toBe('Kalite Operatörü')
        ->and($pool->position_applied)->toBe('Genel başvuru');
});

test('a posting with applications cannot be deleted, one without can', function () {
    $this->actingAs(User::factory()->create());
    $used = JobPosting::factory()->create();
    JobApplication::factory()->create(['job_posting_id' => $used->id]);
    $unused = JobPosting::factory()->create();

    $this->delete(route('job-posting.destroy', $used))->assertSessionHas('message.type', 'danger');
    $this->delete(route('job-posting.destroy', $unused));

    expect(JobPosting::find($used->id))->not->toBeNull()->and(JobPosting::find($unused->id))->toBeNull();
});

test('the posting page lists its applications without personal contact data', function () {
    $this->actingAs(User::factory()->create());
    $posting = JobPosting::factory()->create();
    JobApplication::factory()->create(['job_posting_id' => $posting->id, 'first_name' => 'Ayşe', 'last_name' => 'Yılmaz', 'national_id' => '10000000146']);

    $this->get(route('job-posting.show', $posting))->assertInertia(fn (Assert $page) => $page
        ->component('Modules/HumanResources/JobPosting/ShowPage')
        ->has('applications', 1)
        ->where('applications.0.full_name', 'Ayşe Yılmaz')
        ->missing('applications.0.national_id')
        ->missing('applications.0.phone'));

    $this->get(route('job-posting.index'))->assertInertia(fn (Assert $page) => $page->where('tableData.data.0.applications_count', 1));
});

test('job postings are a permission module the HR specialist role holds and ordinary employees do not', function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);

    $employee = User::factory()->create()->assignRole(RoleTemplates::defaultEmployeeRole());
    $hr = User::factory()->create()->assignRole('İnsan Kaynakları Uzmanı');

    $this->actingAs($employee)->get(route('job-posting.index'))->assertForbidden();
    $this->actingAs($hr)->get(route('job-posting.index'))->assertOk();
});

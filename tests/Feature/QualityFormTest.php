<?php

use App\Enums\Document\DocumentActivityAction;
use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Enums\NonconformityDisposition;
use App\Enums\Notification\NotificationCategory;
use App\Enums\ProblemSeverity;
use App\Enums\QualityForm\MeasurementStatus;
use App\Enums\QualityForm\QualityFormVersionStatus;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentAccess;
use App\Models\Document\DocumentActivityLog;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\HumanResources\Employee\Employee;
use App\Models\Notification\NotificationMessage;
use App\Models\Problem;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\QualityForm\QualityPoint;
use App\Models\User;
use App\Services\QualityForm\QualityNonconformityService;
use App\Services\QualityForm\SpcService;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Notification::fake();

    $this->designer = User::factory()->create();
    $this->manager = User::factory()->create();
    $managerEmployee = Employee::factory()->create(['department_id' => null]);
    $this->manager->accountable()->associate($managerEmployee)->save();

    $this->department = Department::create(['code' => 'URT', 'name' => 'Üretim', 'type' => 'main', 'employee_id' => $managerEmployee->id]);
    $this->document = Document::create([
        'code' => 'URT.FR.01',
        'name' => 'Alçı Hattı Kontrol Formu',
        'department_id' => $this->department->id,
        'document_type_id' => DocumentType::create(['code' => 'FR', 'name' => 'Form'])->id,
        'creator_id' => $this->designer->id,
        'publishing_status' => 'published',
    ]);

    $this->operator = User::factory()->create();
    $this->point = QualityPoint::create(['code' => 'KN-01', 'name' => 'Alçı Hattı Çıkış', 'department_id' => $this->department->id]);
});

function approveDocument(Document $document, int $version = 1): void
{
    $document->versions()->create(['revised_by' => $document->creator_id, 'version' => $version, 'status' => DocumentVersionStatus::Approved]);
}

function densityDesign(): array
{
    return [
        'fields' => [
            ['label' => 'Alçı yoğunluğu', 'type' => 'number', 'required' => true, 'unit' => 'g/cm³', 'min' => 0, 'max' => 5, 'spec_min' => 1.5, 'spec_max' => 1.9],
            ['label' => 'Yüzey görünümü', 'type' => 'boolean', 'required' => true],
            ['label' => 'Parti no', 'type' => 'text', 'required' => false],
        ],
        'rules' => [
            ['name' => 'Düşük yoğunluk', 'field' => 'alci_yogunlugu', 'operator' => 'lt', 'value' => '1.5', 'notify_point_manager' => true, 'send_mail' => true, 'message' => 'Hattı durdurun.'],
        ],
    ];
}

function publishedDensityForm($test): QualityForm
{
    approveDocument($test->document);
    $test->actingAs($test->designer)->post(route('quality-form.store'), ['code' => 'KF-01', 'name' => 'Alçı yoğunluk kontrolü', 'document_id' => $test->document->id]);
    $form = QualityForm::sole();
    $test->put(route('quality-form.draft.save', $form), densityDesign())->assertSessionHasNoErrors();
    $test->post(route('quality-form.publish', $form))->assertSessionHasNoErrors();
    $test->point->forms()->attach($form);
    $test->point->users()->attach($test->operator, ['can_view_history' => false]);

    return $form->refresh();
}

test('a form starts as an empty draft and saves normalized fields', function () {
    $this->actingAs($this->designer)
        ->post(route('quality-form.store'), ['code' => 'KF-01', 'name' => 'Alçı yoğunluk kontrolü', 'document_id' => $this->document->id])
        ->assertRedirect();

    $form = QualityForm::sole();
    $this->put(route('quality-form.draft.save', $form), densityDesign())->assertSessionHasNoErrors();

    $draft = $form->draftVersion;
    expect($draft->version)->toBe(1)
        ->and(collect($draft->fields)->pluck('key')->all())->toBe(['alci_yogunlugu', 'yuzey_gorunumu', 'parti_no'])
        ->and($draft->rules[0]['value'])->toBe(1.5)
        ->and($draft->rules[0]['key'])->not->toBeEmpty();
});

test('the designer rejects a rule without recipients and inverted tolerance', function () {
    $this->actingAs($this->designer)->post(route('quality-form.store'), ['code' => 'KF-01', 'name' => 'X', 'document_id' => $this->document->id]);
    $design = densityDesign();
    $design['fields'][0]['spec_min'] = 2;
    $design['rules'][0]['notify_point_manager'] = false;

    $this->put(route('quality-form.draft.save', QualityForm::sole()), $design)
        ->assertSessionHasErrors(['fields.0.spec_max', 'rules.0.user_ids']);
});

test('a form cannot be published until its document has an approved revision', function () {
    $this->actingAs($this->designer)->post(route('quality-form.store'), ['code' => 'KF-01', 'name' => 'X', 'document_id' => $this->document->id]);
    $form = QualityForm::sole();
    $this->put(route('quality-form.draft.save', $form), densityDesign());

    $this->post(route('quality-form.publish', $form))->assertSessionHasErrors('version');

    approveDocument($this->document, 2);
    $this->post(route('quality-form.publish', $form))->assertSessionHasNoErrors();

    $version = $form->refresh()->currentVersion;
    expect($version->status)->toBe(QualityFormVersionStatus::Published)
        ->and($version->documentVersion->version)->toBe(2)
        ->and($version->published_by)->toBe($this->designer->id);
});

test('a new version retires the old one but past measurements keep their version', function () {
    $form = publishedDensityForm($this);
    $this->actingAs($this->operator)->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.7, 'yuzey_gorunumu' => true]]);

    $this->actingAs($this->designer)->post(route('quality-form.draft.open', $form));
    $design = densityDesign();
    $design['fields'][] = ['label' => 'Sıcaklık', 'type' => 'number', 'required' => false];
    $this->put(route('quality-form.draft.save', $form), $design);
    $this->post(route('quality-form.publish', $form))->assertSessionHasNoErrors();

    $form->refresh();
    expect($form->currentVersion->version)->toBe(2)
        ->and($form->versions()->where('version', 1)->first()->status)->toBe(QualityFormVersionStatus::Retired)
        ->and(QualityMeasurement::sole()->version->version)->toBe(1);
});

test('an operator records an in-spec measurement without alerts', function () {
    $form = publishedDensityForm($this);

    $this->actingAs($this->operator)
        ->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => '1.72', 'yuzey_gorunumu' => '1', 'parti_no' => 'P-77']])
        ->assertSessionHasNoErrors();

    $m = QualityMeasurement::sole();
    expect($m->status)->toBe(MeasurementStatus::Ok)
        ->and($m->values)->toBe(['alci_yogunlugu' => 1.72, 'yuzey_gorunumu' => true, 'parti_no' => 'P-77'])
        ->and($m->triggered_rules)->toBe([])
        ->and(NotificationMessage::count())->toBe(0);
});

test('a low density is nonconforming and notifies the production manager by mail', function () {
    $form = publishedDensityForm($this);

    $this->actingAs($this->operator)
        ->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.42, 'yuzey_gorunumu' => true]])
        ->assertSessionHasNoErrors();

    $m = QualityMeasurement::sole();
    $message = NotificationMessage::sole();

    expect($m->status)->toBe(MeasurementStatus::Nonconforming)
        ->and($m->evaluations['alci_yogunlugu']['result'])->toBe('low')
        ->and($message->category)->toBe(NotificationCategory::Rule)
        ->and($message->title)->toContain('1,42 g/cm³')
        ->and($message->body)->toContain('Hattı durdurun.')
        ->and($message->channels)->toContain('mail')
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$this->manager->id]);

    // The manager can open the record from the notification even without the measurement module.
    config(['permission_modules.enforced' => true]);
    $this->actingAs($this->manager)->get(route('quality-measurement.show', $m))->assertOk();
});

test('entries outside the physical range and missing required fields are rejected', function () {
    $form = publishedDensityForm($this);

    $this->actingAs($this->operator)
        ->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 9]])
        ->assertSessionHasErrors(['values.alci_yogunlugu', 'values.yuzey_gorunumu']);

    expect(QualityMeasurement::count())->toBe(0);
});

test('only operators of the point may enter data, and history needs permission', function () {
    $form = publishedDensityForm($this);
    config(['permission_modules.enforced' => true]);

    $this->actingAs(User::factory()->create())
        ->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.7, 'yuzey_gorunumu' => true]])
        ->assertForbidden();

    $this->actingAs($this->operator)->get(route('terminal.history', [$this->point, $form]))->assertForbidden();

    $this->point->users()->updateExistingPivot($this->operator->id, ['can_view_history' => true]);
    $this->actingAs($this->operator)->get(route('terminal.history', [$this->point, $form]))->assertOk();
});

test('a form not distributed to the point cannot be filled there', function () {
    $form = publishedDensityForm($this);
    $other = QualityPoint::create(['code' => 'KN-02', 'name' => 'Paketleme']);
    $other->users()->attach($this->operator);

    $this->actingAs($this->operator)
        ->post(route('terminal.store', [$other, $form]), ['values' => ['alci_yogunlugu' => 1.7, 'yuzey_gorunumu' => true]])
        ->assertNotFound();
});

test('measurements export as csv per form', function () {
    $form = publishedDensityForm($this);
    $this->actingAs($this->operator)->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.42, 'yuzey_gorunumu' => false]]);

    $csv = $this->actingAs($this->designer)->get(route('quality-measurement.export', ['form' => $form->id]))->assertOk()->streamedContent();

    expect($csv)->toContain('Alçı yoğunluğu (g/cm³)')
        ->and($csv)->toContain('1,42')
        ->and($csv)->toContain('Uygunsuz');
});

test('the management and terminal pages render', function () {
    $form = publishedDensityForm($this);
    $this->actingAs($this->operator)->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.7, 'yuzey_gorunumu' => true]]);

    $this->actingAs($this->designer);
    $this->get(route('quality-form.index'))->assertOk();
    $this->get(route('quality-form.show', $form))->assertOk();
    $this->get(route('quality-point.index'))->assertOk();
    $this->get(route('quality-point.edit', $this->point))->assertJsonPath('form_ids', [$form->id]);
    $this->get(route('quality-measurement.index', ['status' => 'ok']))->assertOk();

    $this->actingAs($this->operator);
    $this->get(route('terminal.index'))->assertRedirect(route('terminal.point', $this->point));
    $this->get(route('terminal.point', $this->point))->assertOk();
    $this->get(route('terminal.form', [$this->point, $form]))->assertOk();
});

test('an operator without module permissions lands on the terminal', function () {
    publishedDensityForm($this);

    $this->actingAs($this->operator)->get(route('dashboard'))->assertRedirect(route('terminal.index'));
    $this->actingAs($this->designer)->get(route('dashboard'))->assertOk();
});

test('a rule can open a nonconformity record automatically, once per measurement', function () {
    approveDocument($this->document);
    $this->actingAs($this->designer)->post(route('quality-form.store'), ['code' => 'KF-01', 'name' => 'Alçı yoğunluk kontrolü', 'document_id' => $this->document->id]);
    $form = QualityForm::sole();
    $design = densityDesign();
    // No recipients at all: opening a record is enough for a rule
    $design['rules'][0] = [...$design['rules'][0], 'notify_point_manager' => false, 'open_problem' => true];
    $this->put(route('quality-form.draft.save', $form), $design)->assertSessionHasNoErrors();
    $this->post(route('quality-form.publish', $form))->assertSessionHasNoErrors();
    $this->point->forms()->attach($form);
    $this->point->users()->attach($this->operator, ['can_view_history' => false]);

    $this->actingAs($this->operator)
        ->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.42, 'yuzey_gorunumu' => true]])
        ->assertSessionHasNoErrors();

    $measurement = QualityMeasurement::sole();
    $problem = Problem::sole();
    expect($problem->quality_measurement_id)->toBe($measurement->id)
        ->and($problem->title)->toBe('Alçı yoğunluk kontrolü: Alçı yoğunluğu uygun değil')
        ->and($problem->description)->toContain('Alçı yoğunluğu: 1.42 g/cm³ (alt tolerans 1.5 g/cm³)')
        ->and($problem->description)->toContain('Hattı durdurun.')
        ->and($problem->department_id)->toBe($this->department->id)
        ->and($problem->detected_by_id)->toBe($this->operator->id)
        ->and($problem->severity)->toBe(ProblemSeverity::High)
        ->and($problem->problemSourceType->key)->toBe('production_control');

    // Opening it by hand later goes to the same record
    $this->actingAs($this->manager)->post(route('quality-measurement.problem', $measurement))
        ->assertRedirect(route('problem.show', $problem));
    expect(Problem::count())->toBe(1);
});

test('a nonconformity is opened from a measurement by hand and the product disposition is recorded', function () {
    $form = publishedDensityForm($this);
    $this->actingAs($this->operator)->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.95, 'yuzey_gorunumu' => false]]);
    $measurement = QualityMeasurement::sole();
    expect(Problem::count())->toBe(0);

    $this->actingAs($this->manager)->get(route('quality-measurement.show', $measurement))
        ->assertInertia(fn ($page) => $page->where('canOpenProblem', true)->where('measurement.problems', []));

    $this->post(route('quality-measurement.problem', $measurement))->assertRedirect();
    $problem = Problem::sole();
    expect($problem->title)->toBe('Alçı yoğunluk kontrolü: Alçı yoğunluğu, Yüzey görünümü uygun değil');

    $this->put(route('problem.update', $problem), [
        'title' => $problem->title,
        'description' => $problem->description,
        'problem_source_type_id' => $problem->problem_source_type_id,
        'severity' => 'high',
        'detected_date' => now()->toDateString(),
        'product_name' => 'Alçı levha 12,5 mm',
        'lot_number' => 'P-77',
        'quantity' => 120,
        'unit' => 'adet',
    ])->assertSessionHasNoErrors();

    $this->post(route('problem.disposition', $problem), ['disposition' => 'nope'])->assertSessionHasErrors('disposition');
    $this->post(route('problem.disposition', $problem), ['disposition' => 'scrap', 'disposition_note' => '120 adet hurdaya ayrıldı'])
        ->assertSessionHasNoErrors();

    $problem->refresh();
    expect($problem->lot_number)->toBe('P-77')
        ->and((float) $problem->quantity)->toBe(120.0)
        ->and($problem->disposition)->toBe(NonconformityDisposition::Scrap)
        ->and($problem->disposition_by_id)->toBe($this->manager->id)
        ->and($problem->disposition_at)->not->toBeNull();

    $this->get(route('problem.show', $problem))->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('problem.quality_measurement.id', $measurement->id)
            ->where('problem.disposition', 'scrap')
            ->has('dispositions', 6));

    $this->get(route('quality-measurement.show', $measurement))
        ->assertInertia(fn ($page) => $page->where('measurement.problems.0.code', $problem->code));
});

test('a form can carry several procedures from document management, shown inside the terminal', function () {
    Storage::fake('public');
    $form = publishedDensityForm($this);
    $type = DocumentType::create(['code' => 'TL', 'name' => 'Talimat']);
    $make = function (string $code, string $name, bool $approved = true) use ($type) {
        $doc = Document::create([
            'code' => $code, 'name' => $name, 'department_id' => $this->department->id,
            'document_type_id' => $type->id, 'creator_id' => $this->designer->id, 'publishing_status' => 'published',
        ]);
        if ($approved) {
            approveDocument($doc);
        }
        $doc->addMediaFromString("$name icerigi")->usingFileName(strtolower($code).'.txt')->toMediaCollection('document');

        return $doc;
    };
    $sampling = $make('URT.TL.02', 'Numune alma talimatı');
    $test = $make('URT.TL.01', 'Test talimatı');
    $draft = $make('URT.TL.03', 'Taslak talimat', approved: false);

    $info = ['code' => 'KF-01', 'name' => $form->name, 'document_id' => $this->document->id];
    $this->actingAs($this->designer)
        ->put(route('quality-form.update', $form), [...$info, 'procedure_ids' => [$test->id, $sampling->id, $draft->id]])
        ->assertSessionHasNoErrors();
    expect($form->procedures()->pluck('documents.id')->all())->toBe([$test->id, $sampling->id, $draft->id]);

    $this->actingAs($this->operator)->get(route('terminal.point', $this->point))
        ->assertInertia(fn ($page) => $page
            ->has('forms.0.procedures', 3)
            ->where('forms.0.procedures.0.code', 'URT.TL.01')
            ->where('forms.0.procedures.0.type', 'Talimat')
            ->where('forms.0.procedures.0.available', true)
            ->where('forms.0.procedures.2.available', false));

    $response = $this->get(route('terminal.procedure', [$this->point, $form, $test]))->assertOk();
    expect($response->headers->get('Content-Disposition'))->toStartWith('inline')
        ->and($response->headers->get('Content-Type'))->toContain('text/plain');

    // Not approved, or not assigned to this form: not served
    $this->get(route('terminal.procedure', [$this->point, $form, $draft]))->assertNotFound();
    $this->get(route('terminal.procedure', [$this->point, $form, $this->document]))->assertNotFound();

    // Removing all assignments falls back to the form's own document
    $this->actingAs($this->designer)->put(route('quality-form.update', $form), [...$info, 'procedure_ids' => []]);
    $this->actingAs($this->operator)->get(route('terminal.form', [$this->point, $form]))
        ->assertInertia(fn ($page) => $page->has('form.procedures', 1)->where('form.procedures.0.code', 'URT.FR.01'));
});

test('spc computes control limits, capability and rule signals', function () {
    $spc = app(SpcService::class);

    // mean 10, moving ranges all 1 => sigma 1/1.128
    $stats = $spc->statistics([10, 11, 10, 9, 10, 11, 10, 9, 10], 7.0, 13.0);
    expect(round($stats['mean'], 3))->toBe(10.0)
        ->and(round($stats['sigma_within'], 4))->toBe(round(1 / 1.128, 4))
        ->and(round($stats['ucl'], 3))->toBe(round(10 + 3 / 1.128, 3))
        ->and($stats['cp'])->toBe(round(6 / (6 / 1.128), 3))
        ->and($stats['cpk'])->toBe($stats['cp']);

    // one-sided tolerance: only Cpk
    expect($spc->statistics([1, 2, 3], null, 10.0)['cp'])->toBeNull();

    $signals = collect($spc->signals([10, 10.1, 9.9, 10, 20, 10, 11, 12, 13, 14, 15], 10.0, 0.5));
    expect($signals->where('rule', 1)->pluck('index')->all())->toContain(4)
        ->and($signals->where('rule', 4)->pluck('index')->all())->toContain(10);
});

test('the spc page charts a numeric field of the measurements', function () {
    $form = publishedDensityForm($this);
    foreach ([1.7, 1.72, 1.69, 1.71, 1.95] as $i => $v) {
        QualityMeasurement::create(['quality_point_id' => $this->point->id, 'quality_form_id' => $form->id,
            'quality_form_version_id' => $form->current_version_id, 'values' => ['alci_yogunlugu' => $v, 'yuzey_gorunumu' => true],
            'status' => 'ok', 'measured_at' => now()->subHours(10 - $i)]);
    }

    $this->actingAs($this->designer)->get(route('quality-spc.index', ['form' => $form->id, 'field' => 'alci_yogunlugu']))
        ->assertInertia(fn ($p) => $p->component('Modules/QualityForm/Spc/IndexPage')
            ->where('forms.0.fields.0.id', 'alci_yogunlugu')
            ->where('result.stats.n', 5)
            ->where('result.stats.usl', 1.9)
            ->where('result.stats.out_of_spec', 1)
            ->where('result.points.4.value', 1.95));
});

test('the lot field links the measurement and its nonconformity to the lot', function () {
    $design = densityDesign();
    $design['fields'][2] = ['label' => 'Parti no', 'type' => 'lot', 'required' => true];
    $form = publishedDensityForm($this);
    $this->actingAs($this->designer)->post(route('quality-form.draft.open', $form));
    $this->put(route('quality-form.draft.save', $form), $design)->assertSessionHasNoErrors();
    $this->post(route('quality-form.publish', $form))->assertSessionHasNoErrors();

    $this->actingAs($this->operator)
        ->post(route('terminal.store', [$this->point, $form]), ['values' => ['alci_yogunlugu' => 1.2, 'yuzey_gorunumu' => true, 'parti_no' => ' U-1 ']])
        ->assertSessionHasNoErrors();
    $measurement = QualityMeasurement::sole();
    expect($measurement->lot_number)->toBe('U-1')
        ->and(app(QualityNonconformityService::class)->open($measurement, $this->operator)->lot_number)->toBe('U-1');
});

/** A form with one procedure (a work instruction with an uploaded file), set to the given way of deciding who opens it */
function formWithProcedure(object $test, array $access = ['mode' => 'form'], ?User $creator = null): array
{
    Storage::fake('public');
    $form = publishedDensityForm($test);
    $procedure = Document::create([
        'code' => 'URT.TL.09', 'name' => 'Kalıp çıkarma talimatı', 'department_id' => $test->department->id,
        'document_type_id' => DocumentType::create(['code' => 'TL', 'name' => 'Talimat'])->id,
        'creator_id' => ($creator ?? $test->designer)->id, 'publishing_status' => 'published',
    ]);
    approveDocument($procedure);
    $procedure->addMediaFromString('talimat icerigi')->usingFileName('talimat.txt')->toMediaCollection('document');

    $test->actingAs($test->designer)
        ->put(route('quality-form.update', $form), [
            'code' => 'KF-01', 'name' => $form->name, 'document_id' => $test->document->id,
            'procedure_ids' => [$procedure->id], 'procedure_access' => [$procedure->id => $access],
        ])
        ->assertSessionHasNoErrors();

    return [$form->refresh(), $procedure];
}

test('by default everyone who may use the form opens its procedures', function () {
    [$form, $procedure] = formWithProcedure($this);

    expect($form->procedures()->first()->pivot->access_mode->value)->toBe('form');
    $this->actingAs($this->operator)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();
});

test('a procedure that follows the document permissions is locked for people the document does not reach', function () {
    [$form, $procedure] = formWithProcedure($this, ['mode' => 'document']);

    $this->actingAs($this->operator)->get(route('terminal.point', $this->point))
        ->assertInertia(fn ($page) => $page
            ->where('forms.0.procedures.0.locked', true)
            ->where('forms.0.procedures.0.code', null)
            ->where('forms.0.procedures.0.url', null));
    $this->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertForbidden();

    // A person the document's own rules let in (here a reader of its type) opens it, and it is written to the trail
    DocumentTypeAuthority::create(['document_type_id' => $procedure->document_type_id, 'user_id' => $this->operator->id, 'role' => DocumentAuthorityRole::Viewer]);
    $this->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();

    $log = DocumentActivityLog::where('document_id', $procedure->id)->where('action', DocumentActivityAction::Viewed->value)->sole();
    expect($log->user_id)->toBe($this->operator->id)
        ->and($log->meta['via'])->toBe('quality-form')
        ->and($log->meta['form'])->toBe('KF-01');

    // The same viewer opening it again straight away is one entry; a download is its own
    $this->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();
    $this->get(route('terminal.procedure', [$this->point, $form, $procedure, 'download' => 1]))->assertOk();
    expect(DocumentActivityLog::where('document_id', $procedure->id)->where('action', DocumentActivityAction::Viewed->value)->count())->toBe(1)
        ->and(DocumentActivityLog::where('document_id', $procedure->id)->where('action', DocumentActivityAction::Downloaded->value)->count())->toBe(1);
});

test('a closed document follows the form only for the people named for it', function () {
    [$form, $procedure] = formWithProcedure($this, ['mode' => 'document']);
    $procedure->update(['access_restricted' => true]);
    DocumentTypeAuthority::create(['document_type_id' => $procedure->document_type_id, 'user_id' => $this->operator->id, 'role' => DocumentAuthorityRole::Viewer]);

    $this->actingAs($this->operator)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertForbidden();

    DocumentAccess::create(['document_id' => $procedure->id, 'user_id' => $this->operator->id, 'can_edit' => false]);
    $this->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();
});

test('a custom list opens a procedure to the people and roles on it, and administrators always', function () {
    $foreman = User::factory()->create();
    $engineer = User::factory()->create();
    $admin = User::factory()->create()->assignRole(Role::findOrCreate('Sistem Yöneticisi'));
    foreach ([$foreman, $engineer, $admin] as $person) {
        $this->point->users()->attach($person, ['can_view_history' => false]);
    }
    $engineerRole = Role::findOrCreate('Üretim Mühendisi');
    $engineer->assignRole($engineerRole);

    [$form, $procedure] = formWithProcedure($this, ['mode' => 'custom', 'user_ids' => [$foreman->id], 'role_ids' => [$engineerRole->id]]);

    $this->actingAs($this->operator)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertForbidden();
    $this->actingAs($foreman)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();
    $this->actingAs($engineer)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();
    $this->actingAs($admin)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();

    // The list is kept when the form is saved again without mentioning it
    $this->actingAs($this->designer)->put(route('quality-form.update', $form), [
        'code' => 'KF-01', 'name' => 'Yeni ad', 'document_id' => $this->document->id, 'procedure_ids' => [$procedure->id],
    ])->assertSessionHasNoErrors();
    $attachment = $form->procedures()->first()->pivot;
    expect($attachment->access_mode->value)->toBe('custom')
        ->and($attachment->allowed_user_ids)->toBe([$foreman->id])
        ->and($attachment->allowed_role_ids)->toBe([$engineerRole->id]);

    // Switching it back to the form's own people clears the list
    $this->put(route('quality-form.update', $form), [
        'code' => 'KF-01', 'name' => 'Yeni ad', 'document_id' => $this->document->id,
        'procedure_ids' => [$procedure->id], 'procedure_access' => [$procedure->id => ['mode' => 'form']],
    ])->assertSessionHasNoErrors();
    $this->actingAs($this->operator)->get(route('terminal.procedure', [$this->point, $form, $procedure]))->assertOk();
    expect($form->procedures()->first()->pivot->allowed_user_ids)->toBeNull();
});

test('a custom list must name someone, and a form cannot take in a document its designer may not see', function () {
    [$form, $procedure] = formWithProcedure($this);
    $info = ['code' => 'KF-01', 'name' => $form->name, 'document_id' => $this->document->id];

    $this->actingAs($this->designer)->put(route('quality-form.update', $form), [
        ...$info, 'procedure_ids' => [$procedure->id], 'procedure_access' => [$procedure->id => ['mode' => 'custom']],
    ])->assertSessionHasErrors(["procedure_access.{$procedure->id}.user_ids"]);

    $stranger = User::factory()->create();
    $closed = Document::create([
        'code' => 'URT.TL.10', 'name' => 'Kapalı talimat', 'department_id' => $this->department->id,
        'document_type_id' => $procedure->document_type_id, 'creator_id' => $stranger->id, 'publishing_status' => 'published', 'access_restricted' => true,
    ]);
    $this->put(route('quality-form.update', $form), [...$info, 'procedure_ids' => [$procedure->id, $closed->id]])
        ->assertSessionHasErrors('procedure_ids');
    expect($form->procedures()->count())->toBe(1);
});

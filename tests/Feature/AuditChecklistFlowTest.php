<?php

use App\Models\Audit;
use App\Models\AuditChecklistTemplate;
use App\Models\AuditType;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function makeInternalAuditType(): AuditType
{
    return AuditType::firstOrCreate(
        ['key' => 'internal'],
        ['name' => 'İç Denetim', 'direction' => 'internal', 'is_protected' => true]
    );
}

test('starting an internal audit with a checklist template auto-generates unanswered rows for every question', function () {
    $auditor = User::factory()->create();
    $template = AuditChecklistTemplate::create(['name' => 'ISO 9001 Proses Checklist\'i']);
    $template->questions()->create(['question' => 'Proses akış şeması güncel mi?', 'sort_order' => 1]);
    $template->questions()->create(['question' => 'Kalibrasyon kayıtları eksiksiz mi?', 'sort_order' => 2]);

    $this->actingAs($auditor)
        ->post(route('audit.store'), [
            'title' => 'Üretim Prosesi İç Denetimi',
            'audit_type_id' => makeInternalAuditType()->id,
            'planned_date' => now()->addDay()->toDateString(),
            'checklist_template_id' => $template->id,
        ])
        ->assertSessionHasNoErrors();

    $audit = Audit::first();

    expect($audit->checklists)->toHaveCount(1)
        ->and($audit->checklists->first()->answers)->toHaveCount(2)
        ->and($audit->checklists->first()->answers->first()->answer)->toBeNull();
});

test('answering a checklist question and raising a finding links the problem back to that question', function () {
    $auditor = User::factory()->create();
    $template = AuditChecklistTemplate::create(['name' => 'ISO 9001 Proses Checklist\'i']);
    $question = $template->questions()->create(['question' => 'Proses akış şeması güncel mi?', 'sort_order' => 1]);

    $audit = Audit::create([
        'title' => 'Üretim Prosesi İç Denetimi',
        'audit_type_id' => makeInternalAuditType()->id,
        'auditor_id' => $auditor->id,
        'planned_date' => now(),
        'status' => 'in_progress',
        'actual_date' => now(),
    ]);
    $checklist = $audit->checklists()->create(['audit_checklist_template_id' => $template->id]);
    $answer = $checklist->answers()->create(['audit_checklist_question_id' => $question->id]);

    $this->actingAs($auditor)
        ->put(route('audit-checklist-answer.update', $answer), [
            'answer' => 'non_compliant',
            'notes' => 'Şema 2 yıl önceki revizyonu gösteriyor.',
        ])
        ->assertSessionHasNoErrors();

    expect($answer->fresh()->answer->value)->toBe('non_compliant')
        ->and($answer->fresh()->answered_by_id)->toBe($auditor->id);

    $this->actingAs($auditor)
        ->post(route('problem.store'), [
            'audit_id' => $audit->id,
            'audit_checklist_answer_id' => $answer->id,
            'title' => 'Proses akış şeması güncel değil',
            'description' => 'Şema 2 yıl önceki revizyonu gösteriyor.',
            'problem_source_type_id' => problemSourceTypeId('audit_finding'),
            'severity' => 'medium',
            'detected_date' => now()->toDateString(),
        ])
        ->assertSessionHasNoErrors();

    expect($answer->fresh()->problem)->not->toBeNull()
        ->and($answer->fresh()->problem->audit_checklist_answer_id)->toBe($answer->id);
});

test('a numeric-type question stores its answer in the value column', function () {
    $auditor = User::factory()->create();
    $template = AuditChecklistTemplate::create(['name' => 'Ölçüm Checklist\'i']);
    $question = $template->questions()->create(['question' => 'Son kalibrasyondan bu yana geçen gün sayısı', 'question_type' => 'numeric', 'sort_order' => 1]);
    $audit = Audit::create([
        'title' => 'Cihaz Kontrolü',
        'audit_type_id' => makeInternalAuditType()->id,
        'auditor_id' => $auditor->id,
        'planned_date' => now(),
        'status' => 'in_progress',
        'actual_date' => now(),
    ]);
    $checklist = $audit->checklists()->create(['audit_checklist_template_id' => $template->id]);
    $answer = $checklist->answers()->create(['audit_checklist_question_id' => $question->id]);

    $this->actingAs($auditor)
        ->put(route('audit-checklist-answer.update', $answer), ['value' => '42'])
        ->assertSessionHasNoErrors();

    expect($answer->fresh()->value)->toBe('42')
        ->and($answer->fresh()->answer)->toBeNull();
});

test('a file-evidence question accepts an uploaded document', function () {
    Storage::fake('public');

    $auditor = User::factory()->create();
    $template = AuditChecklistTemplate::create(['name' => '5S Checklist\'i']);
    $question = $template->questions()->create(['question' => 'Saha fotoğrafı ekleyin', 'question_type' => 'file_evidence', 'sort_order' => 1]);
    $audit = Audit::create([
        'title' => '5S Denetimi',
        'audit_type_id' => makeInternalAuditType()->id,
        'auditor_id' => $auditor->id,
        'planned_date' => now(),
        'status' => 'in_progress',
        'actual_date' => now(),
    ]);
    $checklist = $audit->checklists()->create(['audit_checklist_template_id' => $template->id]);
    $answer = $checklist->answers()->create(['audit_checklist_question_id' => $question->id]);

    $this->actingAs($auditor)
        ->post(route('audit-checklist-answer.update', $answer), [
            '_method' => 'put',
            'evidence' => [UploadedFile::fake()->image('saha.jpg')],
        ])
        ->assertSessionHasNoErrors();

    expect($answer->fresh()->getMedia('evidence'))->toHaveCount(1);
});

/** An in-progress audit with one checklist of the given question types. */
function auditWithQuestions(User $auditor, array $types): Audit
{
    $template = AuditChecklistTemplate::create(['name' => 'Tedarikçi Checklist\'i']);
    $audit = Audit::create([
        'title' => 'Tedarikçi Denetimi',
        'audit_type_id' => makeInternalAuditType()->id,
        'auditor_id' => $auditor->id,
        'planned_date' => now(),
        'status' => 'in_progress',
        'actual_date' => now(),
    ]);
    $checklist = $audit->checklists()->create(['audit_checklist_template_id' => $template->id]);
    foreach ($types as $i => $type) {
        $question = $template->questions()->create(['question' => "Soru {$i}", 'question_type' => $type, 'sort_order' => $i]);
        $checklist->answers()->create(['audit_checklist_question_id' => $question->id]);
    }

    return $audit->load('checklists.answers');
}

test('answers still on screen are saved when the audit is completed', function () {
    $auditor = User::factory()->create();
    $audit = auditWithQuestions($auditor, ['compliance_4', 'yes_no', 'rating_1_5']);
    [$a1, $a2, $a3] = $audit->checklists->first()->answers->all();

    $this->actingAs($auditor)->post(route('audit.complete', $audit), [
        'result' => 'passed',
        'answers' => [
            ['id' => $a1->id, 'answer' => 'compliant', 'value' => '', 'notes' => 'Belge görüldü'],
            ['id' => $a2->id, 'answer' => null, 'value' => 'evet', 'notes' => ''],
        ],
    ])->assertSessionHas('message.type', 'success');

    expect($audit->fresh()->status->value)->toBe('completed')
        ->and($a1->fresh()->answer->value)->toBe('compliant')
        ->and($a1->fresh()->notes)->toBe('Belge görüldü')
        ->and($a1->fresh()->answered_by_id)->toBe($auditor->id)
        ->and($a2->fresh()->value)->toBe('evet')
        ->and($a3->fresh()->answered_at)->toBeNull();

    // A completed audit's answers can no longer be changed
    $this->put(route('audit-checklist-answer.update', $a3), ['value' => '4'])->assertSessionHas('message.type', 'danger');
    $this->put(route('audit-checklist-answer.update-many', $audit), ['answers' => [['id' => $a3->id, 'value' => '4']]])
        ->assertSessionHas('message.type', 'danger');
    expect($a3->fresh()->value)->toBeNull();
});

test('saving all answers writes only changed answers of that audit', function () {
    $auditor = User::factory()->create();
    $audit = auditWithQuestions($auditor, ['numeric', 'text']);
    $other = auditWithQuestions($auditor, ['numeric']);
    [$a1, $a2] = $audit->checklists->first()->answers->all();
    $foreign = $other->checklists->first()->answers->first();

    $this->actingAs($auditor)->put(route('audit-checklist-answer.update-many', $audit), ['answers' => [
        ['id' => $a1->id, 'value' => '12'],
        ['id' => $a2->id, 'value' => ''],
        ['id' => $foreign->id, 'value' => '99'],
    ]])->assertSessionHas('message.content', '1 cevap kaydedildi.');

    expect($a1->fresh()->value)->toBe('12')
        ->and($a2->fresh()->answered_at)->toBeNull()
        ->and($foreign->fresh()->value)->toBeNull();
});

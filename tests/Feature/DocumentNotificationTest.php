<?php

use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\Notification\NotificationRecipient;
use App\Models\User;
use App\Services\Document\Ai\DocumentAiReview;
use App\Services\Document\DocumentNotifier;
use App\Services\Document\DocumentWorkflowService;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    Queue::fake();
    $this->author = User::factory()->create();
    $this->reviewer = User::factory()->create();
    $this->approver = User::factory()->create();

    $type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
    DocumentTypeAuthority::create(['document_type_id' => $type->id, 'user_id' => $this->reviewer->id, 'role' => DocumentAuthorityRole::Reviewer]);
    DocumentTypeAuthority::create(['document_type_id' => $type->id, 'user_id' => $this->approver->id, 'role' => DocumentAuthorityRole::Approver]);

    $document = Document::create([
        'code' => 'PR-007', 'name' => 'Kalibrasyon Prosedürü', 'creator_id' => $this->author->id, 'publishing_status' => 'draft',
        'department_id' => Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main'])->id,
        'document_type_id' => $type->id,
    ]);
    $this->version = $document->versions()->create(['version' => 1, 'status' => 'draft', 'revised_by' => $this->author->id]);
    $this->workflow = app(DocumentWorkflowService::class);
});

/** What a user was told about the document, newest last. */
function told(User $user): array
{
    return NotificationRecipient::where('user_id', $user->id)->with('message')->get()
        ->map(fn ($r) => $r->message->title.' | '.$r->message->body)->all();
}

test('submitting tells the type\'s reviewers, not the author who submitted', function () {
    $this->workflow->submitForReview($this->version, $this->author);

    expect(told($this->reviewer))->toHaveCount(1)->and(told($this->reviewer)[0])->toContain('İnceleme bekleyen revizyon: PR-007')
        ->and(told($this->author))->toBeEmpty()
        ->and(told($this->approver))->toBeEmpty();
});

test('a review that passes goes on to the approvers, one that fails goes back to the author', function () {
    $this->workflow->submitForReview($this->version, $this->author);
    $this->workflow->review($this->version, $this->reviewer, true, 'Uygun');

    expect(told($this->approver)[0])->toContain('Onay bekleyen revizyon')->and(told($this->author))->toBeEmpty();

    $second = $this->version->document->versions()->create(['version' => 2, 'status' => 'in_review', 'revised_by' => $this->author->id]);
    $this->workflow->review($second, $this->reviewer, false, 'Eksik');

    expect(told($this->author)[0])->toContain('Revizyon reddedildi')->toContain('Gerekçe: ');
});

test('approval and rejection tell the author who decided', function () {
    $this->version->update(['status' => DocumentVersionStatus::PendingApproval]);
    $this->workflow->approve($this->version, $this->approver);

    expect(told($this->author)[0])->toContain('Revizyon onaylandı')->toContain($this->approver->name);

    $second = $this->version->document->versions()->create(['version' => 2, 'status' => 'pending_approval', 'revised_by' => $this->author->id]);
    $this->workflow->reject($second, $this->approver, 'Kapsam dar');

    expect(told($this->author))->toHaveCount(2)->and(told($this->author)[1])->toContain('Kapsam dar');
});

test('a system decision is named as the agent, and a system approval does not ask the approvers first', function () {
    $this->version->update(['status' => DocumentVersionStatus::InReview]);
    $this->workflow->review($this->version, null, true, 'puan 92', ['ai' => true]);
    $this->workflow->approve($this->version, null, ['ai' => true]);

    expect(told($this->approver))->toBeEmpty()
        ->and(told($this->author)[0])->toContain('Yapay Zeka Onay Ajanı');
});

test('revoking an AI approval tells the author', function () {
    $this->version->update(['status' => DocumentVersionStatus::Approved, 'ai_decision' => 'auto_approved', 'ai_decision_meta' => []]);

    app(DocumentAiReview::class)->revoke($this->version, $this->approver, 'Kapsam yetersiz');

    expect(told($this->author)[0])->toContain('Yapay zeka onayı geri alındı')->toContain('Kapsam yetersiz');
});

test('a failing notification never undoes or blocks the workflow step', function () {
    $this->mock(NotificationService::class)->shouldReceive('send')->andThrow(new RuntimeException('mail down'));

    $this->version->update(['status' => DocumentVersionStatus::PendingApproval]);
    app(DocumentWorkflowService::class)->approve($this->version, $this->approver);

    expect($this->version->fresh()->status)->toBe(DocumentVersionStatus::Approved);
});

test('nobody is told when the type has no one for that role', function () {
    DocumentTypeAuthority::where('role', DocumentAuthorityRole::Reviewer)->delete();

    app(DocumentNotifier::class)->submitted($this->version, $this->author);

    expect(NotificationRecipient::count())->toBe(0);
});

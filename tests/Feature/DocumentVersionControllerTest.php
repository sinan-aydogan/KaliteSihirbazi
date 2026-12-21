<?php

use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentRevisionRequestStatus;
use App\Enums\Document\DocumentVersionStatus;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentRevisionRequest;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Setting::create(['code' => 'document_naming_rule', 'module' => 'document', 'type' => 'string', 'value' => 'auto']);
    $this->department = Department::create(['code' => 'QA', 'name' => 'Quality', 'type' => 'main']);
    $this->documentType = DocumentType::create(['code' => 'PROC', 'name' => 'Procedure']);
    $this->creator = User::factory()->create();
    $this->document = Document::create([
        'code' => 'QA.PROC.1',
        'name' => 'Quality Manual',
        'department_id' => $this->department->id,
        'document_type_id' => $this->documentType->id,
        'creator_id' => $this->creator->id,
        'publishing_status' => 'draft',
    ]);
    $this->document->addMediaFromString('dummy contents')->usingFileName('manual.pdf')->toMediaCollection('document');
    $this->document->versions()->create([
        'revised_by' => $this->creator->id,
        'version' => 1,
        'status' => DocumentVersionStatus::Approved,
    ]);

    $this->author = User::factory()->create();
    DocumentTypeAuthority::create([
        'document_type_id' => $this->documentType->id,
        'user_id' => $this->author->id,
        'role' => DocumentAuthorityRole::Author,
        'granted_by' => $this->creator->id,
    ]);
});

test('an author can submit a new revision for an existing document', function () {
    $file = UploadedFile::fake()->create('manual-v2.pdf', 50, 'application/pdf');

    $this->actingAs($this->author)->post(route('document-version.store', $this->document), [
        'file' => $file,
        'revision_reason' => 'Kapsam güncellendi',
    ])->assertSessionHasNoErrors()->assertRedirect();

    expect($this->document->versions()->count())->toBe(2);
    $newVersion = $this->document->versions()->latest('version')->first();
    expect($newVersion->version)->toBe(2);
    expect($newVersion->status)->toBe(DocumentVersionStatus::Draft);

    $this->actingAs($this->author)->get(route('document.show', $this->document))->assertOk();
});

test('a non-author cannot submit a new revision', function () {
    $stranger = User::factory()->create();

    $this->actingAs($stranger)->post(route('document-version.store', $this->document), [
        'revision_reason' => 'nope',
    ])->assertForbidden();

    expect($this->document->versions()->count())->toBe(1);
});

test('a new revision cannot be started while one is already in flight', function () {
    $this->document->versions()->create([
        'revised_by' => $this->author->id,
        'version' => 2,
        'status' => DocumentVersionStatus::Draft,
    ]);

    $this->actingAs($this->author)->post(route('document-version.store', $this->document), [
        'revision_reason' => 'ikinci deneme',
    ])->assertRedirect()->assertSessionHas('message.type', 'danger');

    expect($this->document->versions()->count())->toBe(2);
});

test('a new revision cannot be started on a cancelled document', function () {
    $this->document->update(['publishing_status' => 'cancelled', 'cancelled_at' => now(), 'cancelled_by' => $this->creator->id]);

    $this->actingAs($this->author)->post(route('document-version.store', $this->document), [
        'revision_reason' => 'irrelevant',
    ])->assertForbidden();
});

test('submitting a new revision completes the accepted revision request it fulfills', function () {
    $revisionRequest = DocumentRevisionRequest::create([
        'document_id' => $this->document->id,
        'requested_by' => $this->creator->id,
        'reason' => 'update needed',
        'status' => DocumentRevisionRequestStatus::Accepted,
        'resolved_by' => $this->author->id,
        'resolved_at' => now(),
    ]);

    $this->actingAs($this->author)->post(route('document-version.store', $this->document), [
        'revision_reason' => 'Talebi karşılıyorum',
        'revision_request_id' => $revisionRequest->id,
    ])->assertSessionHasNoErrors();

    $revisionRequest->refresh();
    expect($revisionRequest->status)->toBe(DocumentRevisionRequestStatus::Completed);
    expect($revisionRequest->resulting_version_id)->toBe($this->document->versions()->latest('version')->first()->id);
});

test('each revision keeps its own file and readers only get the approved one', function () {
    $this->actingAs($this->author)->post(route('document-version.store', $this->document), [
        'file' => UploadedFile::fake()->create('manual-v2.pdf', 50, 'application/pdf'),
        'revision_reason' => 'Kapsam güncellendi',
    ])->assertSessionHasNoErrors();

    $document = $this->document->fresh();
    [$v1, $v2] = $document->versions()->orderBy('version')->get()->all();
    expect($document->getMedia('document'))->toHaveCount(2)
        // The legacy, untagged file stays the approved revision's file
        ->and($document->publishedFile()->file_name)->toBe('manual.pdf')
        ->and($document->fileFor($v2)->file_name)->toBe('manual-v2.pdf')
        ->and($document->fileFor($v1)->file_name)->toBe('manual.pdf');

    // A reader sees no pending file and no raw media list
    $reader = User::factory()->create();
    DocumentTypeAuthority::create(['document_type_id' => $this->documentType->id, 'user_id' => $reader->id, 'role' => DocumentAuthorityRole::Viewer, 'granted_by' => $this->author->id]);
    $this->actingAs($reader)->getJson(route('document.show', $this->document))
        ->assertJsonPath('pending_file', null)
        ->assertJsonMissingPath('media')
        ->assertJsonPath('revisions.1.file', null);
    $readerView = $this->actingAs($reader)->getJson(route('document.show', $this->document));
    expect($readerView->json('file'))->toBe('/document/'.$this->document->id.'/file')->and($readerView->json('file_info.name'))->toBe('manual.pdf');
    $this->actingAs($reader)->get($readerView->json('file'))->assertOk()->assertDownload('manual.pdf');
    // ... and is refused the pending revision's file even when it asks for it by number
    $this->actingAs($reader)->get(route('document.file', [$this->document, 'version' => $v2->id]))->assertForbidden();

    // The author also gets the pending revision's file
    $authorView = $this->actingAs($this->author)->getJson(route('document.show', $this->document));
    expect($authorView->json('pending_file'))->toBe('/document/'.$this->document->id.'/file?version='.$v2->id)->and($authorView->json('pending_file_name'))->toBe('manual-v2.pdf');
    $this->actingAs($this->author)->get($authorView->json('pending_file'))->assertOk()->assertDownload('manual-v2.pdf');

    // Once approved, the new file becomes the published one and the old one is kept
    $v2->update(['status' => DocumentVersionStatus::Approved]);
    $v1->update(['status' => DocumentVersionStatus::Obsolete]);
    $document = $document->fresh();
    expect($document->publishedFile()->file_name)->toBe('manual-v2.pdf')
        ->and($document->fileFor($v1)->file_name)->toBe('manual.pdf');
});

test('a revision without a new file keeps the previous file', function () {
    $this->actingAs($this->author)->post(route('document-version.store', $this->document), ['revision_reason' => 'Yalnız metin'])
        ->assertSessionHasNoErrors();
    $v2 = $this->document->versions()->latest('version')->first();
    expect($this->document->fresh()->fileFor($v2)->file_name)->toBe('manual.pdf');
});

test('superseded revisions are kept for the retention years of their type', function () {
    $this->travelTo(now()->subYears(3));
    $this->documentType->update(['retention_years' => 2]);
    $this->actingAs($this->author)->post(route('document-version.store', $this->document), ['revision_reason' => 'Yeni'])->assertSessionHasNoErrors();
    $v2 = $this->document->versions()->latest('version')->first();
    $v2->update(['status' => DocumentVersionStatus::PendingApproval]);
    $approver = User::factory()->create();
    DocumentTypeAuthority::create(['document_type_id' => $this->documentType->id, 'user_id' => $approver->id, 'role' => DocumentAuthorityRole::Approver, 'granted_by' => $this->author->id]);
    $this->actingAs($approver)->post(route('document-version.approve', $v2))->assertSessionHasNoErrors();
    $this->travelBack();

    $v1 = $this->document->versions()->where('version', 1)->sole();
    expect($v1->status)->toBe(DocumentVersionStatus::Obsolete)
        ->and($v1->obsoleted_at)->not->toBeNull()
        ->and($v1->retentionUntil()->isPast())->toBeTrue();

    $this->actingAs($this->author)->get(route('document-retention.index'))
        ->assertInertia(fn ($p) => $p->component('Modules/Document/Setting/RetentionPage')
            ->where('expiredCount', 1)->where('rows.0.version', 1)->where('rows.0.expired', true));
});

<?php

use App\Enums\Document\DocumentActivityAction;
use App\Enums\Document\DocumentAuthorityRole;
use App\Models\Department;
use App\Models\Document\DistributionPoint;
use App\Models\Document\Document;
use App\Models\Document\DocumentAccess;
use App\Models\Document\DocumentActivityLog;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->creator = User::factory()->create();
    $this->type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
    $this->department = Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main']);
    $this->document = Document::create([
        'code' => 'PR-001', 'name' => 'Gizli prosedür', 'creator_id' => $this->creator->id, 'publishing_status' => 'published',
        'department_id' => $this->department->id, 'document_type_id' => $this->type->id,
    ]);
    $this->v1 = $this->document->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->creator->id]);
    $this->document->attachVersionFile(UploadedFile::fake()->createWithContent('prosedur.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n"), $this->v1);
    $this->point = DistributionPoint::create(['name' => 'Depo', 'department_id' => $this->department->id]);
    $this->document->distributionPoints()->sync([$this->point->id]);
});

/** A person with the module permissions; options add a type authority and a distribution point membership */
function fileAccessUser(object $test, ?DocumentAuthorityRole $role = null, bool $inPoint = false): User
{
    $user = User::factory()->create();
    $user->givePermissionTo(['document.view', 'document.update']);
    if ($role) {
        DocumentTypeAuthority::create(['document_type_id' => $test->type->id, 'user_id' => $user->id, 'role' => $role]);
    }
    if ($inPoint) {
        $user->distributionPoints()->attach($test->point->id);
    }

    return $user;
}

function accessTrail(object $test, DocumentActivityAction $action)
{
    return DocumentActivityLog::where('document_id', $test->document->id)->where('action', $action->value);
}

test('a person who may see the document downloads its file, and the download is written to the trail', function () {
    $member = fileAccessUser($this, inPoint: true);

    $response = $this->actingAs($member)->get(route('document.file', $this->document))->assertOk();
    expect($response->headers->get('content-disposition'))->toContain('prosedur.pdf');

    $log = accessTrail($this, DocumentActivityAction::Downloaded)->first();
    expect($log->user_id)->toBe($member->id)->and($log->document_version_id)->toBe($this->v1->id)->and($log->meta['file'])->toBe('prosedur.pdf');
});

test('a person who may not see the document is refused its file and nothing is written', function () {
    $stranger = fileAccessUser($this);

    $this->actingAs($stranger)->get(route('document.file', $this->document))->assertForbidden();
    expect(accessTrail($this, DocumentActivityAction::Downloaded)->count())->toBe(0);
});

test('viewing a file in the browser is written as a view, a print fetch is not written', function () {
    $member = fileAccessUser($this, inPoint: true);

    $this->actingAs($member)->get(route('document.file', [$this->document, 'mode' => 'view']))->assertOk();
    $this->actingAs($member)->get(route('document.file', [$this->document, 'mode' => 'print']))->assertOk();

    expect(accessTrail($this, DocumentActivityAction::Viewed)->count())->toBe(1)->and(accessTrail($this, DocumentActivityAction::Downloaded)->count())->toBe(0);
});

test('the file of a revision still waiting for a decision goes only to the people who work on it', function () {
    $draft = $this->document->versions()->create(['version' => 2, 'status' => 'draft', 'revised_by' => $this->creator->id]);
    $this->document->attachVersionFile(UploadedFile::fake()->create('taslak.pdf', 20, 'application/pdf'), $draft);
    $member = fileAccessUser($this, inPoint: true);
    $author = fileAccessUser($this, DocumentAuthorityRole::Author);

    $this->actingAs($member)->get(route('document.file', [$this->document, 'version' => $draft->id]))->assertForbidden();
    $this->actingAs($author)->get(route('document.file', [$this->document, 'version' => $draft->id]))->assertOk();
});

test('the document screen offers guarded file links and no link to the storage', function () {
    $member = fileAccessUser($this, inPoint: true);

    $payload = $this->actingAs($member)->getJson(route('document.show', $this->document))->assertOk()->json();

    expect($payload['file'])->toBe('/document/'.$this->document->id.'/file')
        ->and($payload['file'])->not->toContain('signature')
        ->and($payload['file_info'])->toMatchArray(['name' => 'prosedur.pdf', 'printable' => true])
        ->and(collect($payload['revisions'])->pluck('file')->filter()->implode(' '))->not->toContain('media-file');
});

test('the list of documents to replace a document names only documents the person may see', function () {
    $hidden = Document::create([
        'code' => 'PR-002', 'name' => 'Başkasının dökümanı', 'creator_id' => $this->admin->id, 'publishing_status' => 'published',
        'department_id' => $this->department->id, 'document_type_id' => $this->type->id,
    ]);
    $member = fileAccessUser($this, inPoint: true);

    $others = collect($this->actingAs($member)->getJson(route('document.show', $this->document))->json('other_documents'))->pluck('id');
    expect($others)->not->toContain($hidden->id);

    $adminsList = collect($this->actingAs($this->admin)->getJson(route('document.show', $this->document))->json('other_documents'))->pluck('id');
    expect($adminsList)->toContain($hidden->id);
});

test('opening the document screen again within minutes is written to the trail once', function () {
    $member = fileAccessUser($this, inPoint: true);

    $this->actingAs($member)->getJson(route('document.show', $this->document))->assertOk();
    $this->actingAs($member)->getJson(route('document.show', $this->document))->assertOk();
    expect(accessTrail($this, DocumentActivityAction::Viewed)->count())->toBe(1);

    $this->travel(11)->minutes();
    $this->actingAs($member)->getJson(route('document.show', $this->document))->assertOk();
    expect(accessTrail($this, DocumentActivityAction::Viewed)->count())->toBe(2);
});

test('a person named for the document sees it without any authority or point', function () {
    $named = fileAccessUser($this);
    expect($named->can('view', $this->document))->toBeFalse();

    DocumentAccess::create(['document_id' => $this->document->id, 'user_id' => $named->id, 'can_edit' => false]);

    expect($named->can('view', $this->document))->toBeTrue()
        ->and(Document::visibleTo($named)->pluck('id'))->toContain($this->document->id)
        ->and($named->can('updateDetails', $this->document))->toBeFalse();
    $this->actingAs($named)->get(route('document.file', $this->document))->assertOk();
});

test('a person named as editor edits the details and sends a revision, a person named only to see does not', function () {
    $editor = fileAccessUser($this);
    $viewer = fileAccessUser($this);
    DocumentAccess::create(['document_id' => $this->document->id, 'user_id' => $editor->id, 'can_edit' => true]);
    DocumentAccess::create(['document_id' => $this->document->id, 'user_id' => $viewer->id, 'can_edit' => false]);

    expect($editor->can('updateDetails', $this->document))->toBeTrue()
        ->and($editor->can('submitNewVersion', $this->document))->toBeTrue()
        ->and($viewer->can('updateDetails', $this->document))->toBeFalse()
        ->and($viewer->can('submitNewVersion', $this->document))->toBeFalse();

    $this->actingAs($editor)->put(route('document.update', $this->document), ['name' => 'Yeni ad', 'department_id' => $this->department->id])->assertRedirect();
    expect($this->document->fresh()->name)->toBe('Yeni ad');
    $this->actingAs($viewer)->put(route('document.update', $this->document), ['name' => 'X', 'department_id' => $this->department->id])->assertForbidden();
});

test('a closed document is seen by its maker, the people named, the people working on its type and administrators only', function () {
    $this->document->update(['access_restricted' => true]);
    $viewerRole = fileAccessUser($this, DocumentAuthorityRole::Viewer);
    $member = fileAccessUser($this, inPoint: true);
    $reviewer = fileAccessUser($this, DocumentAuthorityRole::Reviewer);
    $named = fileAccessUser($this);
    DocumentAccess::create(['document_id' => $this->document->id, 'user_id' => $named->id, 'can_edit' => false]);

    expect($viewerRole->can('view', $this->document))->toBeFalse()
        ->and($member->can('view', $this->document))->toBeFalse()
        ->and($reviewer->can('view', $this->document))->toBeTrue()
        ->and($named->can('view', $this->document))->toBeTrue()
        ->and($this->creator->can('view', $this->document))->toBeTrue()
        ->and($this->admin->can('view', $this->document))->toBeTrue();

    $visibleIds = fn (User $user) => Document::visibleTo($user)->pluck('id')->all();
    expect($visibleIds($viewerRole))->not->toContain($this->document->id)
        ->and($visibleIds($member))->not->toContain($this->document->id)
        ->and($visibleIds($reviewer))->toContain($this->document->id)
        ->and($visibleIds($named))->toContain($this->document->id);

    $this->actingAs($member)->get(route('document.file', $this->document))->assertForbidden();
});

test('the creator names people for the document and takes the access back, and both are written to the trail', function () {
    $person = fileAccessUser($this);

    $response = $this->actingAs($this->creator)->postJson(route('document-access.store', $this->document), ['user_id' => $person->id, 'can_edit' => true])->assertOk();
    expect(collect($response->json('people'))->pluck('id'))->toContain($person->id)
        ->and($person->can('updateDetails', $this->document))->toBeTrue()
        ->and(accessTrail($this, DocumentActivityAction::AccessGranted)->first()->meta)->toMatchArray(['person_id' => $person->id, 'can_edit' => true]);

    // Giving the same person another level replaces the first
    $this->actingAs($this->creator)->postJson(route('document-access.store', $this->document), ['user_id' => $person->id, 'can_edit' => false])->assertOk();
    expect(DocumentAccess::where('document_id', $this->document->id)->count())->toBe(1)
        ->and($person->fresh()->can('updateDetails', $this->document))->toBeFalse();

    $access = DocumentAccess::first();
    $this->actingAs($this->creator)->deleteJson(route('document-access.destroy', $access))->assertOk();
    expect(DocumentAccess::count())->toBe(0)->and(accessTrail($this, DocumentActivityAction::AccessRevoked)->count())->toBe(1);
});

test('closing a document and opening it again is written to the trail', function () {
    $this->actingAs($this->creator)->putJson(route('document-access.restrict', $this->document), ['restricted' => true])->assertOk()->assertJsonPath('restricted', true);
    expect($this->document->fresh()->access_restricted)->toBeTrue();

    // The same state again writes nothing more
    $this->actingAs($this->creator)->putJson(route('document-access.restrict', $this->document), ['restricted' => true])->assertOk();
    $this->actingAs($this->creator)->putJson(route('document-access.restrict', $this->document), ['restricted' => false])->assertOk();

    expect(accessTrail($this, DocumentActivityAction::AccessRestrictionChanged)->count())->toBe(2);
});

test('only the maker, an approver of the type or an administrator manages access', function () {
    $person = fileAccessUser($this);
    $author = fileAccessUser($this, DocumentAuthorityRole::Author);
    $approver = fileAccessUser($this, DocumentAuthorityRole::Approver);

    $this->actingAs($author)->postJson(route('document-access.store', $this->document), ['user_id' => $person->id, 'can_edit' => false])->assertForbidden();
    $this->actingAs($author)->putJson(route('document-access.restrict', $this->document), ['restricted' => true])->assertForbidden();
    $this->actingAs($approver)->postJson(route('document-access.store', $this->document), ['user_id' => $person->id, 'can_edit' => false])->assertOk();
    $this->actingAs($this->admin)->putJson(route('document-access.restrict', $this->document), ['restricted' => true])->assertOk();
});

test('the access list says who can see the document, why and who may edit', function () {
    $member = fileAccessUser($this, inPoint: true);
    $author = fileAccessUser($this, DocumentAuthorityRole::Author);
    $named = fileAccessUser($this);
    DocumentAccess::create(['document_id' => $this->document->id, 'user_id' => $named->id, 'can_edit' => true]);

    $people = collect($this->actingAs($this->creator)->getJson(route('document-access.index', $this->document))->assertOk()->json('people'))->keyBy('id');

    expect($people[$this->creator->id]['reasons'])->toContain('Oluşturan')
        ->and($people[$this->admin->id]['reasons'])->toContain('Yönetici rolü')
        ->and($people[$member->id]['reasons'])->toBe(['Dağıtım noktası: Depo'])
        ->and($people[$member->id]['can_edit'])->toBeFalse()
        ->and($people[$author->id]['reasons'])->toBe(['Tür yetkisi: Yazar'])
        ->and($people[$author->id]['can_edit'])->toBeTrue()
        ->and($people[$named->id]['named'])->toBeTrue()->and($people[$named->id]['can_edit'])->toBeTrue();

    // Closing the document takes the point's members off the list
    $this->document->update(['access_restricted' => true]);
    $closed = collect($this->actingAs($this->creator)->getJson(route('document-access.index', $this->document))->json('people'))->pluck('id');
    expect($closed)->not->toContain($member->id)->and($closed)->toContain($named->id);
});

test('a person who only reads the document does not see who else has access', function () {
    $member = fileAccessUser($this, inPoint: true);

    $this->actingAs($member)->getJson(route('document-access.index', $this->document))->assertForbidden();
    expect($this->actingAs($member)->getJson(route('document.show', $this->document))->json('permissions'))
        ->toMatchArray(['canViewAccess' => false, 'canManageAccess' => false]);
});

test('the read acknowledgment of a closed document is asked of the people who may read it only', function () {
    $this->document->update(['access_restricted' => true]);
    $member = fileAccessUser($this, inPoint: true);
    $viewerRole = fileAccessUser($this, DocumentAuthorityRole::Viewer);
    $named = fileAccessUser($this);
    DocumentAccess::create(['document_id' => $this->document->id, 'user_id' => $named->id, 'can_edit' => false]);
    $v2 = $this->document->versions()->create(['version' => 2, 'status' => 'pending_approval', 'revised_by' => $this->creator->id]);
    $approver = fileAccessUser($this, DocumentAuthorityRole::Approver);

    $this->actingAs($approver)->post(route('document-version.approve', $v2))->assertRedirect();

    $asked = $v2->readAcknowledgments()->pluck('user_id');
    expect($asked)->toContain($named->id)->toContain($approver->id)
        ->and($asked)->not->toContain($member->id)->and($asked)->not->toContain($viewerRole->id);
});

test('the print screen needs the revision in force and a file the browser can lay out', function () {
    $member = fileAccessUser($this, inPoint: true);

    $this->actingAs($member)->get(route('document.print', $this->document))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Modules/Document/PrintPage')
            ->where('kind', 'pdf')->where('printedBy', $member->name)->where('document.code', 'PR-001')->where('document.version', 1));

    $this->actingAs($this->admin)->get(route('document.print', $this->document))->assertOk();
});

test('a file type the print screen cannot show is refused with a hint to download it', function () {
    $document = Document::create([
        'code' => 'PR-003', 'name' => 'Word dosyası', 'creator_id' => $this->creator->id, 'publishing_status' => 'published',
        'department_id' => $this->department->id, 'document_type_id' => $this->type->id,
    ]);
    $version = $document->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->creator->id]);
    $document->attachVersionFile(UploadedFile::fake()->create('belge.docx', 10, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'), $version);

    $this->actingAs($this->creator)->get(route('document.print', $document))->assertStatus(422);
    expect($this->actingAs($this->creator)->getJson(route('document.show', $document))->json('permissions.canPrint'))->toBeFalse();
});

test('a document that is cancelled or has no revision in force is not printed, even by an administrator', function () {
    $this->document->update(['cancelled_at' => now()]);
    $this->actingAs($this->admin)->get(route('document.print', $this->document))->assertForbidden();
    $this->actingAs($this->admin)->postJson(route('document.print-log', $this->document))->assertForbidden();

    $draftOnly = Document::create([
        'code' => 'PR-004', 'name' => 'Taslak', 'creator_id' => $this->creator->id, 'publishing_status' => 'draft',
        'department_id' => $this->department->id, 'document_type_id' => $this->type->id,
    ]);
    $draftOnly->versions()->create(['version' => 1, 'status' => 'draft', 'revised_by' => $this->creator->id]);
    $this->actingAs($this->admin)->get(route('document.print', $draftOnly))->assertForbidden();
});

test('a print is written to the trail when the browser reports it', function () {
    $member = fileAccessUser($this, inPoint: true);

    $this->actingAs($member)->postJson(route('document.print-log', $this->document))->assertNoContent();

    $log = accessTrail($this, DocumentActivityAction::Printed)->first();
    expect($log->user_id)->toBe($member->id)->and($log->document_version_id)->toBe($this->v1->id);
});

test('the actions page can be narrowed to one kind of action and keeps the document visibility rule', function () {
    $member = fileAccessUser($this, inPoint: true);
    $member->givePermissionTo('document-action.view');
    DocumentActivityLog::record($this->document, DocumentActivityAction::Downloaded, $member, $this->v1);
    DocumentActivityLog::record($this->document, DocumentActivityAction::Printed, $member, $this->v1);

    $this->actingAs($member)->get(route('document-action.index', ['action' => 'printed']))->assertOk()
        ->assertInertia(fn ($page) => $page->has('tableData.data', 1)->where('tableData.data.0.action', 'printed'));
});

test('the retention list leaves out closed documents the person may not see', function () {
    $this->type->update(['retention_years' => 1]);
    $this->v1->update(['status' => 'obsolete', 'obsoleted_at' => now()->subYears(3)]);
    $this->document->update(['access_restricted' => true]);
    $outsider = fileAccessUser($this, DocumentAuthorityRole::Viewer);

    $this->actingAs($outsider)->get(route('document-retention.index'))->assertInertia(fn ($p) => $p->has('rows', 0));
    $this->actingAs($this->creator)->get(route('document-retention.index'))->assertInertia(fn ($p) => $p->has('rows', 1));
    $this->actingAs($this->admin)->get(route('document-retention.index'))->assertInertia(fn ($p) => $p->has('rows', 1));
});

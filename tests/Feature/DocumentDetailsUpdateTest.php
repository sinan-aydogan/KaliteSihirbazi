<?php

use App\Enums\Document\DocumentAuthorityRole;
use App\Models\Department;
use App\Models\Document\DistributionPoint;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
    $this->department = Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main']);
    $this->other = Department::create(['code' => 'UR', 'name' => 'Üretim', 'type' => 'main']);
    $this->document = Document::create([
        'code' => 'PR-001', 'name' => 'Eski ad', 'creator_id' => $this->admin->id, 'publishing_status' => 'published',
        'department_id' => $this->department->id, 'document_type_id' => $this->type->id,
    ]);
    $this->document->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->admin->id]);
    $this->points = collect(['Depo', 'Laboratuvar'])->map(fn ($name) => DistributionPoint::create(['name' => $name, 'department_id' => $this->department->id]));
});

test('the edit form is filled with the document\'s distribution points', function () {
    $this->document->distributionPoints()->sync([$this->points[0]->id]);

    $this->actingAs($this->admin)->getJson(route('document.edit', $this->document))
        ->assertOk()->assertJsonPath('distribution_points', [$this->points[0]->id])->assertJsonPath('name', 'Eski ad');
});

test('editing a published document saves its details and distribution points, and leaves its code, type and approval alone', function () {
    $this->actingAs($this->admin)->put(route('document.update', $this->document), [
        'name' => 'Yeni ad', 'department_id' => $this->other->id, 'description' => 'Açıklama',
        'distribution_points' => [$this->points[0]->id, $this->points[1]->id],
        'code' => 'HACK-1', 'document_type_id' => 999, 'publishing_status' => 'draft',
    ])->assertRedirect();

    $document = $this->document->fresh();
    expect($document->name)->toBe('Yeni ad')->and($document->department_id)->toBe($this->other->id)->and($document->description)->toBe('Açıklama')
        ->and($document->code)->toBe('PR-001')->and($document->document_type_id)->toBe($this->type->id)->and($document->publishing_status)->toBe('published')
        ->and($document->distributionPoints()->count())->toBe(2)
        ->and($document->versions()->first()->status->value)->toBe('approved');

    $this->actingAs($this->admin)->put(route('document.update', $document), ['name' => 'Yeni ad', 'department_id' => $this->other->id, 'distribution_points' => []])->assertRedirect();
    expect($document->distributionPoints()->count())->toBe(0);
});

test('a person without author authority for the type cannot edit the document', function () {
    $user = User::factory()->create();
    $user->givePermissionTo(['document.view', 'document.update']);
    DocumentTypeAuthority::create(['document_type_id' => $this->type->id, 'user_id' => $user->id, 'role' => DocumentAuthorityRole::Viewer]);

    $this->actingAs($user)->put(route('document.update', $this->document), ['name' => 'X', 'department_id' => $this->department->id])->assertForbidden();
    expect($this->document->fresh()->name)->toBe('Eski ad');
});

test('the name and department are required', function () {
    $this->actingAs($this->admin)->put(route('document.update', $this->document), ['name' => ''])->assertSessionHasErrors(['name', 'department_id']);
});

test('a file sent with the edit form becomes a new draft revision and does not replace the approved one', function () {
    $file = UploadedFile::fake()->create('rev.pdf', 50, 'application/pdf');

    $this->actingAs($this->admin)->put(route('document.update', $this->document), [
        'name' => 'Eski ad', 'department_id' => $this->department->id, 'file' => $file,
    ])->assertRedirect();

    $versions = $this->document->versions()->orderBy('version')->get();
    expect($versions)->toHaveCount(2)
        ->and($versions[0]->status->value)->toBe('approved')
        ->and($versions[1]->status->value)->toBe('draft')
        ->and($versions[1]->version)->toBe(2);
});

test('a file cannot start a revision while another one is still open', function () {
    $this->document->versions()->create(['version' => 2, 'status' => 'in_review', 'revised_by' => $this->admin->id]);

    $this->actingAs($this->admin)->put(route('document.update', $this->document), [
        'name' => 'Yeni ad', 'department_id' => $this->department->id,
        'file' => UploadedFile::fake()->create('rev.pdf', 50, 'application/pdf'),
    ])->assertRedirect();

    expect($this->document->versions()->count())->toBe(2)->and(session('message.type'))->toBe('danger')
        ->and($this->document->fresh()->name)->toBe('Yeni ad');
});

test('an administrator is offered only the workflow step the version is waiting for', function () {
    $document = $this->document;
    $version = $document->versions()->first();
    $abilities = fn () => collect(['submitForReview', 'review', 'approve', 'reject'])
        ->filter(fn ($ability) => $this->admin->can($ability, $version->fresh()))->values()->all();

    $version->update(['status' => 'draft']);
    expect($abilities())->toBe(['submitForReview']);

    $version->update(['status' => 'in_review']);
    expect($abilities())->toBe(['review', 'reject']);

    $version->update(['status' => 'pending_approval']);
    expect($abilities())->toBe(['approve', 'reject']);

    $version->update(['status' => 'approved']);
    expect($abilities())->toBe([]);
});

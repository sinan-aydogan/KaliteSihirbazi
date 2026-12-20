<?php

use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentType;
use App\Models\User;
use Database\Seeders\PermissionSeeder;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
});

function criteriaPayload(array $override = []): array
{
    return array_merge([
        'name' => 'SOP kalitesi',
        'description' => 'Deneme',
        'document_type_id' => null,
        'pass_score' => 80,
        'is_active' => true,
        'criteria' => [
            ['name' => 'Amaç', 'description' => 'Amaç açık mı?', 'weight' => 5, 'is_mandatory' => true, 'min_score' => 60],
            ['name' => 'Dil', 'description' => null, 'weight' => 2, 'is_mandatory' => false, 'min_score' => 0],
        ],
    ], $override);
}

it('lists, creates, updates and deletes a criteria set', function () {
    $this->actingAs($this->admin)->post(route('document-criteria.store'), criteriaPayload())->assertRedirect();

    $set = DocumentCriteriaSet::with('criteria')->firstOrFail();
    expect($set->criteria)->toHaveCount(2)->and($set->criteria[0]->name)->toBe('Amaç')->and($set->created_by)->toBe($this->admin->id);

    $this->actingAs($this->admin)->get(route('document-criteria.index'))
        ->assertInertia(fn ($page) => $page->component('Modules/Document/Setting/CriteriaPage')->has('sets', 1)->where('sets.0.criteria.1.name', 'Dil'));

    $payload = criteriaPayload(['name' => 'Yeni ad', 'criteria' => [['id' => $set->criteria[0]->id, 'name' => 'Amaç ve kapsam', 'weight' => 8, 'is_mandatory' => true, 'min_score' => 70]]]);
    $this->actingAs($this->admin)->put(route('document-criteria.update', $set), $payload)->assertRedirect();

    $set->refresh()->load('criteria');
    expect($set->name)->toBe('Yeni ad')->and($set->criteria)->toHaveCount(1)->and($set->criteria[0]->weight)->toBe(8)->and($set->version)->toBeGreaterThan(1);

    $this->actingAs($this->admin)->delete(route('document-criteria.destroy', $set))->assertRedirect();
    expect(DocumentCriteriaSet::count())->toBe(0);
});

it('validates the set and its criteria', function () {
    $this->actingAs($this->admin)->post(route('document-criteria.store'), criteriaPayload(['criteria' => []]))->assertSessionHasErrors('criteria');
    $this->actingAs($this->admin)->post(route('document-criteria.store'), criteriaPayload(['pass_score' => 0]))->assertSessionHasErrors('pass_score');
    $this->actingAs($this->admin)->post(route('document-criteria.store'), criteriaPayload(['criteria' => [['name' => 'x', 'weight' => 11, 'min_score' => 60]]]))->assertSessionHasErrors('criteria.0.weight');

    $tooMany = array_fill(0, DocumentCriteriaSet::MAX_CRITERIA + 1, ['name' => 'k', 'weight' => 1, 'min_score' => 0]);
    $this->actingAs($this->admin)->post(route('document-criteria.store'), criteriaPayload(['criteria' => $tooMany]))->assertSessionHasErrors('criteria');
    expect(DocumentCriteriaSet::count())->toBe(0);
});

it('adds the ready-made example set', function () {
    $this->actingAs($this->admin)->post(route('document-criteria.template', 'procedure'))->assertRedirect();

    $set = DocumentCriteriaSet::with('criteria')->firstOrFail();
    expect($set->criteria->count())->toBeGreaterThanOrEqual(5)->and($set->criteria->count())->toBeLessThanOrEqual(DocumentCriteriaSet::MAX_CRITERIA)
        ->and($set->criteria->where('is_mandatory', true))->not->toBeEmpty();

    $this->actingAs($this->admin)->post(route('document-criteria.template', 'nope'))->assertNotFound();
});

it('refuses to delete a set an approval rule uses', function () {
    $set = DocumentCriteriaSet::create(['name' => 'Kullanımda']);
    DocumentApprovalRule::create(['name' => 'Kural', 'document_criteria_set_id' => $set->id]);

    $this->actingAs($this->admin)->delete(route('document-criteria.destroy', $set))->assertRedirect();

    expect(DocumentCriteriaSet::count())->toBe(1);
});

it('is closed to users without the permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('document-criteria.index'))->assertForbidden();
    $this->actingAs($user)->post(route('document-criteria.store'), criteriaPayload())->assertForbidden();
    $user->givePermissionTo('document-criteria.view');
    $this->actingAs($user)->get(route('document-criteria.index'))->assertOk();
    $this->actingAs($user)->post(route('document-criteria.store'), criteriaPayload())->assertForbidden();
});

it('scopes a set to one document type', function () {
    $type = DocumentType::create(['code' => 'PRO', 'name' => 'Prosedür']);
    $this->actingAs($this->admin)->post(route('document-criteria.store'), criteriaPayload(['document_type_id' => $type->id]))->assertRedirect();

    expect(DocumentCriteriaSet::first()->document_type_id)->toBe($type->id);
});

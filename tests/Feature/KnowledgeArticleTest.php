<?php

use App\Models\Knowledge\KnowledgeArticle;
use App\Models\User;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->worker = User::factory()->create();
    $this->worker->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->manager = User::factory()->create();
    $this->manager->assignRole('Kalite Yöneticisi');
});

test('an employee proposes knowledge, a manager publishes it and everyone then reads it', function () {
    $this->actingAs($this->worker)->post(route('knowledge.store'), [
        'title' => 'Kalıp ısıtmadan basılan ilk parçalar çapaklı', 'category' => 'know_how', 'summary' => 'Kalıp 180°C olmadan baskı başlamamalı', 'status' => 'published',
    ])->assertRedirect();

    $article = KnowledgeArticle::firstOrFail();
    expect($article->status)->toBe('draft')->and($article->author_id)->toBe($this->worker->id);

    $reader = User::factory()->create();
    $reader->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->actingAs($reader)->get(route('knowledge.index'))->assertInertia(fn (AssertableInertia $p) => $p->has('tableData.data', 0));

    $this->actingAs($this->manager)->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.counts.knowledge', 1));
    $this->put(route('knowledge.update', $article->id), [
        'title' => $article->title, 'category' => 'know_how', 'summary' => 'Kalıp 180°C olmadan baskı başlamamalı', 'status' => 'published',
    ])->assertRedirect();

    $article->refresh();
    expect($article->published_at)->not->toBeNull()->and($article->owner_id)->toBe($this->manager->id)->and($article->review_date)->not->toBeNull();
    $this->actingAs($reader)->get(route('knowledge.index'))->assertInertia(fn (AssertableInertia $p) => $p->has('tableData.data', 1));
});

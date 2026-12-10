<?php

use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->user = User::factory()->create();
    $this->document = Document::create([
        'code' => 'D1', 'name' => 'D1', 'creator_id' => $this->user->id, 'publishing_status' => 'draft',
        'department_id' => Department::create(['code' => 'QA', 'name' => 'Q', 'type' => 'main'])->id,
        'document_type_id' => DocumentType::create(['code' => 'P', 'name' => 'P'])->id,
    ]);
});

test('an uploaded file needs both a signed link and a signed-in user', function () {
    $media = $this->document->addMediaFromString('gizli')->usingFileName('iş talimatı (2).txt')->toMediaCollection('document');
    $url = $media->getUrl();
    expect($media->disk)->toBe('private_media')->and($url)->not->toContain('/storage/');

    $this->get($url)->assertRedirect(route('login'));
    $this->actingAs($this->user)->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->get(strtok($url, '?'))->assertForbidden();
    // The link of one file does not open another
    $other = $this->document->addMediaFromString('x')->usingFileName('x.txt')->toMediaCollection('document');
    $this->get(str_replace("/media-file/{$media->id}/", "/media-file/{$other->id}/", $url))->assertForbidden();
    $this->travel(3)->days();
    $this->get($url)->assertForbidden();
});

test('files that could run scripts are downloaded, not shown', function () {
    $media = $this->document->addMediaFromString('<html><script>1</script></html>')->usingFileName('a.html')->toMediaCollection('document');
    $this->actingAs($this->user)->get($media->getUrl())->assertOk()->assertDownload('a.html')->assertHeader('Content-Type', 'application/octet-stream');
});

test('the logo stays public for the login page', function () {
    $setting = Setting::create(['code' => 'theme.light.logoImage', 'module' => 'global', 'type' => 'string', 'value' => '']);
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    expect($setting->addMediaFromString($png)->usingFileName('l.png')->toMediaCollection('theme.logo')->disk)->toBe('public');
});

test('the migration moves existing files and can be repeated', function () {
    $media = $this->document->addMediaFromString('eski')->usingFileName('eski.txt')->toMediaCollection('document', 'public');
    Storage::disk('public')->assertExists($media->id.'/eski.txt');

    $migration = require database_path('migrations/2026_12_12_170000_move_media_to_private_disk.php');
    $migration->up();
    $migration->up();

    expect($media->fresh()->disk)->toBe('private_media')->and($media->fresh()->conversions_disk)->toBe('private_media');
    Storage::disk('public')->assertMissing($media->id.'/eski.txt');
    $this->actingAs($this->user)->get($media->fresh()->getUrl())->assertOk();
});

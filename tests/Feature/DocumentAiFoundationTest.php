<?php

use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\User;
use App\Services\Document\Ai\DocxWriter;
use App\Services\Document\Ai\TextDiff;
use App\Services\Document\Ai\TextSections;
use App\Services\Document\Ai\VersionTextReader;
use Illuminate\Http\UploadedFile;

function aiDocument(): Document
{
    $creator = User::factory()->create();

    return Document::create([
        'code' => 'DOC-'.substr(uniqid(), -6), 'name' => 'Kalibrasyon Prosedürü', 'creator_id' => $creator->id, 'publishing_status' => 'draft',
        'department_id' => Department::create(['code' => 'QA-'.substr(uniqid(), -6), 'name' => 'Kalite', 'type' => 'main'])->id,
        'document_type_id' => DocumentType::create(['code' => 'PR-'.substr(uniqid(), -6), 'name' => 'Prosedür'])->id,
    ]);
}

test('the text of a revision is read from its own file, and each revision keeps its own', function () {
    $document = aiDocument();
    $first = $document->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $document->creator_id]);
    $second = $document->versions()->create(['version' => 2, 'status' => 'draft', 'revised_by' => $document->creator_id]);
    $document->attachVersionFile(UploadedFile::fake()->createWithContent('prosedur-v1.txt', "1. Amaç\nCihazlar yılda bir kalibre edilir."), $first);
    $document->attachVersionFile(UploadedFile::fake()->createWithContent('prosedur-v2.md', "1. Amaç\nCihazlar altı ayda bir kalibre edilir."), $second);
    $reader = app(VersionTextReader::class);

    expect($reader->read($document, $first))->toMatchArray(['state' => 'ready', 'file_name' => 'prosedur-v1.txt'])
        ->and($reader->read($document, $first)['text'])->toContain('yılda bir')
        ->and($reader->read($document, $second)['text'])->toContain('altı ayda bir');
});

test('a revision without a file or with an unreadable one says so instead of returning nothing', function () {
    $document = aiDocument();
    $empty = $document->versions()->create(['version' => 1, 'status' => 'draft', 'revised_by' => $document->creator_id]);
    $scan = $document->versions()->create(['version' => 2, 'status' => 'draft', 'revised_by' => $document->creator_id]);
    $document->attachVersionFile(UploadedFile::fake()->image('tarama.png'), $scan);
    $reader = app(VersionTextReader::class);

    expect($reader->read($document, $empty)['state'])->toBe('no_file')
        ->and($reader->read($document, $scan)['state'])->toBe('unreadable');
});

test('a docx file written from text reads back the same, headings and bullets included', function () {
    $document = aiDocument();
    $version = $document->versions()->create(['version' => 1, 'status' => 'draft', 'revised_by' => $document->creator_id]);
    $path = (new DocxWriter)->write("# 1. Amaç\nCihazların doğruluğunu sağlamak & izlemek.\n- Yıllık plan\n- Kayıtlar <form>", 'Kalibrasyon Prosedürü');
    $document->attachVersionFile(new UploadedFile($path, 'prosedur.docx', null, null, true), $version);

    $read = app(VersionTextReader::class)->read($document, $version);

    expect($read['state'])->toBe('ready')
        ->and($read['text'])->toContain('Kalibrasyon Prosedürü', '1. Amaç', 'doğruluğunu sağlamak & izlemek.', '• Yıllık plan', 'Kayıtlar <form>');
});

test('the difference between two revisions lists added, removed and rewritten paragraphs', function () {
    $diff = new TextDiff;
    $old = "1. Amaç\nCihazlar yılda bir kalibre edilir.\n2. Kapsam\nTüm üretim cihazları.\n3. Kayıtlar\nForm-12 tutulur.";
    $new = "1. Amaç\nCihazlar altı ayda bir kalibre edilir.\n2. Kapsam\nTüm üretim cihazları.\nÖlçüm aletleri de dahildir.\n3. Kayıtlar";

    $operations = $diff->compare($old, $new);
    $types = array_column($operations, 'type');

    expect($types)->toBe(['equal', 'changed', 'equal', 'equal', 'added', 'equal', 'removed'])
        ->and($operations[1])->toMatchArray(['old' => 'Cihazlar yılda bir kalibre edilir.', 'new' => 'Cihazlar altı ayda bir kalibre edilir.'])
        ->and($diff->counts($operations))->toBe(['added' => 1, 'removed' => 1, 'changed' => 1, 'unchanged' => 4]);

    $text = $diff->describe($operations);
    expect($text)->toContain('DEĞİŞTİ', 'yılda bir', 'altı ayda bir', 'EKLENDİ: Ölçüm aletleri de dahildir.', 'SİLİNDİ: Form-12 tutulur.', '(önceki paragraf: Tüm üretim cihazları.)')
        ->not->toContain('DEĞİŞTİ:\n  önce: Tüm üretim');
    expect($diff->counts($diff->compare($old, $old)))->toBe(['added' => 0, 'removed' => 0, 'changed' => 0, 'unchanged' => 6]);
});

test('a long text is cut into pieces that fit, at line breaks and preferably at headings', function () {
    $sections = new TextSections;
    $text = collect(range(1, 6))->map(fn ($n) => "{$n}. BÖLÜM BAŞLIĞI\n".str_repeat("Bu bölümün cümlesi {$n}. ", 12))->implode("\n");

    $pieces = $sections->split($text, 400);

    expect($pieces)->toHaveCount(count($pieces))->and(count($pieces))->toBeGreaterThan(2)
        ->and(collect($pieces)->every(fn ($piece) => mb_strlen($piece) <= 400))->toBeTrue()
        ->and(implode("\n", $pieces))->toBe(trim($text))
        ->and($sections->split('kısa', 400))->toBe(['kısa'])
        ->and($sections->split('', 400))->toBe([])
        ->and($sections->isHeading('3.2 Kayıtların tutulması'))->toBeTrue()
        ->and($sections->isHeading('Cihazlar yılda bir kalibre edilir.'))->toBeFalse();
});

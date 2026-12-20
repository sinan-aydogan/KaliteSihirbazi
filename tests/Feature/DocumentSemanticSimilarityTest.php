<?php

use App\Enums\Document\DocumentVersionStatus;
use App\Jobs\IndexDocumentVersionVectors;
use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentVersionVector;
use App\Models\User;
use App\Services\Ai\Rag\Embedder;
use App\Services\Document\Ai\SemanticDocumentFinder;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    config(['ai.documents.semantic_duplicate' => 0.8, 'ai.documents.semantic_related' => 0.65, 'ai.documents.semantic_index_budget' => 8]);

    $this->type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
    $this->department = Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main']);
    $this->provider = new AiProvider(['name' => 'Gömme', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);
    $this->agent = AiAgent::where('code', 'document-review-assistant')->firstOrFail();
    $this->embedCalls = 0;
});

/** A published document with the given text. */
function publishedDocument(string $code, string $text): Document
{
    $document = Document::create([
        'code' => $code, 'name' => "Doküman {$code}", 'creator_id' => User::factory()->create()->id, 'publishing_status' => 'published',
        'department_id' => test()->department->id, 'document_type_id' => test()->type->id,
    ]);
    $version = $document->versions()->create(['version' => 1, 'status' => DocumentVersionStatus::Approved, 'revised_by' => $document->creator_id]);
    $document->attachVersionFile(UploadedFile::fake()->createWithContent("{$code}.txt", $text), $version);

    return $document;
}

/** An embedding service whose "meaning" is the topic of a passage: calibration/leave/other. A paraphrase shares the topic, so it lands on the same vector. */
function fakeEmbedder(): void
{
    $topic = fn (string $t) => match (true) {
        str_contains(mb_strtolower($t), 'kalibr') || str_contains(mb_strtolower($t), 'ölçüm') => [1.0, 0.0, 0.0],
        str_contains(mb_strtolower($t), 'izin') => [0.0, 1.0, 0.0],
        default => [0.0, 0.0, 1.0],
    };

    test()->mock(Embedder::class, function ($mock) use ($topic) {
        $mock->shouldReceive('target')->andReturn(['provider' => test()->provider, 'model' => 'bge', 'key' => 'test:bge', 'builtin' => false]);
        $mock->shouldReceive('embed')->andReturnUsing(function ($provider, $model, array $texts) use ($topic) {
            test()->embedCalls++;

            return array_map($topic, $texts);
        });
    });
}

test('a paraphrase is found by meaning although it shares almost no wording', function () {
    fakeEmbedder();
    publishedDocument('PR-001', "Ölçüm cihazları yılda bir kez akredite laboratuvarda kalibre edilir.\n\nSertifikalar kalite biriminde saklanır.");
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;

    $found = app(SemanticDocumentFinder::class)->find($mine, 'Her alet senede bir defa dış firmaya gönderilip kalibrasyonu yaptırılır; belgeler arşivlenir.', $this->agent);

    expect($found)->toHaveCount(1)
        ->and($found[0])->toMatchArray(['code' => 'PR-001', 'method' => 'semantic', 'similarity' => 100])
        ->and($found[0]['pairs'][0]['theirs'])->toContain('kalibre');
});

test('a document on another subject is not reported', function () {
    fakeEmbedder();
    publishedDocument('PR-001', 'Ölçüm cihazları yılda bir kalibre edilir.');
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;

    expect(app(SemanticDocumentFinder::class)->find($mine, 'Yıllık izin talepleri üç gün önce yapılır.', $this->agent))->toBe([]);
});

test('the vectors of an approved version are kept, so a second review embeds only the new text', function () {
    fakeEmbedder();
    $other = publishedDocument('PR-001', 'Ölçüm cihazları yılda bir kalibre edilir.');
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;
    $finder = app(SemanticDocumentFinder::class);

    $finder->find($mine, 'Kalibrasyon yılda bir yapılır.', $this->agent);
    expect(DocumentVersionVector::count())->toBe(1)->and($this->embedCalls)->toBe(2); // the new text, then the other document

    $finder->find($mine, 'Kalibrasyon yılda bir yapılır.', $this->agent);
    expect($this->embedCalls)->toBe(3); // only the new text again
});

test('a review embeds only a few not-yet-indexed documents, the rest wait for the next', function () {
    config(['ai.documents.semantic_index_budget' => 2]);
    fakeEmbedder();
    foreach (range(1, 4) as $i) {
        publishedDocument("PR-10{$i}", 'Ölçüm cihazları kalibre edilir.');
    }
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;

    app(SemanticDocumentFinder::class)->find($mine, 'Kalibrasyon yapılır.', $this->agent);

    expect(DocumentVersionVector::distinct('document_version_id')->count())->toBe(2);
});

test('with no embedding service it steps aside for the word-overlap result', function () {
    $this->mock(Embedder::class, fn ($mock) => $mock->shouldReceive('target')->andReturn(null));
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;

    expect(app(SemanticDocumentFinder::class)->find($mine, 'Kalibrasyon yapılır.', $this->agent))->toBeNull();
});

test('a service that fails does not break the review', function () {
    $this->mock(Embedder::class, function ($mock) {
        $mock->shouldReceive('target')->andReturn(['provider' => test()->provider, 'model' => 'bge', 'key' => 'test:bge', 'builtin' => false]);
        $mock->shouldReceive('embed')->andThrow(new RuntimeException('down'));
    });
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;

    expect(app(SemanticDocumentFinder::class)->find($mine, 'Kalibrasyon yapılır.', $this->agent))->toBeNull();
});

test('an agent restricted to the organization does not send the text to an outside embedding service', function () {
    $outside = new AiProvider(['name' => 'Bulut', 'driver' => 'openai', 'base_url' => 'https://api.example.com']);
    $this->mock(Embedder::class, function ($mock) use ($outside) {
        $mock->shouldReceive('target')->andReturn(['provider' => $outside, 'model' => 'm', 'key' => 'x:m', 'builtin' => false]);
        $mock->shouldReceive('embed')->never();
    });
    $this->agent->local_only = true;
    $mine = publishedDocument('PR-002', 'x')->versions()->first()->document;

    expect(app(SemanticDocumentFinder::class)->find($mine, 'Kalibrasyon yapılır.', $this->agent))->toBeNull();
});

test('indexing a newly approved version stores its passages for later comparisons', function () {
    fakeEmbedder();
    $document = publishedDocument('PR-001', 'Ölçüm cihazları kalibre edilir.');
    $version = $document->versions()->first();
    $this->agent->update(['is_active' => true]);

    (new IndexDocumentVersionVectors($version->id))->handle(app(SemanticDocumentFinder::class));

    expect($version->vectors()->count())->toBe(1)->and($version->vectors()->first()->embedding_key)->toBe('test:bge');
});

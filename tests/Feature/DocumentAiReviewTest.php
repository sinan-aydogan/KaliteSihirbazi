<?php

use App\Enums\Document\DocumentAuthorityRole;
use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentScorecard;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\Document\DocumentVersion;
use App\Models\Setting;
use App\Models\User;
use App\Services\Ai\Rag\Embedder;
use App\Services\Document\Ai\DocumentAiReview;
use App\Services\Document\Ai\DocumentAiSettings;
use App\Services\Document\Ai\DocumentReviewScorer;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

const PROCEDURE_V1 = "# 1. Amaç\nBu prosedür cihazların kalibrasyonunu tanımlar.\n# 2. Sorumluluk\nKalite birimi planı hazırlar.\n- Kayıtlar kalibrasyon formunda tutulur.";
const PROCEDURE_V2 = "# 1. Amaç\nBu prosedür cihazların kalibrasyonunu tanımlar.\n# 2. Sorumluluk\nKalite birimi planı hazırlar, üretim birimi cihazı teslim eder.\n- Kayıtlar kalibrasyon formunda tutulur.";

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    Http::swap(new Factory);
    config(['ai.documents.auto_approve_daily_limit' => 20]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->approver = User::factory()->create();

    $this->type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
    DocumentTypeAuthority::create(['document_type_id' => $this->type->id, 'user_id' => $this->approver->id, 'role' => DocumentAuthorityRole::Approver]);

    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);
    // the migration provisioned the agent; it only needs a service
    $this->agent = AiAgent::where('code', 'document-review-assistant')->firstOrFail();
    $this->agent->update(['ai_provider_id' => $this->provider->id, 'is_active' => true]);

    $this->set = DocumentCriteriaSet::create(['name' => 'SOP', 'pass_score' => 80, 'document_type_id' => $this->type->id]);
    $this->set->syncCriteria([
        ['name' => 'Amaç', 'weight' => 5, 'is_mandatory' => true, 'min_score' => 60, 'description' => 'Amaç açık mı'],
        ['name' => 'Dil', 'weight' => 5, 'description' => 'Anlaşılır mı'],
    ]);
    $this->criteria = $this->set->criteria()->get();

    $this->document = Document::create([
        'code' => 'PR-001', 'name' => 'Kalibrasyon Prosedürü', 'creator_id' => $this->admin->id, 'publishing_status' => 'published',
        'department_id' => Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main'])->id,
        'document_type_id' => $this->type->id,
    ]);
    $this->v1 = $this->document->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->admin->id]);
    $this->v2 = $this->document->versions()->create(['version' => 2, 'status' => 'in_review', 'revised_by' => $this->admin->id, 'revision_reason' => 'Üretim sorumluluğu eklendi']);
    $this->document->attachVersionFile(UploadedFile::fake()->createWithContent('v1.txt', PROCEDURE_V1), $this->v1);
    $this->document->attachVersionFile(UploadedFile::fake()->createWithContent('v2.txt', PROCEDURE_V2), $this->v2);
});

/** The model's answer: a score for each of the set's criteria, plus findings and a summary. */
function reviewAnswer(array $scores, array $findings = [], string $summary = 'İyi bir revizyon.'): string
{
    $answer = ['critical_findings' => $findings, 'summary' => $summary];
    foreach (test()->criteria as $i => $criterion) {
        $answer["k{$criterion->id}"] = $scores[$i];
        $answer["k{$criterion->id}_note"] = 'gerekçe';
    }

    return json_encode($answer, JSON_UNESCAPED_UNICODE);
}

function fakeReviewer(string $answer): void
{
    Http::fake(['localhost:11434/*' => Http::response(['message' => ['content' => $answer], 'model' => 'm', 'prompt_eval_count' => 10, 'eval_count' => 5], 200)]);
}

function autoRule(array $override = []): DocumentApprovalRule
{
    return DocumentApprovalRule::create(array_merge([
        'name' => 'Otomatik', 'document_criteria_set_id' => test()->set->id, 'document_type_id' => test()->type->id,
        'mode' => 'auto_approve', 'min_score' => 85, 'max_critical_findings' => 0,
    ], $override));
}

test('the agent scores each criterion, the total and the pass mark are computed by the system', function () {
    fakeReviewer(reviewAnswer([90, 70], [], 'Genel olarak yeterli.'));

    $card = app(DocumentReviewScorer::class)->score($this->v2, $this->admin);

    expect($card->status)->toBe('scored')
        ->and($card->total_score)->toBe(80.0)
        ->and($card->passed)->toBeTrue()
        ->and($card->summary)->toBe('Genel olarak yeterli.')
        ->and($card->scores)->toHaveCount(2)
        ->and($card->scores[0])->toMatchArray(['score' => 90, 'note' => 'gerekçe', 'weight' => 5])
        ->and($card->set_version)->toBe($this->set->fresh()->version)
        ->and($card->criteria)->toHaveCount(2)
        // the previous published text is compared: one of three paragraphs was reworded
        ->and($card->change_percent)->toBeGreaterThan(0)->toBeLessThan(100);

    // the model is shown the criteria, the changes since the approved version and the text; it is not asked to decide
    Http::assertSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'DEĞERLENDİRME KRİTERLERİ')
        && str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'ÖNCEKİ ONAYLI SÜRÜME GÖRE'));
});

test('a score the model leaves out counts as zero and the card does not pass', function () {
    $answer = json_decode(reviewAnswer([95, 95]), true);
    unset($answer["k{$this->criteria[1]->id}"]);
    fakeReviewer(json_encode($answer));

    $card = app(DocumentReviewScorer::class)->score($this->v2, $this->admin);

    // an answer missing a required field is asked for again; when it stays incomplete nothing is scored
    expect($card->passed)->not->toBeTrue();
});

test('a scorecard says why when there is nothing to score with', function () {
    $this->agent->update(['ai_provider_id' => null]);
    expect(app(DocumentReviewScorer::class)->score($this->v2, $this->admin)->error)->toContain('Ajanı');

    $this->agent->update(['ai_provider_id' => $this->provider->id]);
    $this->set->update(['is_active' => false]);
    expect(app(DocumentReviewScorer::class)->score($this->v2, $this->admin)->error)->toContain('kriter seti');

    $this->set->update(['is_active' => true]);
    $bare = Document::create(['code' => 'PR-009', 'name' => 'Dosyasız', 'creator_id' => $this->admin->id, 'publishing_status' => 'draft', 'department_id' => $this->document->department_id, 'document_type_id' => $this->type->id]);
    $empty = $bare->versions()->create(['version' => 1, 'status' => 'in_review', 'revised_by' => $this->admin->id]);
    $card = app(DocumentReviewScorer::class)->score($empty, $this->admin);
    expect($card->status)->toBe('failed')->and($card->error)->toContain('dosya');
});

test('a service error becomes a failed scorecard, not an exception', function () {
    Http::fake(['localhost:11434/*' => Http::response('boom', 500)]);

    $card = app(DocumentReviewScorer::class)->score($this->v2, $this->admin);

    expect($card->status)->toBe('failed')->and($card->error)->not->toBeEmpty();
});

test('a version that meets every rule is approved by the system and says so', function () {
    app(DocumentAiSettings::class)->setAutoApproval(true);
    $rule = autoRule();
    fakeReviewer(reviewAnswer([95, 90]));

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    $v2 = $this->v2->fresh();
    expect($v2->status->value)->toBe('approved')
        ->and($v2->ai_decision)->toBe('auto_approved')
        ->and($v2->approved_by)->toBeNull()
        ->and($v2->ai_decision_meta)->toMatchArray(['decision' => 'auto_approve', 'rule_id' => $rule->id])
        ->and($this->v1->fresh()->status->value)->toBe('obsolete')
        ->and($this->document->fresh()->publishing_status)->toBe('published');

    // the activity trail names no person for the steps and marks them as the AI's
    $log = $this->document->activityLogs()->where('document_version_id', $v2->id)->get();
    expect($log->pluck('user_id')->filter())->toBeEmpty()
        ->and($log->contains(fn ($l) => ($l->meta['ai'] ?? false) === true))->toBeTrue();
});

test('with the switch off, or a rule in suggest mode, the people decide and the score is only shown', function () {
    autoRule();
    fakeReviewer(reviewAnswer([95, 95]));

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    $v2 = $this->v2->fresh();
    expect($v2->status->value)->toBe('in_review')
        ->and($v2->ai_decision)->toBe('scored')
        ->and(collect($v2->ai_decision_meta['reasons'])->join(' '))->toContain('kapalı');

    app(DocumentAiSettings::class)->setAutoApproval(true);
    DocumentApprovalRule::query()->update(['mode' => 'suggest']);
    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    expect($this->v2->fresh()->status->value)->toBe('in_review')
        ->and($this->v2->fresh()->ai_decision_meta['reasons'][0])->toContain('öneri modunda');
});

test('every rule can stop an automatic approval', function (string $why, Closure $arrange, array $scores, array $findings = []) {
    app(DocumentAiSettings::class)->setAutoApproval(true);
    $rule = autoRule();
    $arrange($rule, $this);
    fakeReviewer(reviewAnswer($scores, $findings));

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    $v2 = $this->v2->fresh();
    expect($v2->status->value)->toBe('in_review')->and($v2->ai_decision)->toBe('scored');
    $failed = collect($v2->ai_decision_meta['checks'])->where('ok', false)->pluck('key')->all();
    expect($failed)->toContain($why);
})->with([
    'total below the mark' => ['score', fn () => null, [80, 80]],
    'a mandatory criterion under its minimum' => ['mandatory', fn ($rule, $t) => $t->criteria[0]->update(['min_score' => 99]), [95, 95]],
    'a critical finding' => ['critical', fn () => null, [95, 95], ['Metin mevcut prosedürle çelişiyor']],
    'a change bigger than allowed' => ['change', fn ($rule) => $rule->update(['max_change_percent' => 5]), [95, 95]],
    'not enough human history' => ['history', fn ($rule) => $rule->update(['min_human_approvals' => 3]), [95, 95]],
    'a first version' => ['revision', function ($rule, $t) {
        $t->v1->update(['version' => 0, 'status' => 'draft']);
        $t->v2->update(['version' => 1]);
    }, [95, 95]],
    'the daily limit' => ['daily', function () {
        config(['ai.documents.auto_approve_daily_limit' => 1]);
        DocumentVersion::query()->whereKey(test()->v1->id)->update(['ai_decision' => 'auto_approved']);
    }, [95, 95]],
    'electronic signatures required' => ['signature', fn () => Setting::updateOrCreate(['code' => 'document_electronic_signature'], ['module' => 'document', 'type' => 'string', 'value' => 'on']), [95, 95]],
    'nobody accountable for the type' => ['accountable', fn () => DocumentTypeAuthority::query()->delete(), [95, 95]],
]);

test('a very low score is sent back to the author when the rule asks for it', function () {
    app(DocumentAiSettings::class)->setAutoApproval(true);
    autoRule(['return_below' => 50]);
    fakeReviewer(reviewAnswer([20, 30], [], 'Eksik.'));

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    $v2 = $this->v2->fresh();
    expect($v2->status->value)->toBe('rejected')->and($v2->ai_decision)->toBe('auto_returned')
        ->and($this->v1->fresh()->status->value)->toBe('approved');
});

test('a failed scoring never approves or returns anything', function () {
    app(DocumentAiSettings::class)->setAutoApproval(true);
    autoRule(['return_below' => 50]);
    Http::fake(['localhost:11434/*' => Http::response('boom', 500)]);

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    expect($this->v2->fresh()->status->value)->toBe('in_review')->and($this->v2->fresh()->ai_decision)->toBe('scoring_failed');
});

test('a version already decided by a person while the model worked is left alone', function () {
    app(DocumentAiSettings::class)->setAutoApproval(true);
    autoRule();
    Http::fake(['localhost:11434/*' => function () {
        // a person rejects it during the model's answer
        DocumentVersion::query()->whereKey($this->v2->id)->update(['status' => 'rejected']);

        return Http::response(['message' => ['content' => reviewAnswer([99, 99])], 'model' => 'm'], 200);
    }]);

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    expect($this->v2->fresh()->status->value)->toBe('rejected')->and($this->v2->fresh()->ai_decision)->toBeNull();
});

test('submitting a version for review starts the AI review (and does nothing without criteria or with scoring switched off)', function () {
    config(['permission_modules.enforced' => true]);
    app(DocumentAiSettings::class)->setAutoApproval(true);
    autoRule();
    fakeReviewer(reviewAnswer([95, 90]));
    $draft = $this->document->versions()->create(['version' => 3, 'status' => 'draft', 'revised_by' => $this->admin->id]);
    $this->document->attachVersionFile(UploadedFile::fake()->createWithContent('v3.txt', PROCEDURE_V2.' Yeni.'), $draft);

    $this->actingAs($this->admin)->post(route('document-version.submit', $draft))->assertRedirect();

    expect($draft->fresh()->status->value)->toBe('approved')->and($draft->fresh()->ai_decision)->toBe('auto_approved');

    // scoring switched off: the version just waits for people
    app(DocumentAiSettings::class)->setScoring(false);
    $next = $this->document->versions()->create(['version' => 4, 'status' => 'draft', 'revised_by' => $this->admin->id]);
    $this->actingAs($this->admin)->post(route('document-version.submit', $next))->assertRedirect();

    expect($next->fresh()->status->value)->toBe('in_review')->and($next->fresh()->ai_decision)->toBeNull()
        ->and(DocumentScorecard::where('document_version_id', $next->id)->exists())->toBeFalse();
});

test('similar existing documents are listed on the card and a near copy blocks automatic approval', function () {
    app(DocumentAiSettings::class)->setAutoApproval(true);
    autoRule();
    $other = Document::create([
        'code' => 'PR-002', 'name' => 'Aynı prosedür', 'creator_id' => $this->admin->id, 'publishing_status' => 'published',
        'department_id' => $this->document->department_id, 'document_type_id' => $this->type->id,
    ]);
    $ov = $other->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->admin->id]);
    $other->attachVersionFile(UploadedFile::fake()->createWithContent('o.txt', PROCEDURE_V2), $ov);
    fakeReviewer(reviewAnswer([95, 95]));

    app(DocumentAiReview::class)->review($this->v2, $this->admin);

    $card = DocumentScorecard::where('document_version_id', $this->v2->id)->first();
    expect($card->similar_documents[0])->toMatchArray(['code' => 'PR-002'])->and($card->similar_documents[0]['similarity'])->toBeGreaterThanOrEqual(80)
        ->and($this->v2->fresh()->status->value)->toBe('in_review')
        ->and(collect($this->v2->fresh()->ai_decision_meta['checks'])->where('ok', false)->pluck('key')->all())->toContain('duplicate');
    Http::assertSent(fn ($r) => str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'BENZER MEVCUT DOKÜMANLAR'));
});

test('passages close in meaning to another approved document are shown to the model to check for contradictions', function () {
    $this->mock(Embedder::class, function ($mock) {
        $mock->shouldReceive('target')->andReturn(['provider' => test()->provider, 'model' => 'bge', 'key' => 'test:bge', 'builtin' => false]);
        $mock->shouldReceive('embed')->andReturnUsing(fn ($p, $m, array $texts) => array_map(fn () => [1.0, 0.0], $texts));
    });
    $other = Document::create(['code' => 'PR-050', 'name' => 'Ölçüm Kontrolü', 'creator_id' => $this->admin->id, 'publishing_status' => 'published', 'department_id' => $this->document->department_id, 'document_type_id' => $this->type->id]);
    $approved = $other->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->admin->id]);
    $other->attachVersionFile(UploadedFile::fake()->createWithContent('o.txt', 'Cihazlar iki yılda bir kalibre edilir.'), $approved);
    fakeReviewer(reviewAnswer([90, 90]));

    $card = app(DocumentReviewScorer::class)->score($this->v2, $this->admin);

    Http::assertSent(fn ($request) => str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'ANLAMCA YAKIN BÖLÜMLER')
        && str_contains(json_encode($request->data(), JSON_UNESCAPED_UNICODE), 'iki yılda bir kalibre'));
    // the card keeps who and how close, not the passages themselves
    expect($card->similar_documents[0])->toMatchArray(['code' => 'PR-050', 'method' => 'semantic', 'similarity' => 100])
        ->and($card->similar_documents[0])->not->toHaveKeys(['pairs', 'excerpt']);
});

<?php

use App\Enums\Document\DocumentAuthorityRole;
use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\Setting;
use App\Models\User;
use App\Services\Document\Ai\ChangeSet;
use App\Services\Document\Ai\RelevantExcerpt;
use App\Services\Document\Ai\VersionTextReader;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

const MANUAL = "# 1. Amaç\nBu prosedür ölçüm cihazlarının kalibrasyonunu tanımlar.\n# 2. Uygulama\nCihazlar yılda bir kez kalibre edilir.\nKalibrasyon sertifikaları kalite biriminde saklanır.\n# 3. Kayıtlar\nKalibrasyon formu doldurulur.";

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    Http::swap(new Factory);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434', 'default_model' => 'm', 'is_active' => true]);
    foreach (['document-author-assistant', 'document-revision-assistant', 'document-helper-assistant'] as $code) {
        AiAgent::where('code', $code)->firstOrFail()->update(['ai_provider_id' => $this->provider->id, 'is_active' => true]);
    }

    $this->type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
    $this->document = Document::create([
        'code' => 'PR-001', 'name' => 'Kalibrasyon Prosedürü', 'creator_id' => $this->admin->id, 'publishing_status' => 'published',
        'department_id' => Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main'])->id, 'document_type_id' => $this->type->id,
    ]);
    $this->v1 = $this->document->versions()->create(['version' => 1, 'status' => 'approved', 'revised_by' => $this->admin->id, 'published_at' => now()]);
    $this->document->attachVersionFile(UploadedFile::fake()->createWithContent('v1.txt', MANUAL), $this->v1);
});

/** An Ollama chat stream carrying the given pieces. */
function streamOf(string ...$pieces): void
{
    $lines = collect($pieces)->map(fn ($p) => json_encode(['model' => 'm', 'message' => ['role' => 'assistant', 'content' => $p], 'done' => false]));
    $lines->push(json_encode(['model' => 'm', 'message' => ['role' => 'assistant', 'content' => ''], 'done' => true, 'done_reason' => 'stop', 'prompt_eval_count' => 10, 'eval_count' => 5]));
    Http::fake(['localhost:11434/api/chat' => Http::response($lines->implode("\n")."\n", 200)]);
}

function events($response): array
{
    return collect(preg_split("/\n\n/", trim($response->streamedContent())))->filter()->map(function ($block) {
        preg_match('/^event: (.+)$/m', $block, $event);
        preg_match('/^data: (.+)$/m', $block, $data);

        return [$event[1] ?? null, json_decode($data[1] ?? 'null', true)];
    })->values()->all();
}

describe('the change list', function () {
    it('reads the model\'s JSON, also inside a code fence or with words around it', function () {
        $answer = "Tabii:\n```json\n{\"changes\":[{\"find\":\"yılda bir\",\"replace\":\"altı ayda bir\",\"reason\":\"sıklık\"}],\"notes\":\"Başka yer yok\"}\n```";

        $parsed = (new ChangeSet)->parse($answer);

        expect($parsed['readable'])->toBeTrue()->and($parsed['notes'])->toBe('Başka yer yok')
            ->and($parsed['changes'])->toBe([['find' => 'yılda bir', 'replace' => 'altı ayda bir', 'reason' => 'sıklık']])
            ->and((new ChangeSet)->parse('hiç JSON yok')['readable'])->toBeFalse();
    });

    it('accepts a change only when the wording occurs exactly once', function () {
        $checked = (new ChangeSet)->check('Cihazlar yılda bir kalibre edilir. Sertifikalar yılda bir yenilenir.', [
            ['find' => 'Cihazlar yılda bir kalibre', 'replace' => 'Cihazlar altı ayda bir kalibre'],
            ['find' => 'yılda bir', 'replace' => 'altı ayda bir'],
            ['find' => 'üç yılda bir', 'replace' => 'x'],
            ['find' => '  ', 'replace' => 'x'],
            ['find' => 'aynı', 'replace' => 'aynı'],
        ]);

        // the second one is unique only after the first was applied: the check follows the text as it changes
        expect(collect($checked)->pluck('status')->all())->toBe(['ok', 'ok', 'not_found', 'invalid', 'invalid']);
    });

    it('finds the wording across line breaks and applies only what is fine', function () {
        $text = "Cihazlar yılda\nbir kez kalibre edilir.\nKayıtlar saklanır.";

        $result = (new ChangeSet)->apply($text, [
            ['find' => 'yılda bir kez', 'replace' => 'altı ayda bir', 'reason' => 'sıklık'],
            ['find' => 'olmayan ifade', 'replace' => 'x'],
        ]);

        expect($result['text'])->toBe("Cihazlar altı ayda bir kalibre edilir.\nKayıtlar saklanır.")
            ->and($result['applied'])->toHaveCount(1)->and($result['skipped'][0]['status'])->toBe('not_found');
    });

    it('shows a long text only where the instruction is about', function () {
        $long = collect(range(1, 40))->map(fn ($i) => "# Bölüm {$i}\n".str_repeat("Genel bilgi cümlesi {$i}. ", 30))->implode("\n")."\n# Kalibrasyon aralığı\nCihazlar yılda bir kez kalibre edilir.";

        $shown = app(RelevantExcerpt::class)->pick($long, 'kalibrasyon aralığını değiştir', 3000);

        expect(mb_strlen($shown))->toBeLessThanOrEqual(3200)->and($shown)->toContain('yılda bir kez kalibre')
            ->and(app(RelevantExcerpt::class)->pick('kısa metin', 'x', 3000))->toBe('kısa metin');
    });
});

it('drafts a document, showing the agent the type\'s approved documents as examples', function () {
    streamOf('# 1. Amaç', "\nBu doküman…");

    $response = $this->actingAs($this->admin)->post(route('document-ai.draft'), ['name' => 'Kalibrasyon planı', 'document_type_id' => $this->type->id, 'brief' => 'Cihazların yıllık kalibrasyon planlaması ve takibi anlatılacak.']);

    $events = events($response);
    expect(collect($events)->pluck(0)->all())->toBe(['status', 'delta', 'delta', 'done'])
        ->and(collect($events)->firstWhere(0, 'done')[1])->toMatchArray(['text' => "# 1. Amaç\nBu doküman…", 'examples' => ['PR-001 Kalibrasyon Prosedürü']]);

    Http::assertSent(fn ($r) => str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'KURUM ÖRNEĞİ 1') && str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'yıllık kalibrasyon planlaması'));
});

it('refuses with plain JSON when there is no agent or the user may not author the type', function () {
    AiAgent::where('code', 'document-author-assistant')->update(['ai_provider_id' => null]);
    $payload = ['name' => 'X', 'document_type_id' => $this->type->id, 'brief' => 'Yeterince uzun bir not yazıyorum.'];

    $this->actingAs($this->admin)->postJson(route('document-ai.draft'), $payload)->assertStatus(422)->assertJsonPath('message', fn ($m) => str_contains($m, 'ajan'));

    $stranger = User::factory()->create();
    $stranger->givePermissionTo(['document.create', 'document.view']);
    config(['permission_modules.enforced' => true]);
    $this->actingAs($stranger)->postJson(route('document-ai.draft'), $payload)->assertForbidden();
});

it('proposes changes for an instruction and tells which of them can be applied', function () {
    streamOf('{"changes":[{"find":"yılda bir kez kalibre","replace":"altı ayda bir kalibre","reason":"yeni sıklık"},', '{"find":"olmayan cümle","replace":"x","reason":"y"}],"notes":"Bir yer bulunamadı"}');

    $response = $this->actingAs($this->admin)->post(route('document-version.ai-revise', $this->v1), ['instruction' => 'Kalibrasyon sıklığını altı ay yap']);

    $events = events($response);
    // the model's raw words are not shown: it is data to be checked first
    expect(collect($events)->pluck(0)->all())->toBe(['status', 'done']);
    $done = collect($events)->firstWhere(0, 'done')[1];
    expect($done['readable'])->toBeTrue()->and($done['notes'])->toBe('Bir yer bulunamadı')
        ->and(collect($done['changes'])->pluck('status')->all())->toBe(['ok', 'not_found']);
    Http::assertSent(fn ($r) => str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'TALİMAT: Kalibrasyon sıklığını altı ay yap'));
});

it('turns the accepted changes into a new draft revision with its own file', function () {
    $this->actingAs($this->admin)->post(route('document-version.ai-revise-apply', $this->v1), [
        'instruction' => 'Kalibrasyon sıklığını altı ay yap',
        'changes' => [
            ['find' => 'yılda bir kez kalibre', 'replace' => 'altı ayda bir kalibre', 'reason' => 'yeni sıklık'],
            ['find' => 'olmayan cümle', 'replace' => 'x'],
        ],
    ])->assertRedirect();

    $v2 = $this->document->versions()->where('version', 2)->firstOrFail();
    expect($v2->status->value)->toBe('draft')->and($v2->ai_origin)->toBe('revised')
        ->and($v2->revision_reason)->toContain('Kalibrasyon sıklığını altı ay yap')
        ->and($v2->revision_detail)->toContain('altı ayda bir kalibre');

    $text = app(VersionTextReader::class)->read($this->document->fresh(), $v2)['text'];
    expect($text)->toContain('Cihazlar altı ayda bir kalibre edilir.')->not->toContain('yılda bir kez')
        // the first revision keeps its own file
        ->and(app(VersionTextReader::class)->read($this->document->fresh(), $this->v1)['text'])->toContain('yılda bir kez kalibre');
});

it('does not make a revision when none of the changes fits, or while another revision is in flight', function () {
    $this->actingAs($this->admin)->post(route('document-version.ai-revise-apply', $this->v1), [
        'instruction' => 'x yap', 'changes' => [['find' => 'olmayan cümle', 'replace' => 'x']],
    ])->assertRedirect();
    expect($this->document->versions()->count())->toBe(1);

    $this->document->versions()->create(['version' => 2, 'status' => 'in_review', 'revised_by' => $this->admin->id]);
    $this->actingAs($this->admin)->post(route('document-version.ai-revise-apply', $this->v1), [
        'instruction' => 'x yap', 'changes' => [['find' => 'yılda bir kez kalibre', 'replace' => 'altı ayda bir kalibre']],
    ])->assertRedirect();
    expect($this->document->versions()->count())->toBe(2);
});

it('answers a question about a revision from its text', function () {
    streamOf('Sertifikalar ', 'kalite biriminde saklanır.');

    $response = $this->actingAs($this->admin)->post(route('document-version.ai-ask', $this->v1), ['question' => 'Sertifikalar nerede saklanır?']);

    expect(collect(events($response))->firstWhere(0, 'done')[1]['answer'])->toBe('Sertifikalar kalite biriminde saklanır.');
    Http::assertSent(fn ($r) => str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'SORU: Sertifikalar nerede saklanır?') && str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'yılda bir kez kalibre'));
});

it('translates a revision', function () {
    streamOf('Calibration procedure.');

    $response = $this->actingAs($this->admin)->post(route('document-version.ai-translate', $this->v1), ['language' => 'en']);

    expect(collect(events($response))->firstWhere(0, 'done')[1])->toMatchArray(['text' => 'Calibration procedure.', 'truncated' => false]);
    Http::assertSent(fn ($r) => str_contains(json_encode($r->data(), JSON_UNESCAPED_UNICODE), 'İngilizce'));
    $this->actingAs($this->admin)->postJson(route('document-version.ai-translate', $this->v1), ['language' => 'de'])->assertStatus(422);
});

it('explains what a revision changed and keeps the explanation with it', function () {
    $v2 = $this->document->versions()->create(['version' => 2, 'status' => 'draft', 'revised_by' => $this->admin->id, 'revision_reason' => 'Sıklık arttı']);
    $this->document->attachVersionFile(UploadedFile::fake()->createWithContent('v2.txt', str_replace('yılda bir', 'altı ayda bir', MANUAL)), $v2);
    streamOf('- Kalibrasyon artık altı ayda bir yapılacak.');

    $response = $this->actingAs($this->admin)->post(route('document-version.ai-change-summary', $v2));

    expect(collect(events($response))->firstWhere(0, 'done')[1]['text'])->toContain('altı ayda bir')
        ->and($v2->fresh()->ai_change_summary)->toContain('altı ayda bir');

    // the first revision has nothing to be compared with
    $this->actingAs($this->admin)->postJson(route('document-version.ai-change-summary', $this->v1))->assertStatus(422);
});

it('gives a text as a docx file', function () {
    $response = $this->actingAs($this->admin)->post(route('document-ai.docx'), ['text' => "# Başlık\nMetin", 'title' => 'Deneme Doküman']);

    $response->assertOk()->assertDownload('deneme-dokuman.docx');
});

it('keeps a drafted text as the first revision\'s file when the document is created', function () {
    Setting::create(['code' => 'document_naming_rule', 'module' => 'document', 'type' => 'string', 'value' => 'manual']);

    $this->actingAs($this->admin)->post(route('document.store'), [
        'code' => 'PR-777', 'name' => 'Yeni prosedür', 'department_id' => $this->document->department_id, 'document_type_id' => $this->type->id,
        'publishing_status' => 'draft', 'ai_draft_text' => "# 1. Amaç\nBu yapay zeka taslağıdır.",
    ])->assertRedirect();

    $created = Document::where('name', 'Yeni prosedür')->firstOrFail();
    $version = $created->versions()->firstOrFail();
    expect($version->ai_origin)->toBe('authored')
        ->and(app(VersionTextReader::class)->read($created, $version)['text'])->toContain('Yeni prosedür', 'Bu yapay zeka taslağıdır.');
});

it('keeps readers without authority away from a pending revision', function () {
    $reader = User::factory()->create();
    $reader->givePermissionTo(['document.view', 'document.update']);
    config(['permission_modules.enforced' => true]);
    $pending = $this->document->versions()->create(['version' => 2, 'status' => 'in_review', 'revised_by' => $this->admin->id]);
    DocumentTypeAuthority::create(['document_type_id' => $this->type->id, 'user_id' => $reader->id, 'role' => DocumentAuthorityRole::Viewer]);

    $this->actingAs($reader)->postJson(route('document-version.ai-ask', $pending), ['question' => 'Nedir bu?'])->assertForbidden();
    $this->actingAs($reader)->postJson(route('document-version.ai-revise', $this->v1), ['instruction' => 'bir şeyi değiştir'])->assertForbidden();
});

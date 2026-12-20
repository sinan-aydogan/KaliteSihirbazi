<?php

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Models\User;
use App\Services\HumanResources\JobApplication\ApplicantDataMasker;
use App\Support\PdfTextReader;
use Database\Seeders\AiAgentSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

function minimalPdf(string $text): string
{
    $stream = "BT /F1 12 Tf 72 720 Td ($text) Tj ET";
    $objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
        '<< /Length '.strlen($stream)." >>\nstream\n$stream\nendstream",
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
    ];
    $pdf = "%PDF-1.4\n";
    $offsets = [];
    foreach ($objects as $i => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= ($i + 1)." 0 obj\n$object\nendobj\n";
    }
    $xref = strlen($pdf);
    $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
    foreach ($offsets as $offset) {
        $pdf .= sprintf("%010d 00000 n \n", $offset);
    }

    return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
}

function minimalDocx(string $text): string
{
    $path = tempnam(sys_get_temp_dir(), 'docx');
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::OVERWRITE);
    $zip->addFromString('word/document.xml', '<?xml version="1.0"?><w:document xmlns:w="x"><w:body><w:p><w:r><w:t>'.$text.'</w:t></w:r></w:p></w:body></w:document>');
    $zip->close();
    $contents = file_get_contents($path);
    unlink($path);

    return $contents;
}

function analysisAgent(string $driver = 'ollama', string $baseUrl = 'http://localhost:11434'): AiAgent
{
    $provider = AiProvider::create(['name' => 'Servis', 'driver' => $driver, 'base_url' => $baseUrl, 'default_model' => 'llama3.1:8b']);

    return AiAgent::create([
        'code' => 'job-application-analysis-assistant', 'name' => 'İş Başvurusu Analiz Ajanı', 'module_key' => 'job_application',
        'system_instructions' => 'talimat', 'ai_provider_id' => $provider->id, 'is_active' => true,
    ]);
}

function fakeOllama(string $answer = 'Ön değerlendirme: Ek bilgi gerekli.'): void
{
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => $answer], 'model' => 'llama3.1:8b'], 200)]);
}

function sentPrompt(): string
{
    // Request bodies are JSON with \u-escaped Turkish letters: compare the decoded prompt text.
    return Http::recorded()
        ->flatMap(fn ($pair) => collect($pair[0]->data()['messages'] ?? [])->pluck('content'))
        ->implode("\n");
}

beforeEach(function () {
    Storage::fake('private_media');
    $this->user = User::factory()->create();
    // the migrations provision the built-in agent; each test sets up the agent it needs
    AiAgent::withTrashed()->forceDelete();
});

test('providers are classed local only when the address stays on the machine or private network', function (string $driver, ?string $url, bool $local) {
    expect((new AiProvider(['driver' => $driver, 'base_url' => $url]))->runsLocally())->toBe($local);
})->with([
    'ollama on localhost' => ['ollama', 'http://localhost:11434', true],
    'lm studio loopback' => ['openai-compatible', 'http://127.0.0.1:1234/v1', true],
    'lan address' => ['ollama', 'http://192.168.1.20:11434', true],
    'docker service name' => ['ollama', 'http://ollama:11434', true],
    'docker host' => ['ollama', 'http://host.docker.internal:11434', true],
    'public ip' => ['ollama', 'http://8.8.8.8:11434', false],
    'public domain' => ['openai-compatible', 'https://llm.example.com/v1', false],
    'ollama without address' => ['ollama', null, false],
    'cloud driver' => ['openai', 'http://localhost:11434', false],
]);

test('the default catalog ships a protected job application analysis agent', function () {
    $this->seed(AiAgentSeeder::class);

    $agent = AiAgent::where('code', 'job-application-analysis-assistant')->firstOrFail();
    expect($agent->module_key)->toBe('job_application')
        ->and($agent->is_protected)->toBeTrue()
        ->and($agent->handlesPersonalData())->toBeTrue()
        ->and(AiAgent::MODULES)->toHaveKey('job_application');
});

test('analysis is refused without a job application agent, even when a general agent exists', function () {
    $provider = AiProvider::create(['name' => 'Bulut', 'driver' => 'openai', 'api_key' => 'sk-test']);
    AiAgent::create(['code' => 'general-assistant', 'name' => 'Genel', 'module_key' => null, 'system_instructions' => 'x', 'ai_provider_id' => $provider->id, 'is_active' => true]);
    $application = JobApplication::factory()->create();

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))
        ->assertStatus(422)
        ->assertJsonPath('message', fn (string $m) => str_contains($m, 'İş Başvurusu Analiz Ajanı tanımlı değil'));

    Http::assertNothingSent();
});

test('a local agent analyses the application without sending identifying data', function () {
    fakeOllama();
    $agent = analysisAgent();
    $description = JobDescription::create([
        'code' => 'JD-1', 'name' => 'Kalite Mühendisi', 'responsibilities' => [], 'powers' => [], 'requirements' => ['ISO 9001 bilgisi'], 'skills' => [],
        'working_conditions' => [], 'working_tools' => [], 'working_hours' => [], 'overtime_status' => [], 'travel_status' => [],
    ]);
    $application = JobApplication::factory()->create([
        'first_name' => 'Ayşe', 'last_name' => 'Yılmaz', 'position_applied' => 'Kalite Mühendisi', 'job_description_id' => $description->id,
        'national_id' => '10000000146', 'phone' => '05321234567', 'email' => 'ayse.yilmaz@example.com', 'address' => 'Moda Cad. No 5 Kadıköy İstanbul',
        'birth_date' => '1990-03-12', 'education_level' => 'Lisans', 'experience_years' => 6,
    ]);
    $application->addMedia(UploadedFile::fake()->createWithContent('cv.pdf', minimalPdf('Ayse Yilmaz Kalite deneyimi 6 yil ISO 9001 ic tetkik. Tel 0532 123 45 67 ayse.yilmaz@example.com TC 10000000146')))->toMediaCollection('cv');

    $response = $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application), ['instruction_note' => 'Üretim deneyimine bak.'])
        ->assertOk()
        ->assertJsonPath('response_text', 'Ön değerlendirme: Ek bilgi gerekli.')
        ->assertJsonPath('cv_used', true);

    $prompt = sentPrompt();
    expect($prompt)->toContain('Kalite Mühendisi', 'ISO 9001 bilgisi', 'Lisans', 'ic tetkik', 'Üretim deneyimine bak.')
        ->not->toContain('Yılmaz')
        ->not->toContain('10000000146')
        ->not->toContain('05321234567')
        ->not->toContain('0532 123 45 67')
        ->not->toContain('ayse.yilmaz@example.com')
        ->not->toContain('Moda Cad')
        ->not->toContain('1990');

    expect(AiAgentSuggestion::firstOrFail())
        ->ai_agent_id->toBe($agent->id)
        ->suggestable_id->toBe($application->id);
});

test('every analysis is recorded in the application audit trail', function () {
    fakeOllama();
    analysisAgent();
    $application = JobApplication::factory()->create();

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))->assertOk();

    $log = AuditLog::where('auditable_id', $application->id)->where('event', 'ai_analysis')->firstOrFail();
    expect($log->new_values)->toMatchArray(['local' => true, 'cv_used' => false])
        ->and($log->user_id)->toBe($this->user->id);
});

test('a docx cv is read and an unreadable cv falls back to the record alone', function () {
    fakeOllama();
    analysisAgent();
    $docx = JobApplication::factory()->create();
    $docx->addMedia(UploadedFile::fake()->createWithContent('cv.docx', minimalDocx('Forklift operatörü, 4 yıl depo deneyimi')))->toMediaCollection('cv');
    $scan = JobApplication::factory()->create();
    $scan->addMedia(UploadedFile::fake()->image('cv.png'))->toMediaCollection('cv');

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $docx))->assertOk()->assertJsonPath('cv_used', true);
    expect(sentPrompt())->toContain('Forklift operatörü, 4 yıl depo deneyimi');

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $scan))
        ->assertOk()->assertJsonPath('cv_used', false)->assertJsonPath('cv_present', true);
});

test('a non-local provider needs an explicit acknowledgement on every request', function () {
    Http::fake(['llm.example.com/v1/chat/completions' => Http::response([
        'choices' => [['message' => ['content' => 'Bulut yanıtı.'], 'finish_reason' => 'stop']], 'model' => 'x',
    ], 200)]);
    analysisAgent('openai-compatible', 'https://llm.example.com/v1');
    $application = JobApplication::factory()->create();

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))
        ->assertStatus(422)->assertJsonPath('requires_acknowledgement', true);
    Http::assertNothingSent();
    expect(AiAgentSuggestion::count())->toBe(0);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application), ['acknowledge_remote' => true])
        ->assertOk()->assertJsonPath('response_text', 'Bulut yanıtı.');

    expect(AuditLog::where('event', 'ai_analysis')->firstOrFail()->new_values)->toMatchArray(['local' => false]);
});

test('the show page tells the UI which agent runs and whether it is local', function () {
    $application = JobApplication::factory()->create();

    $this->actingAs($this->user)->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page->where('aiAnalysis.has_agent', false)->where('aiAnalysis.name', null));

    analysisAgent();
    $this->actingAs($this->user)->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page
            ->where('aiAnalysis.has_agent', true)
            ->where('aiAnalysis.name', 'İş Başvurusu Analiz Ajanı')
            ->where('aiAnalysis.is_local', true)
            ->where('aiAnalysis.has_provider', true));
});

test('the masker removes contact details, links, the candidate name and birth information from a cv', function () {
    $application = JobApplication::factory()->make(['first_name' => 'Ayşe', 'last_name' => 'Yılmaz', 'address' => 'Moda Caddesi No 5 Kadıköy']);

    $masked = app(ApplicantDataMasker::class)->mask(
        "Ayşe Yılmaz\nDoğum Tarihi: 12.03.1990\n+90 532 123 45 67 · ayse@example.com · https://linkedin.com/in/ayse\nTC: 10000000146\nModa Caddesi No 5 Kadıköy\nKalite Mühendisi, 6 yıl",
        $application,
    );

    expect($masked)->toContain('Kalite Mühendisi, 6 yıl')
        ->not->toContain('Ayşe')->not->toContain('Yılmaz')->not->toContain('1990')->not->toContain('532 123')
        ->not->toContain('@example.com')->not->toContain('linkedin')->not->toContain('10000000146')->not->toContain('Moda Caddesi');
});

test('the analysis answer and the instruction note are stored encrypted but read back plain', function () {
    fakeOllama('Gizli aday değerlendirmesi: görüşmeye çağrılabilir.');
    analysisAgent();
    $application = JobApplication::factory()->create();

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application), ['instruction_note' => 'Vardiya konusuna bak.'])->assertOk();

    $row = DB::table('ai_agent_suggestions')->first();
    expect($row->response_text)->not->toContain('Gizli aday')
        ->and($row->instruction_note)->not->toContain('Vardiya')
        ->and(AiAgentSuggestion::first())
        ->response_text->toBe('Gizli aday değerlendirmesi: görüşmeye çağrılabilir.')
        ->instruction_note->toBe('Vardiya konusuna bak.');
});

test('a suggestion written before encryption still reads, and the migration encrypts it', function () {
    $agent = analysisAgent();
    $application = JobApplication::factory()->create();
    $id = DB::table('ai_agent_suggestions')->insertGetId([
        'ai_agent_id' => $agent->id, 'suggestable_type' => $application->getMorphClass(), 'suggestable_id' => $application->id,
        'requested_by_id' => $this->user->id, 'response_text' => 'Eski düz metin', 'created_at' => now(), 'updated_at' => now(),
    ]);

    expect(AiAgentSuggestion::find($id)->response_text)->toBe('Eski düz metin');

    (include database_path('migrations/2026_12_18_100000_encrypt_ai_agent_suggestion_texts.php'))->up();

    expect(DB::table('ai_agent_suggestions')->find($id)->response_text)->not->toContain('Eski düz metin')
        ->and(AiAgentSuggestion::find($id)->response_text)->toBe('Eski düz metin');
});

test('the agent settings page does not show what a personal-data agent answered', function () {
    config(['permission_modules.enforced' => false]);
    $agent = analysisAgent();
    $application = JobApplication::factory()->create();
    AiAgentSuggestion::create([
        'ai_agent_id' => $agent->id, 'suggestable_type' => $application->getMorphClass(), 'suggestable_id' => $application->id,
        'requested_by_id' => $this->user->id, 'response_text' => 'Aday hakkında değerlendirme',
    ]);

    $this->actingAs($this->user)->get(route('ai-agent.show', $agent))
        ->assertInertia(fn (Assert $page) => $page
            ->has('aiAgent.suggestions', 1)
            ->missing('aiAgent.suggestions.0.response_text'));
});

test('the migration provisions the analysis agent on an existing install, once', function () {
    $migration = include database_path('migrations/2026_12_18_100500_add_job_application_analysis_agent.php');

    $migration->up();
    $migration->up();

    expect(AiAgent::where('code', 'job-application-analysis-assistant')->count())->toBe(1)
        ->and(AiAgent::activeFor('job_application'))->not->toBeNull();

    // an admin's later deletion is respected
    AiAgent::where('code', 'job-application-analysis-assistant')->delete();
    $migration->up();
    expect(AiAgent::activeFor('job_application'))->toBeNull();
});

function shiftDescription(array $overrides = []): JobDescription
{
    return JobDescription::create([
        'code' => 'JD-'.fake()->unique()->numerify('###'), 'name' => 'Üretim Operatörü', 'responsibilities' => ['Hat başında üretim'], 'powers' => [],
        'requirements' => ['Meslek lisesi mezunu'], 'skills' => [], 'working_conditions' => ['Üretim sahası, gürültülü ortam'], 'working_tools' => [],
        'working_hours' => ['08:00-16:00, 16:00-24:00, 24:00-08:00'], 'overtime_status' => ['Gerektiğinde hafta sonu'],
        'travel_status' => [['reason' => 'Tedarikçi ziyareti', 'location' => 'domestic']],
        'salary_min' => 30000, 'salary_max' => 38000, 'is_shift_work' => true, 'shift_details' => '3 vardiya, haftalık dönüşümlü', ...$overrides,
    ]);
}

test('the position\'s hours, conditions, shift and pay always reach the agent, with or without a posting', function () {
    fakeOllama();
    analysisAgent();
    $application = JobApplication::factory()->create(['job_description_id' => shiftDescription()->id, 'position_applied' => 'Üretim Operatörü']);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application), ['job_posting_id' => null])->assertOk();

    expect(sentPrompt())->toContain('24:00-08:00', 'Üretim sahası, gürültülü ortam', 'Gerektiğinde hafta sonu', 'Tedarikçi ziyareti (yurt içi)')
        ->toContain('Vardiyalı çalışma: EVET — 3 vardiya, haftalık dönüşümlü')
        ->toContain('Maaş aralığı: 30.000 TL – 38.000 TL')
        ->not->toContain('İLAN BİLGİSİ');
});

test('a note like "vardiyalı çalışamam" against a shift-work position is flagged to the agent and on screen', function () {
    fakeOllama();
    analysisAgent();
    $application = JobApplication::factory()->create([
        'job_description_id' => shiftDescription()->id, 'position_applied' => 'Üretim Operatörü',
        'notes' => 'Aday deneyimli. Çocuk bakımı nedeniyle vardiyalı çalışamam, gece de kalamam. Seyahat edebilir.',
    ]);

    $response = $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application), ['job_posting_id' => null])->assertOk();

    expect(sentPrompt())->toContain('ÖN KONTROLLER', 'ÇAKIŞMA: Pozisyon vardiyalı çalışma gerektiriyor', 'vardiyalı çalışamam');
    $topics = collect($response->json('conflicts'))->pluck('topic')->all();
    expect($topics)->toContain('shift')->toContain('night')->not->toContain('travel');
    expect(AiAgentSuggestion::firstOrFail()->meta['conflicts'])->toBe(2);
});

test('no conflict is raised when the position is not shift work, or the candidate only mentions the topic', function () {
    fakeOllama();
    analysisAgent();
    $day = shiftDescription(['is_shift_work' => false, 'shift_details' => null, 'working_hours' => ['Hafta içi 08:00-17:00'], 'overtime_status' => [], 'travel_status' => []]);
    $refuses = JobApplication::factory()->create(['job_description_id' => $day->id, 'notes' => 'Vardiyalı çalışamam.']);
    $mentions = JobApplication::factory()->create(['job_description_id' => shiftDescription()->id, 'notes' => 'Önceki işinde vardiyalı çalıştı.']);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $refuses), ['job_posting_id' => null])->assertOk()->assertJsonPath('conflicts', []);
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $mentions), ['job_posting_id' => null])->assertOk()->assertJsonPath('conflicts', []);
});

test('a salary expectation outside the pay range is called out', function () {
    fakeOllama();
    analysisAgent();
    $above = JobApplication::factory()->create(['job_description_id' => shiftDescription()->id, 'expected_salary' => 52000]);
    $inside = JobApplication::factory()->create(['job_description_id' => shiftDescription()->id, 'expected_salary' => 35000]);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $above), ['job_posting_id' => null])->assertOk();
    expect(sentPrompt())->toContain('ÜSTÜNDE');

    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'x'], 'model' => 'm'], 200)]);
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $inside), ['job_posting_id' => null])->assertOk();
    expect(sentPrompt())->toContain('aralığında')->not->toContain('ÜSTÜNDE');
});

test('assessing against a posting adds its details; a pool screening leaves them out', function () {
    fakeOllama();
    analysisAgent();
    $description = shiftDescription();
    $posting = JobPosting::factory()->create([
        'job_description_id' => $description->id, 'title' => 'Üretim Operatörü (Gebze)', 'work_location' => 'Gebze Fabrika', 'description' => 'Yeni hat için alım.',
        'extra_requirements' => ['Forklift ehliyeti', 'CNC bilgisi'], 'salary_min' => 40000, 'salary_max' => 48000,
    ]);
    $application = JobApplication::factory()->create(['job_description_id' => $description->id, 'job_posting_id' => $posting->id]);

    // default: the posting the candidate applied to
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))->assertOk()->assertJsonPath('job_posting.code', $posting->code);
    expect(sentPrompt())->toContain("İLAN BİLGİSİ ({$posting->code})", 'Gebze Fabrika', 'Forklift ehliyeti', 'CNC bilgisi', 'Yeni hat için alım.', 'Maaş aralığı: 40.000 TL – 48.000 TL (ilana özel)');

    // pool screening of the same application: position only
    Http::fake(['localhost:11434/api/chat' => Http::response(['message' => ['content' => 'x'], 'model' => 'm'], 200)]);
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application), ['job_posting_id' => null])->assertOk()->assertJsonPath('job_posting', null);
    expect(sentPrompt())->not->toContain('İLAN BİLGİSİ')->not->toContain('Forklift ehliyeti')->toContain('Maaş aralığı: 30.000 TL – 38.000 TL')->not->toContain('ilana özel');

    expect(AiAgentSuggestion::orderBy('id')->get()->pluck('meta.job_posting_code')->all())->toBe([$posting->code, null]);
});

test('a pool application can be assessed against an open posting, but not a closed one', function () {
    fakeOllama();
    analysisAgent();
    $pool = JobApplication::factory()->create();
    $open = JobPosting::factory()->create(['title' => 'Açık İlan', 'extra_requirements' => ['Kaynak sertifikası']]);
    $closed = JobPosting::factory()->create(['status' => 'closed']);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $pool), ['job_posting_id' => $open->id])->assertOk()->assertJsonPath('job_posting.title', 'Açık İlan');
    expect(sentPrompt())->toContain('Kaynak sertifikası');

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $pool), ['job_posting_id' => $closed->id])->assertStatus(422);
});

test('the application page lists earlier analyses with the posting they were for', function () {
    fakeOllama('Ön değerlendirme: görüşmeye çağrılabilir.');
    analysisAgent();
    $posting = JobPosting::factory()->create();
    $application = JobApplication::factory()->create(['job_posting_id' => $posting->id, 'job_description_id' => $posting->job_description_id]);

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))->assertOk();

    $this->actingAs($this->user)->get(route('job-application.show', $application))->assertInertia(fn (Assert $page) => $page
        ->has('aiAnalyses', 1)
        ->where('aiAnalyses.0.job_posting', $posting->code)
        ->where('aiAnalyses.0.response_text', 'Ön değerlendirme: görüşmeye çağrılabilir.')
        ->has('aiPostings', 1));
});

function storedAnalysis(JobApplication $application, User $by, string $text = 'Kayıtlı analiz'): AiAgentSuggestion
{
    return AiAgentSuggestion::create([
        'ai_agent_id' => analysisAgent()->id, 'suggestable_type' => $application->getMorphClass(), 'suggestable_id' => $application->id,
        'requested_by_id' => $by->id, 'response_text' => $text,
    ]);
}

function analysisAdministrator(): User
{
    Role::findOrCreate('Sistem Yöneticisi');

    return User::factory()->create()->assignRole('Sistem Yöneticisi');
}

test('deleting an analysis only archives it: it leaves the list, stays in the database and is audited', function () {
    $application = JobApplication::factory()->create();
    $analysis = storedAnalysis($application, $this->user);

    $this->actingAs($this->user)->delete(route('job-application.ai-analysis.destroy', [$application, $analysis->id]))
        ->assertSessionHas('message.type', 'success');

    expect(AiAgentSuggestion::find($analysis->id))->toBeNull()
        ->and(AiAgentSuggestion::withTrashed()->find($analysis->id)?->response_text)->toBe('Kayıtlı analiz')
        ->and(AuditLog::where('event', 'ai_analysis_deleted')->count())->toBe(1);

    $this->actingAs($this->user)->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page->where('aiAnalyses', [])->where('deletedAiAnalyses', [])->where('canPurgeAiAnalyses', false));
});

test('an analysis of another application cannot be deleted through this one', function () {
    $mine = JobApplication::factory()->create();
    $other = JobApplication::factory()->create();
    $analysis = storedAnalysis($other, $this->user);

    $this->actingAs($this->user)->delete(route('job-application.ai-analysis.destroy', [$mine, $analysis->id]))->assertNotFound();

    expect(AiAgentSuggestion::find($analysis->id))->not->toBeNull();
});

test('only a system administrator sees, restores and permanently deletes archived analyses', function () {
    $application = JobApplication::factory()->create();
    $analysis = storedAnalysis($application, $this->user);
    $analysis->delete();

    $this->actingAs($this->user)->post(route('job-application.ai-analysis.restore', [$application, $analysis->id]))->assertForbidden();
    $this->actingAs($this->user)->delete(route('job-application.ai-analysis.purge', [$application, $analysis->id]))->assertForbidden();
    expect(AiAgentSuggestion::withTrashed()->find($analysis->id))->not->toBeNull();

    $admin = analysisAdministrator();
    $this->actingAs($admin)->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page->has('deletedAiAnalyses', 1)->where('canPurgeAiAnalyses', true));

    $this->actingAs($admin)->post(route('job-application.ai-analysis.restore', [$application, $analysis->id]))->assertSessionHas('message.type', 'info');
    expect(AiAgentSuggestion::find($analysis->id))->not->toBeNull();

    $analysis->delete();
    $this->actingAs($admin)->delete(route('job-application.ai-analysis.purge', [$application, $analysis->id]))->assertSessionHas('message.type', 'danger');
    expect(AiAgentSuggestion::withTrashed()->find($analysis->id))->toBeNull()
        ->and(AuditLog::whereIn('event', ['ai_analysis_restored', 'ai_analysis_purged'])->count())->toBe(2);
});

test('an analysis that is not archived cannot be purged', function () {
    $application = JobApplication::factory()->create();
    $analysis = storedAnalysis($application, $this->user);

    $this->actingAs(analysisAdministrator())->delete(route('job-application.ai-analysis.purge', [$application, $analysis->id]))->assertNotFound();

    expect(AiAgentSuggestion::find($analysis->id))->not->toBeNull();
});

test('each analysis records which service and model answered and the tokens used, shown to system administrators only', function () {
    fakeOllama();
    analysisAgent();
    $application = JobApplication::factory()->create();
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))->assertOk();

    $suggestion = AiAgentSuggestion::firstOrFail();
    expect($suggestion->meta)->toMatchArray(['provider' => 'Servis', 'driver' => 'ollama', 'model' => 'llama3.1:8b'])
        ->and($suggestion->meta['duration_ms'])->toBeInt();
    $suggestion->update(['prompt_tokens' => 1200, 'completion_tokens' => 345]);

    // an ordinary user sees the analysis but not the technical details
    $this->actingAs($this->user)->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page->has('aiAnalyses', 1)->where('aiAnalyses.0.usage', null));

    $this->actingAs(analysisAdministrator())->get(route('job-application.show', $application))
        ->assertInertia(fn (Assert $page) => $page->where('aiAnalyses.0.usage.provider', 'Servis')
            ->where('aiAnalyses.0.usage.model', 'llama3.1:8b')
            ->where('aiAnalyses.0.usage.prompt_tokens', 1200)
            ->where('aiAnalyses.0.usage.completion_tokens', 345)
            ->where('aiAnalyses.0.usage.total_tokens', 1545));
});

/** An Ollama chat stream: one JSON object per line, the last one carries the token counts. */
function fakeOllamaStream(array $pieces, bool $complete = true): void
{
    $lines = collect($pieces)->map(fn ($piece) => json_encode(['model' => 'llama3.1:8b', 'message' => ['role' => 'assistant', 'content' => $piece], 'done' => false]));
    if ($complete) {
        $lines->push(json_encode(['model' => 'llama3.1:8b', 'message' => ['role' => 'assistant', 'content' => ''], 'done' => true, 'done_reason' => 'stop', 'prompt_eval_count' => 120, 'eval_count' => 34]));
    }

    Http::fake(['localhost:11434/api/chat' => Http::response($lines->implode("\n")."\n", 200)]);
}

/** The server-sent events of a streamed response as [event, data] pairs. */
function sseEvents($response): array
{
    return collect(preg_split("/\n\n/", trim($response->streamedContent())))
        ->filter()
        ->map(function ($block) {
            preg_match('/^event: (.+)$/m', $block, $event);
            preg_match('/^data: (.+)$/m', $block, $data);

            return [$event[1] ?? null, json_decode($data[1] ?? 'null', true)];
        })->values()->all();
}

test('the analysis can be streamed: pieces arrive in order and the finished answer is stored once', function () {
    fakeOllamaStream(['Ön ', 'değerlendirme: ', 'Ek bilgi gerekli.']);
    analysisAgent();
    $application = JobApplication::factory()->create();

    $response = $this->actingAs($this->user)->post(route('job-application.ai-analysis.stream', $application));

    $response->assertOk()->assertHeader('Content-Type', 'text/event-stream; charset=utf-8');
    $events = sseEvents($response);

    expect(collect($events)->pluck(0)->all())->toBe(['status', 'delta', 'delta', 'delta', 'done'])
        ->and(collect($events)->where(0, 'delta')->map(fn ($event) => $event[1]['text'])->implode(''))->toBe('Ön değerlendirme: Ek bilgi gerekli.');

    $done = collect($events)->firstWhere(0, 'done')[1];
    $suggestion = AiAgentSuggestion::sole();
    expect($done['response_text'])->toBe('Ön değerlendirme: Ek bilgi gerekli.')
        ->and($done['id'])->toBe($suggestion->id)
        ->and($suggestion->response_text)->toBe('Ön değerlendirme: Ek bilgi gerekli.')
        ->and($suggestion->prompt_tokens)->toBe(120)
        ->and($suggestion->completion_tokens)->toBe(34)
        ->and($suggestion->meta)->toMatchArray(['provider' => 'Servis', 'model' => 'llama3.1:8b'])
        ->and(AuditLog::where('event', 'ai_analysis')->count())->toBe(1);
});

test('a refused streamed analysis answers with plain JSON before any stream opens', function () {
    $application = JobApplication::factory()->create();

    // no agent configured
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.stream', $application))
        ->assertStatus(422)->assertJsonPath('message', fn ($m) => str_contains($m, 'tanımlı değil'));

    // a service outside the premises needs the explicit acknowledgement, streamed or not
    analysisAgent('openai-compatible', 'https://api.example.com/v1');
    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.stream', $application))
        ->assertStatus(422)->assertJsonPath('requires_acknowledgement', true);

    expect(AiAgentSuggestion::count())->toBe(0);
    Http::assertNothingSent();
});

test('a stream that breaks off leaves an error event, no stored analysis and no audit entry', function () {
    fakeOllamaStream(['Yarım kalan ', 'cevap'], complete: false);
    analysisAgent();
    $application = JobApplication::factory()->create();

    $events = sseEvents($this->actingAs($this->user)->post(route('job-application.ai-analysis.stream', $application)));

    expect(collect($events)->pluck(0)->last())->toBe('error')
        ->and(collect($events)->where(0, 'delta'))->toHaveCount(2)
        ->and(collect($events)->last()[1]['message'])->not->toBe('')
        ->and(AiAgentSuggestion::count())->toBe(0)
        ->and(AuditLog::where('event', 'ai_analysis')->count())->toBe(0);
});

test('a service that cannot be reached is reported as an error event', function () {
    Http::fake(['localhost:11434/api/chat' => Http::response(['error' => 'model not found'], 404)]);
    analysisAgent();
    $application = JobApplication::factory()->create();

    $events = sseEvents($this->actingAs($this->user)->post(route('job-application.ai-analysis.stream', $application)));

    expect(collect($events)->pluck(0)->all())->toBe(['status', 'error'])
        ->and(AiAgentSuggestion::count())->toBe(0);
});

test('the streamed analysis honours the same permission as the plain one', function () {
    config(['permission_modules.enforced' => true]);
    fakeOllamaStream(['x']);
    analysisAgent();
    $application = JobApplication::factory()->create();

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis.stream', $application))->assertForbidden();
});

test('an OpenAI-compatible server (LM Studio, llama.cpp) streams the same way', function () {
    $chunk = fn (array $delta, ?string $finish = null) => 'data: '.json_encode(['id' => 'c1', 'object' => 'chat.completion.chunk', 'model' => 'm', 'choices' => [['index' => 0, 'delta' => $delta, 'finish_reason' => $finish]]])."\n\n";
    $body = $chunk(['role' => 'assistant', 'content' => ''])
        .$chunk(['content' => 'Görüşmeye '])
        .$chunk(['content' => 'çağrılabilir.'])
        .$chunk([], 'stop')
        .'data: '.json_encode(['id' => 'c1', 'object' => 'chat.completion.chunk', 'model' => 'm', 'choices' => [], 'usage' => ['prompt_tokens' => 210, 'completion_tokens' => 12, 'total_tokens' => 222]])."\n\n"
        ."data: [DONE]\n\n";
    Http::fake(['localhost:1234/v1/chat/completions' => Http::response($body, 200, ['Content-Type' => 'text/event-stream'])]);
    analysisAgent('openai-compatible', 'http://localhost:1234/v1');
    $application = JobApplication::factory()->create();

    $events = sseEvents($this->actingAs($this->user)->post(route('job-application.ai-analysis.stream', $application)));

    expect(collect($events)->pluck(0)->last())->toBe('done')
        ->and(collect($events)->where(0, 'delta')->map(fn ($event) => $event[1]['text'])->implode(''))->toBe('Görüşmeye çağrılabilir.');
    $suggestion = AiAgentSuggestion::sole();
    expect($suggestion->response_text)->toBe('Görüşmeye çağrılabilir.')
        ->and($suggestion->prompt_tokens)->toBe(210)
        ->and($suggestion->completion_tokens)->toBe(12);
});

/** A PDF that places every word on its own, with no space characters, as browser "print to PDF" files do. */
function positionedWordsPdf(array $lines): string
{
    $stream = 'BT /F1 12 Tf ';
    $y = 720;
    foreach ($lines as $line) {
        $stream .= "1 0 0 1 72 $y Tm ";
        $x = 72;
        foreach (explode(' ', $line) as $word) {
            $stream .= "1 0 0 1 $x $y Tm ($word) Tj ";
            $x += 8 * (strlen($word) + 1);
        }
        $y -= 20;
    }
    $stream .= 'ET';

    $objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
        '<< /Length '.strlen($stream)." >>\nstream\n$stream\nendstream",
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
    ];
    $pdf = "%PDF-1.4\n";
    $offsets = [];
    foreach ($objects as $i => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= ($i + 1)." 0 obj\n$object\nendobj\n";
    }
    $xref = strlen($pdf);
    $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
    foreach ($offsets as $offset) {
        $pdf .= sprintf("%010d 00000 n \n", $offset);
    }

    return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
}

test('a pdf whose words carry no space characters is read with its words kept apart', function () {
    $lines = array_fill(0, 12, 'Kalite yonetim sistemi icin ic tetkik ve kalibrasyon kayitlarini tuttum');
    $pdf = positionedWordsPdf($lines);

    $text = (new PdfTextReader(poppler: false))->read($pdf);

    expect($text)->toContain('Kalite yonetim sistemi icin ic tetkik ve kalibrasyon kayitlarini tuttum')
        ->and(substr_count($text, "\n"))->toBeGreaterThanOrEqual(11);
    expect((new PdfTextReader)->looksGlued('Kalite'.str_repeat('yonetimsistemiictetkikvekalibrasyonkayitlarinituttum', 6)))->toBeTrue()
        ->and((new PdfTextReader)->looksGlued(str_repeat('Kalite yonetim sistemi ic tetkik ve kalibrasyon kayitlari ', 6)))->toBeFalse();
});

test('the cv is compared with the name on the record, ignoring case and Turkish letters', function () {
    $masker = app(ApplicantDataMasker::class);
    $application = JobApplication::factory()->make(['first_name' => 'Zuhal', 'last_name' => 'Taşçı']);

    expect($masker->nameMatch('ÖZGEÇMİŞ ZUHAL TASCI Kalite uzmanı', $application))->toBe('full')
        ->and($masker->nameMatch('Sinan Aydoğan Kimyager / Kalite Mühendisi', $application))->toBe('none')
        ->and($masker->nameMatch('Zuhal Yılmaz Kalite uzmanı', $application))->toBe('partial');
});

test('a cv that belongs to someone else is called out to the model and on screen', function () {
    fakeOllama();
    analysisAgent();
    $application = JobApplication::factory()->create(['first_name' => 'Zuhal', 'last_name' => 'Taşçı']);
    $application->addMedia(UploadedFile::fake()->createWithContent('cv.pdf', minimalPdf('Sinan Aydogan Kimyager Kalite Muhendisi 12 yil ISO 9001 tecrubesi')))->toMediaCollection('cv');

    $this->actingAs($this->user)->postJson(route('job-application.ai-analysis', $application))
        ->assertOk()->assertJsonPath('cv_used', true)->assertJsonPath('cv_name_match', 'none');

    expect(sentPrompt())->toContain('ÖN KONTROLLER', 'HİÇ bulunamadı');
});

test('the masker also hides age lines, a bare birth date and labelled location lines, but keeps work history', function () {
    $application = JobApplication::factory()->make(['first_name' => 'Ayşe', 'last_name' => 'Yılmaz', 'address' => null]);
    $cv = implode("\n", [
        'Yaş: 34',
        '34 yaşında, evli',
        'D.T. 12/03/1990',
        'Konum: İstanbul / Kadıköy',
        'İkamet: Ankara',
        'Lokasyon - Bursa',
        'Yaşam kalitesi laboratuvarında kalite uzmanı olarak çalıştı',
        '01.03.2015 - 30.06.2019 ABC Gıda, Kocaeli',
        'ISO 9001 iç tetkikçi, 2015 yılından beri',
        'Staj: 01.07.2015',
    ]);

    $masked = app(ApplicantDataMasker::class)->mask($cv, $application);

    expect($masked)
        ->not->toContain('34')->not->toContain('1990')->not->toContain('Kadıköy')->not->toContain('Ankara')->not->toContain('Bursa')
        ->toContain('Yaşam kalitesi laboratuvarında')->toContain('01.03.2015 - 30.06.2019 ABC Gıda, Kocaeli')
        ->toContain('ISO 9001 iç tetkikçi, 2015 yılından beri')->toContain('Staj: 01.07.2015');
});

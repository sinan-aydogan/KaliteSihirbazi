<?php

use App\Models\AiProvider;
use App\Models\User;
use App\Services\Ai\Local\DetachedProcess;
use App\Services\Ai\Local\HuggingFaceInspector;
use App\Services\Ai\Local\LocalModelDownloader;
use App\Services\Ai\Local\LocalModelStore;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

function hfRepo(array $siblings, array $extra = []): array
{
    return [
        'id' => 'acme/Tiny-Instruct-GGUF', 'pipeline_tag' => 'text-generation', 'gated' => false, 'tags' => ['gguf'],
        'siblings' => array_map(fn ($file) => is_array($file) ? $file : ['rfilename' => $file, 'size' => 2_000_000_000], $siblings),
        ...$extra,
    ];
}

function inspected(string $source, array $repo, int $status = 200): array
{
    // a fresh client each time: stubs of an earlier call in the same test would win otherwise
    Http::swap(new Factory);
    Http::fake(['huggingface.co/api/models/*' => Http::response($repo, $status)]);

    return app(HuggingFaceInspector::class)->inspect($source);
}

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true, 'ai.local.hf_token' => null, 'ai.local.models_path' => sys_get_temp_dir().'/ks-hf-'.bin2hex(random_bytes(4))]);
    $this->admin = User::factory()->create()->assignRole('Sistem Yöneticisi');
    $this->employee = User::factory()->create()->assignRole(RoleTemplates::defaultEmployeeRole());
    $this->provider = AiProvider::create(['name' => 'Yerel', 'driver' => 'local']);
});

afterEach(function () {
    foreach (glob(config('ai.local.models_path').'/*') ?: [] as $file) {
        @unlink($file);
    }
    @rmdir(config('ai.local.models_path'));
});

test('every way of writing a Hugging Face model is understood', function (string $source, array $expected) {
    expect(app(HuggingFaceInspector::class)->parse($source))->toBe($expected);
})->with([
    'plain name' => ['acme/Tiny-GGUF', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => null]],
    'name with quantization' => ['acme/Tiny-GGUF:Q5_K_M', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => 'Q5_K_M']],
    'model page' => ['https://huggingface.co/acme/Tiny-GGUF', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => null]],
    'model page, files tab' => ['https://huggingface.co/acme/Tiny-GGUF/tree/main', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => null]],
    'file page' => ['https://huggingface.co/acme/Tiny-GGUF/blob/main/Tiny-Q4_K_M.gguf', ['repo' => 'acme/Tiny-GGUF', 'file' => 'Tiny-Q4_K_M.gguf', 'quant' => null]],
    'download link' => ['https://huggingface.co/acme/Tiny-GGUF/resolve/main/Tiny-Q4_K_M.gguf?download=true', ['repo' => 'acme/Tiny-GGUF', 'file' => 'Tiny-Q4_K_M.gguf', 'quant' => null]],
    'short host' => ['hf.co/acme/Tiny-GGUF:Q8_0', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => 'Q8_0']],
    'ollama command from the model page' => ['ollama run hf.co/acme/Tiny-GGUF:Q4_K_M', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => 'Q4_K_M']],
    'llama-server command from the model page' => ['llama-server -hf acme/Tiny-GGUF:Q4_K_M', ['repo' => 'acme/Tiny-GGUF', 'file' => null, 'quant' => 'Q4_K_M']],
]);

test('anything that is not a Hugging Face model link is refused without contacting anyone', function (string $source) {
    Http::fake();

    $result = app(HuggingFaceInspector::class)->inspect($source);

    expect($result['ok'])->toBeFalse()->and($result['message'])->not->toBeEmpty();
    Http::assertNothingSent();
})->with([
    'other site' => ['https://evil.example.com/acme/Tiny-GGUF'],
    'internal address' => ['http://169.254.169.254/latest/meta-data'],
    'look-alike host' => ['https://huggingface.co.evil.example/acme/Tiny-GGUF'],
    'data set' => ['https://huggingface.co/datasets/acme/stuff'],
    'space' => ['https://huggingface.co/spaces/acme/demo'],
    'no repository' => ['https://huggingface.co/'],
    'just words' => ['bir model istiyorum'],
]);

test('a GGUF repository lists its single files with sizes and recommends Q4_K_M', function () {
    $result = inspected('https://huggingface.co/acme/Tiny-Instruct-GGUF', hfRepo([
        'README.md',
        ['rfilename' => 'Tiny-Instruct-Q8_0.gguf', 'size' => 8_100_000_000],
        ['rfilename' => 'Tiny-Instruct-Q4_K_M.gguf', 'size' => 4_700_000_000],
        ['rfilename' => 'Tiny-Instruct-Q2_K.gguf', 'size' => 2_900_000_000],
        ['rfilename' => 'Tiny-Instruct-f16.gguf', 'size' => 15_000_000_000],
    ]));

    expect($result['ok'])->toBeTrue()
        ->and($result['recommended'])->toBe('Tiny-Instruct-Q4_K_M.gguf')
        ->and(array_column($result['files'], 'file'))->toBe(['Tiny-Instruct-Q2_K.gguf', 'Tiny-Instruct-Q4_K_M.gguf', 'Tiny-Instruct-Q8_0.gguf', 'Tiny-Instruct-f16.gguf'])
        ->and($result['files'][1])->toMatchArray(['quant' => 'Q4_K_M', 'size_gb' => 4.7, 'ram_gb' => 7, 'warning' => null])
        ->and($result['files'][0]['warning'])->toContain('düşük kalite')
        ->and($result['files'][3]['warning'])->toContain('Sıkıştırılmamış')
        ->and($result['warnings'])->toBe([]);
});

test('a raw weights repository is refused and the GGUF edition is pointed to', function () {
    $result = inspected('acme/Tiny-Instruct', hfRepo(['config.json', 'model-00001-of-00002.safetensors', 'model-00002-of-00002.safetensors', 'tokenizer.json']));

    expect($result['ok'])->toBeFalse()->and($result['raw'])->toBeTrue()
        ->and($result['message'])->toContain('ham model')->toContain('GGUF')
        ->and($result['search_url'])->toStartWith('https://huggingface.co/models?search=');
});

test('a repository with no model files at all is refused', function () {
    $result = inspected('acme/Notes', hfRepo(['README.md']));

    expect($result['ok'])->toBeFalse()->and($result['raw'])->toBeFalse()->and($result['message'])->toContain('GGUF dosyası yok');
});

test('embedding, classifier and similar models are refused even as GGUF', function (array $extra, string $name) {
    $result = inspected('acme/Something-GGUF', hfRepo(['Something-Q4_K_M.gguf'], [...$extra, 'id' => $name]));

    expect($result['ok'])->toBeFalse()->and($result['message'])->toContain('sohbet/metin üretim modeli değil');
})->with([
    'embedding pipeline' => [['pipeline_tag' => 'feature-extraction'], 'acme/Something-GGUF'],
    'embedding by name' => [[], 'nomic-ai/nomic-embed-text-v1.5-GGUF'],
    'classifier' => [['pipeline_tag' => 'text-classification'], 'acme/Something-GGUF'],
]);

test('a gated model needs the access token, and warns when it has one', function () {
    $repo = hfRepo(['Tiny-Instruct-Q4_K_M.gguf'], ['gated' => 'manual']);

    expect(inspected('acme/Tiny-Instruct-GGUF', $repo))->ok->toBeFalse()->message->toContain('HF_TOKEN');

    config(['ai.local.hf_token' => 'hf_test']);
    $withToken = inspected('acme/Tiny-Instruct-GGUF', $repo);
    expect($withToken['ok'])->toBeTrue()->and(implode(' ', $withToken['warnings']))->toContain('lisans onayı');
});

test('split files are left out and an all-split model is explained', function () {
    $mixed = inspected('acme/Tiny-Instruct-GGUF', hfRepo(['Tiny-Instruct-Q4_K_M-00001-of-00002.gguf', 'Tiny-Instruct-Q4_K_M-00002-of-00002.gguf', 'Tiny-Instruct-Q2_K.gguf', 'mmproj-Tiny-f16.gguf']));
    expect($mixed['ok'])->toBeTrue()->and(array_column($mixed['files'], 'file'))->toBe(['Tiny-Instruct-Q2_K.gguf'])
        ->and(implode(' ', $mixed['warnings']))->toContain('çok parçalı')->toContain('görüntü');

    $onlySplit = inspected('acme/Big-Instruct-GGUF', hfRepo(['Big-Q4_K_M-00001-of-00003.gguf', 'Big-Q4_K_M-00002-of-00003.gguf', 'Big-Q4_K_M-00003-of-00003.gguf']));
    expect($onlySplit['ok'])->toBeFalse()->and($onlySplit['message'])->toContain('birden çok parçaya');
});

test('a base model gets a warning, an instruct one does not', function () {
    $base = inspected('acme/Tiny-GGUF', hfRepo(['Tiny-Q4_K_M.gguf'], ['id' => 'acme/Tiny-GGUF']));
    expect($base['ok'])->toBeTrue()->and(implode(' ', $base['warnings']))->toContain('temel (base) model');
});

test('a link to one file preselects it, and a file that is not there is refused', function () {
    $repo = hfRepo(['Tiny-Instruct-Q4_K_M.gguf', 'Tiny-Instruct-Q8_0.gguf']);

    $chosen = inspected('https://huggingface.co/acme/Tiny-Instruct-GGUF/blob/main/Tiny-Instruct-Q8_0.gguf', $repo);
    expect($chosen['ok'])->toBeTrue()->and($chosen['recommended'])->toBe('Tiny-Instruct-Q8_0.gguf');

    $missing = inspected('https://huggingface.co/acme/Tiny-Instruct-GGUF/blob/main/Yok.gguf', $repo);
    expect($missing['ok'])->toBeFalse()->and($missing['message'])->toContain('Yok.gguf');
});

test('a quantization written in the name is the recommended file', function () {
    $result = inspected('acme/Tiny-Instruct-GGUF:Q8_0', hfRepo(['Tiny-Instruct-Q4_K_M.gguf', 'Tiny-Instruct-Q8_0.gguf']));

    expect($result['recommended'])->toBe('Tiny-Instruct-Q8_0.gguf');
});

test('a missing repository and an unreachable Hugging Face are reported', function () {
    expect(inspected('acme/Yok-GGUF', [], 404))->ok->toBeFalse()->message->toContain('bulunamadı');
    expect(inspected('acme/Yok-GGUF', [], 503))->ok->toBeFalse()->message->toContain('ulaşılamadı');
});

test('the check is an admin-only endpoint of the built-in local service', function () {
    Http::fake(['huggingface.co/api/models/*' => Http::response(hfRepo(['Tiny-Instruct-Q4_K_M.gguf']))]);
    $external = AiProvider::create(['name' => 'Harici', 'driver' => 'ollama', 'base_url' => 'http://localhost:11434']);

    $this->actingAs($this->employee)->postJson(route('ai-provider.local-models.inspect', $this->provider), ['source' => 'acme/Tiny-Instruct-GGUF'])->assertForbidden();
    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.inspect', $external), ['source' => 'acme/Tiny-Instruct-GGUF'])->assertNotFound();
    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.inspect', $this->provider), [])->assertStatus(422);
    $this->actingAs($this->admin)->postJson(route('ai-provider.local-models.inspect', $this->provider), ['source' => 'acme/Tiny-Instruct-GGUF'])
        ->assertOk()->assertJsonPath('ok', true)->assertJsonPath('recommended', 'Tiny-Instruct-Q4_K_M.gguf');
});

test('the file chosen after the check is the one that gets downloaded', function () {
    $body = 'GGUF'.str_repeat('x', 100);
    Http::fake([
        'huggingface.co/api/models/acme/Tiny-Instruct-GGUF' => Http::response(hfRepo(['Tiny-Instruct-Q4_K_M.gguf', 'Tiny-Instruct-Q4_K_S.gguf'])),
        'huggingface.co/acme/Tiny-Instruct-GGUF/resolve/main/Tiny-Instruct-Q4_K_S.gguf' => Http::response($body, 200, ['Content-Length' => strlen($body)]),
    ]);

    app(LocalModelDownloader::class)->pull('acme/Tiny-Instruct-GGUF:Tiny-Instruct-Q4_K_S.gguf');

    expect(app(LocalModelDownloader::class)->states()['acme/Tiny-Instruct-GGUF:Tiny-Instruct-Q4_K_S.gguf'])->status->toBe('done')
        ->and(app(LocalModelStore::class)->ids())->toBe(['Tiny-Instruct-Q4_K_S']);
});

test('the commands that start programs detached are built per platform', function () {
    // every descriptor above 2 is closed first, then the program starts detached
    expect(DetachedProcess::unixCommand(['/opt/llama server/llama-server', '-m', '/m/a b.gguf'], '/logs/s.log', '/usr/bin/setsid'))
        ->toStartWith('for f in /dev/fd/*;')
        ->toEndWith(" '/usr/bin/setsid' nohup '/opt/llama server/llama-server' '-m' '/m/a b.gguf' > '/logs/s.log' 2>&1 & echo $!")
        ->and(DetachedProcess::unixCommand(['php', 'artisan'], null, null))->toEndWith("  nohup 'php' 'artisan' > '/dev/null' 2>&1 & echo $!");

    $script = DetachedProcess::windowsScript(['C:\\llama cpp\\llama-server.exe', '-m', 'D:\\modeller\\Qwen 7B.gguf', '--alias', 'Qwen-7B', '--port', '8188'], 'C:\\app\\storage\\server.log', 'C:\\app\\storage');
    expect($script)->toBe("(Start-Process -FilePath 'C:\\llama cpp\\llama-server.exe' -WindowStyle Hidden -PassThru -ArgumentList '-m \"D:\\modeller\\Qwen 7B.gguf\" --alias Qwen-7B --port 8188' -RedirectStandardOutput 'C:\\app\\storage\\server.log' -RedirectStandardError 'C:\\app\\storage\\server.log.err' -WorkingDirectory 'C:\\app\\storage').Id")
        ->and(DetachedProcess::windowsScript(["C:\\Users\\O'Brien\\php.exe"], null, null))->toBe("(Start-Process -FilePath 'C:\\Users\\O''Brien\\php.exe' -WindowStyle Hidden -PassThru).Id");
});

test('a detached process is started, found alive and stopped', function () {
    if (DetachedProcess::isWindows()) {
        $this->markTestSkipped('Uses a POSIX program.');
    }
    $process = new DetachedProcess;

    $pid = $process->start(['sleep', '60']);

    expect($pid)->toBeGreaterThan(0)->and($process->alive($pid))->toBeTrue();
    $process->kill($pid);
    for ($i = 0; $i < 30 && $process->alive($pid); $i++) {
        usleep(100000);
    }
    expect($process->alive($pid))->toBeFalse()->and($process->alive(0))->toBeFalse();
});

test('a process id of zero or less is never signalled', function () {
    // kill(0) would signal the whole process group of this test run, kill(-1) every process of the user
    $process = new DetachedProcess;

    $process->kill(0);
    $process->kill(-1, force: true);

    expect(true)->toBeTrue();
});

test('a detached process starts even when the caller holds a descriptor above 9 open, as CI runners and web servers do', function () {
    if (DetachedProcess::isWindows() || ! is_dir('/proc/self/fd')) {
        $this->markTestSkipped('Needs /proc.');
    }

    // dash cannot name a descriptor above 9: closing one used to end the shell before the program started (pid 0)
    $open = [];
    for ($i = 0; $i < 14; $i++) {
        $open[] = fopen('/dev/null', 'r');
    }
    $process = new DetachedProcess;
    $pid = $process->start(['sleep', '60']);
    $process->kill($pid);
    array_map('fclose', $open);

    expect($pid)->toBeGreaterThan(0);
});

test('a detached process does not inherit the descriptors of the web server that started it', function () {
    if (DetachedProcess::isWindows() || ! is_dir('/proc/self/fd')) {
        $this->markTestSkipped('Needs /proc.');
    }

    // stands for the listening socket of "php artisan serve": open here, not marked close-on-exec
    $listener = stream_socket_server('tcp://127.0.0.1:0');
    $process = new DetachedProcess;
    $pid = $process->start(['sleep', '60']);

    $open = $pid > 0 ? array_map(fn ($link) => @readlink($link), glob("/proc/{$pid}/fd/*") ?: []) : [];
    $process->kill($pid);
    fclose($listener);

    expect($pid)->toBeGreaterThan(0)->and(array_filter($open, fn ($target) => is_string($target) && str_starts_with($target, 'socket:')))->toBe([]);
});

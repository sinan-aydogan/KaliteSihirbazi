<?php

namespace App\Services\Ai\Local;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * The built-in local model engine: llama.cpp's "llama-server", started and stopped by the app.
 *
 * It listens on 127.0.0.1 only and serves one model at a time through an OpenAI-compatible API.
 * It is started on demand when an agent needs a model (and restarted when a different model is
 * asked for), so nothing runs, or uses memory, until a local analysis is requested.
 *
 * A second, independent instance (its own port, state and lock) serves the embedding model that turns
 * document passages and questions into vectors (see Rag\Embedder), so a document search never makes the
 * chat model unload (and the other way round).
 *
 * The program itself is downloaded by the app from llama.cpp's official releases on GitHub
 * (install()); a ready-made one (a GPU build, say) can be pointed at with LOCAL_AI_BINARY instead.
 * Works on Linux, macOS and Windows (see DetachedProcess).
 */
class LlamaEngine
{
    private const INSTALL_STATE_KEY = 'ai-local:engine-install';

    private const STALE_AFTER_SECONDS = 120;

    public function __construct(private readonly LocalModelStore $store, private readonly FileDownloader $files, private readonly DetachedProcess $process) {}

    public const CHAT = 'chat';

    public const EMBEDDING = 'embedding';

    public function baseUrl(string $role = self::CHAT): string
    {
        return 'http://127.0.0.1:'.$this->port($role).'/v1';
    }

    private function port(string $role): int
    {
        return $role === self::EMBEDDING ? (int) config('ai.local.embedding_port') : (int) config('ai.local.port');
    }

    /** Path of an executable llama-server: the configured one, the one this app installed, or one on the PATH. */
    public function binary(): ?string
    {
        $configured = config('ai.local.binary');
        if (filled($configured)) {
            return is_executable((string) $configured) ? (string) $configured : null;
        }

        $installed = $this->installedBinary();
        if ($installed !== null && is_executable($installed)) {
            return $installed;
        }

        return (new ExecutableFinder)->find('llama-server');
    }

    /** Which official release archive fits this machine, e.g. "ubuntu-x64"; null when none does. */
    public function platformAsset(): ?string
    {
        $arch = strtolower(php_uname('m'));

        return match (PHP_OS_FAMILY) {
            'Linux' => match (true) {
                in_array($arch, ['x86_64', 'amd64'], true) => 'ubuntu-x64',
                in_array($arch, ['aarch64', 'arm64'], true) => 'ubuntu-arm64',
                default => null,
            },
            'Darwin' => in_array($arch, ['arm64', 'aarch64'], true) ? 'macos-arm64' : null,
            // the plain CPU build: it runs on any machine; GPU builds are installed by hand (LOCAL_AI_BINARY)
            'Windows' => match (true) {
                in_array($arch, ['x86_64', 'amd64', 'x64'], true) => 'win-cpu-x64',
                in_array($arch, ['aarch64', 'arm64'], true) => 'win-cpu-arm64',
                default => null,
            },
            default => null,
        };
    }

    /** @return array{installed: bool, binary: ?string, supported: bool, running: bool, model: ?string, embedding_running: bool, embedding_model: ?string, install: ?array<string, mixed>} */
    public function status(): array
    {
        $state = $this->readState();
        $running = $state !== null && $this->alive($state['pid']);
        $embedding = $this->readState(self::EMBEDDING);
        $embeddingRunning = $embedding !== null && $this->alive($embedding['pid']);

        return [
            'installed' => $this->binary() !== null,
            'binary' => $this->binary(),
            'supported' => $this->platformAsset() !== null || filled(config('ai.local.binary')),
            'running' => $running,
            'model' => $running ? $state['model'] : null,
            'embedding_running' => $embeddingRunning,
            'embedding_model' => $embeddingRunning ? $embedding['model'] : null,
            'install' => $this->installState(),
        ];
    }

    /**
     * The model servers that are up right now (chat / embedding), for the header widget.
     *
     * @return list<array{role: string, model: string, pid: int, port: int, started_at: ?int, memory_mb: ?int}>
     */
    public function services(): array
    {
        $services = [];
        foreach ([self::CHAT, self::EMBEDDING] as $role) {
            $state = $this->readState($role);
            if ($state === null || ! $this->alive($state['pid'])) {
                continue;
            }
            $services[] = [
                'role' => $role,
                'model' => $state['model'],
                'pid' => $state['pid'],
                'port' => $this->port($role),
                'started_at' => $state['started_at'],
                'memory_mb' => $this->memoryMb($state['pid']),
            ];
        }

        return $services;
    }

    /** Resident memory of a process in MB; only known on Linux (/proc). */
    private function memoryMb(int $pid): ?int
    {
        $status = @file_get_contents("/proc/{$pid}/status");
        if ($status !== false && preg_match('/^VmRSS:\s+(\d+)\s*kB/m', $status, $match)) {
            return (int) round(((int) $match[1]) / 1024);
        }

        return null;
    }

    /**
     * Downloads and unpacks the newest llama.cpp release for this machine. Blocks until done;
     * called by the "ai:install-engine" command in a detached process. The state is "done" or "failed".
     */
    public function install(): void
    {
        $this->putInstallState(['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'Sürüm aranıyor']);

        try {
            $suffix = $this->platformAsset();
            if ($suffix === null) {
                throw new RuntimeException('Bu platformda motor otomatik kurulamıyor. llama.cpp\'nin llama-server programını kurup yolunu LOCAL_AI_BINARY ile verin.');
            }

            [$url, $name] = $this->findReleaseAsset($suffix);
            $directory = $this->enginePath();
            if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
                throw new RuntimeException("Motor klasörü oluşturulamadı: {$directory}");
            }

            $archive = $directory.'/'.$name;
            $this->putInstallState(['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'İndiriliyor']);
            $this->files->download($url, $archive, fn (int $completed, int $total) => $this->putInstallState(['status' => 'pulling', 'completed' => $completed, 'total' => $total, 'message' => 'İndiriliyor']));

            $this->putInstallState(['status' => 'pulling', 'completed' => 1, 'total' => 1, 'message' => 'Açılıyor']);
            $this->stop();
            $target = $directory.'/current';
            $this->removeDirectory($target);
            mkdir($target, 0775, true);

            // the system's tar streams to disk (PharData would unpack the whole archive in memory: hundreds of MB);
            // it reads .tar.gz everywhere and .zip on macOS and Windows 10+ (bsdtar)
            $extract = new Process(['tar', '-xf', $archive, '-C', $target]);
            $extract->setTimeout(300)->run();
            if (! $extract->isSuccessful()) {
                throw new RuntimeException('Motor paketi açılamadı: '.mb_substr(trim($extract->getErrorOutput()), -300));
            }
            @unlink($archive);

            $server = $this->installedBinary();
            if ($server === null) {
                throw new RuntimeException('İndirilen pakette llama-server bulunamadı.');
            }
            if (! DetachedProcess::isWindows()) {
                chmod($server, 0755);
            }

            $this->putInstallState(['status' => 'done', 'completed' => 1, 'total' => 1, 'message' => null]);
        } catch (Throwable $e) {
            $this->putInstallState(['status' => 'failed', 'message' => $e instanceof RuntimeException ? $e->getMessage() : 'Motor kurulamadı: '.$e->getMessage()]);
        }
    }

    /** The install process died without reporting (fatal error, killed): do not leave the page waiting for it. */
    public function failInstallIfUnfinished(string $reason): void
    {
        if (($this->installState()['status'] ?? null) === 'pulling') {
            $this->putInstallState(['status' => 'failed', 'message' => $reason]);
        }
    }

    public function markInstallQueued(): void
    {
        $this->putInstallState(['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'Sırada']);
    }

    /** @return array{status: string, completed: int, total: int, message: ?string}|null */
    public function installState(): ?array
    {
        $state = Cache::get(self::INSTALL_STATE_KEY);
        if (! is_array($state)) {
            return null;
        }
        if ($state['status'] === 'pulling' && now()->timestamp - ($state['updated_at'] ?? 0) > self::STALE_AFTER_SECONDS) {
            $state = ['status' => 'failed', 'message' => 'Kurulum işlemi yanıt vermiyor; yeniden deneyin.'];
        }

        return ['status' => $state['status'], 'completed' => (int) ($state['completed'] ?? 0), 'total' => (int) ($state['total'] ?? 0), 'message' => $state['message'] ?? null];
    }

    /**
     * Makes sure the engine is up and serving $model, starting (or restarting it for a different model),
     * and returns the OpenAI-compatible base URL to send requests to.
     */
    public function ensureRunning(string $model): string
    {
        return $this->serve($model, self::CHAT);
    }

    /** The same for the embedding model: its own server process, started with embeddings switched on. */
    public function ensureEmbeddingRunning(string $model): string
    {
        return $this->serve($model, self::EMBEDDING);
    }

    private function serve(string $model, string $role): string
    {
        if ($this->binary() === null) {
            throw new RuntimeException('Yerel model motoru kurulu değil. Ayarlar > AI Servisleri > "Yerel Modelleri Yönet" bölümünden motoru kurun.');
        }
        if (! $this->store->has($model)) {
            throw new RuntimeException("\"{$model}\" modeli indirilmemiş. Ayarlar > AI Servisleri > \"Yerel Modelleri Yönet\" bölümünden indirin.");
        }

        return Cache::lock($role === self::EMBEDDING ? 'ai-local:engine-embedding' : 'ai-local:engine', 300)->block(240, function () use ($model, $role): string {
            $state = $this->readState($role);
            if ($state !== null && $this->alive($state['pid'])) {
                if ($state['model'] === $model && $this->healthy($role)) {
                    return $this->baseUrl($role);
                }
                $this->stop($role);
            }

            $this->start($model, $role);

            return $this->baseUrl($role);
        });
    }

    public function stop(string $role = self::CHAT): void
    {
        $state = $this->readState($role);
        if ($state === null) {
            return;
        }

        if ($this->alive($state['pid'])) {
            $this->process->kill($state['pid']);
            for ($i = 0; $i < 50 && $this->alive($state['pid']); $i++) {
                usleep(100000);
            }
            if ($this->alive($state['pid'])) {
                $this->process->kill($state['pid'], force: true);
            }
        }

        @unlink($this->statePath($role));
    }

    private function start(string $model, string $role): void
    {
        $directory = $this->enginePath();
        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException("Motor klasörü oluşturulamadı: {$directory}");
        }
        $log = $directory.($role === self::EMBEDDING ? '/server-embedding.log' : '/server.log');

        $pid = $this->process->start([
            (string) $this->binary(),
            '-m', $this->store->path($model),
            '--alias', $model,
            '--host', '127.0.0.1',
            '--port', (string) $this->port($role),
            ...($role === self::EMBEDDING
                // passages are short: a small window and batch keep the memory use low
                ? ['--embedding', '-c', (string) (int) config('ai.local.embedding_context'), '-b', (string) (int) config('ai.local.embedding_context'), '-ub', (string) (int) config('ai.local.embedding_context')]
                : ['-c', (string) (int) config('ai.local.context')]),
        ], $log, $directory);
        if ($pid <= 0) {
            throw new RuntimeException('Yerel model motoru başlatılamadı.');
        }

        file_put_contents($this->statePath($role), json_encode(['pid' => $pid, 'model' => $model, 'started_at' => time()]));

        // loading a multi-GB model takes a while: wait until the server reports it is ready
        $deadline = time() + (int) config('ai.local.startup_timeout');
        while (time() < $deadline) {
            if (! $this->alive($pid)) {
                @unlink($this->statePath($role));
                throw new RuntimeException('Yerel model motoru başlayamadı: '.$this->logTail($log));
            }
            if ($this->healthy($role)) {
                return;
            }
            sleep(1);
        }

        $this->stop($role);
        throw new RuntimeException('Yerel model motoru zamanında hazır olmadı (model yüklenemedi veya bellek yetersiz). Daha küçük bir model deneyin.');
    }

    private function healthy(string $role = self::CHAT): bool
    {
        try {
            return Http::timeout(2)->get('http://127.0.0.1:'.$this->port($role).'/health')->successful();
        } catch (Throwable) {
            return false;
        }
    }

    private function alive(int $pid): bool
    {
        return $this->process->alive($pid);
    }

    /** @return array{pid: int, model: string, started_at: ?int}|null */
    private function readState(string $role = self::CHAT): ?array
    {
        $path = $this->statePath($role);
        $raw = is_file($path) ? @file_get_contents($path) : false;
        $state = $raw ? json_decode($raw, true) : null;

        return is_array($state) && isset($state['pid'], $state['model'])
            ? ['pid' => (int) $state['pid'], 'model' => (string) $state['model'], 'started_at' => isset($state['started_at']) ? (int) $state['started_at'] : null]
            : null;
    }

    private function statePath(string $role = self::CHAT): string
    {
        return $this->enginePath().($role === self::EMBEDDING ? '/server-embedding.json' : '/server.json');
    }

    private function enginePath(): string
    {
        return rtrim((string) config('ai.local.engine_path'), '/');
    }

    private function logTail(string $log): string
    {
        // Windows keeps stderr in a second file
        $text = trim((string) @file_get_contents($log).' '.(string) @file_get_contents($log.'.err'));

        return $text === '' ? 'günlükte ayrıntı yok.' : mb_substr($text, -500);
    }

    /** The llama-server this app installed (anywhere below engine_path/current: archives differ in whether they have a top folder). */
    private function installedBinary(): ?string
    {
        $directory = $this->enginePath().'/current';
        if (! is_dir($directory)) {
            return null;
        }

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (in_array($file->getFilename(), ['llama-server', 'llama-server.exe'], true)) {
                return $file->getPathname();
            }
        }

        return null;
    }

    /** @return array{0: string, 1: string} [download url, file name] */
    private function findReleaseAsset(string $suffix): array
    {
        $response = Http::withHeaders(['Accept' => 'application/vnd.github+json', 'User-Agent' => 'KaliteSihirbazi'])->timeout(30)
            ->get('https://api.github.com/repos/ggml-org/llama.cpp/releases', ['per_page' => 15]);
        if ($response->failed()) {
            throw new RuntimeException("llama.cpp sürümleri alınamadı ({$response->status()}); GitHub'a erişimi kontrol edin.");
        }

        foreach ((array) $response->json() as $release) {
            foreach ((array) ($release['assets'] ?? []) as $asset) {
                $name = (string) ($asset['name'] ?? '');
                if (preg_match('/^llama-b\d+-bin-'.preg_quote($suffix, '/').'\.(tar\.gz|zip)$/', $name) === 1) {
                    return [(string) $asset['browser_download_url'], $name];
                }
            }
        }

        throw new RuntimeException('Bu makine için hazır bir llama.cpp paketi bulunamadı.');
    }

    private function removeDirectory(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        foreach (scandir($directory) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $directory.'/'.$entry;
            is_dir($path) && ! is_link($path) ? $this->removeDirectory($path) : @unlink($path);
        }
        @rmdir($directory);
    }

    /** @param  array<string, mixed>  $state */
    private function putInstallState(array $state): void
    {
        Cache::put(self::INSTALL_STATE_KEY, [...$state, 'updated_at' => now()->timestamp], 86400);
    }
}

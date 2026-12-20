<?php

namespace App\Services\Ai\Local;

use App\Services\Ai\Rag\KnowledgeIndexer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Downloads models from Hugging Face into the model folder, keeping the progress
 * in the cache. A download takes minutes, so it never runs inside a web request:
 * the "ai:pull-model" command calls pull() in a detached process and the settings
 * page polls states(). Every state is keyed by the "spec" the user asked for:
 * a catalog id, or "user/repo[:QUANT]" for any other GGUF repository.
 */
class LocalModelDownloader
{
    /** A "pulling" state not refreshed for this long means its process died. */
    private const STALE_AFTER_SECONDS = 120;

    private const STATE_TTL_SECONDS = 86400;

    private const INDEX_KEY = 'ai-local:pulls';

    public function __construct(private readonly LocalModelStore $store, private readonly FileDownloader $files) {}

    /** Validates a spec before anything is started. */
    public static function isValidSpec(string $spec): bool
    {
        return LocalModelCatalog::find($spec) !== null || LocalModelCatalog::parseRepoSpec($spec) !== null;
    }

    /** The download process died without reporting (fatal error, killed): do not leave the page waiting for it. */
    public function failIfUnfinished(string $spec, string $reason): void
    {
        if (($this->states()[$spec]['status'] ?? null) === 'pulling') {
            $this->putState($spec, ['status' => 'failed', 'message' => $reason]);
        }
    }

    public function pull(string $spec): void
    {
        $this->remember($spec);
        $this->putState($spec, ['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'Başlatılıyor']);

        try {
            ['id' => $id, 'repo' => $repo, 'file' => $file] = $this->resolve($spec);
            $this->putState($spec, ['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'İndiriliyor']);

            $this->files->download(
                LocalModelCatalog::url($repo, $file),
                $this->store->path($id),
                fn (int $completed, int $total) => $this->putState($spec, ['status' => 'pulling', 'completed' => $completed, 'total' => $total, 'message' => 'İndiriliyor']),
                filled(config('ai.local.hf_token')) ? ['Authorization' => 'Bearer '.config('ai.local.hf_token')] : [],
            );

            if (! $this->isGguf($this->store->path($id))) {
                $this->store->delete($id);
                throw new RuntimeException('İndirilen dosya geçerli bir GGUF modeli değil.');
            }

            $size = (int) filesize($this->store->path($id));
            $this->putState($spec, ['status' => 'done', 'completed' => $size, 'total' => $size, 'message' => null]);

            // documents indexed for keywords only so far get their vectors now that the embedding model is there
            if (LocalModelCatalog::isEmbedding($id)) {
                try {
                    app(KnowledgeIndexer::class)->reindexDefaultMode();
                } catch (Throwable $e) {
                    report($e);
                }
            }
        } catch (Throwable $e) {
            $this->putState($spec, ['status' => 'failed', 'message' => $e instanceof RuntimeException ? $e->getMessage() : 'İndirme başarısız: '.$e->getMessage()]);
        }
    }

    /**
     * @return array{id: string, repo: string, file: string}
     */
    public function resolve(string $spec): array
    {
        if ($model = LocalModelCatalog::find($spec)) {
            return ['id' => $model['id'], 'repo' => $model['repo'], 'file' => LocalModelCatalog::file($model['id'])];
        }

        $parsed = LocalModelCatalog::parseRepoSpec($spec);
        if (! $parsed) {
            throw new RuntimeException('Geçersiz model adı. "kullanıcı/depo" veya "kullanıcı/depo:Q4_K_M" biçiminde bir Hugging Face GGUF deposu girin.');
        }

        $response = Http::timeout(30)->get("https://huggingface.co/api/models/{$parsed['repo']}");
        if ($response->status() === 404) {
            throw new RuntimeException("Hugging Face'te {$parsed['repo']} deposu bulunamadı.");
        }
        if ($response->failed()) {
            throw new RuntimeException("Hugging Face'e ulaşılamadı ({$response->status()}).");
        }

        $files = collect((array) $response->json('siblings'))->pluck('rfilename')
            ->filter(fn ($name) => is_string($name) && str_ends_with(strtolower($name), '.gguf') && ! str_contains($name, '/'))
            ->filter(fn (string $name) => str_ends_with(strtolower($parsed['quant']), '.gguf')
                ? strcasecmp($name, $parsed['quant']) === 0 // "repo:Exact-File-Name.gguf", as chosen after the link check
                : stripos($name, $parsed['quant']) !== false);

        $single = $files->reject(fn (string $name) => preg_match('/-\d{5}-of-\d{5}/', $name) === 1);
        if ($single->isEmpty()) {
            throw new RuntimeException($files->isNotEmpty()
                ? 'Bu model birden çok parçaya bölünmüş; tek dosyalı bir sürüm seçin (ör. daha küçük bir kuantizasyon).'
                : "{$parsed['repo']} deposunda {$parsed['quant']} kuantizasyonlu bir GGUF dosyası yok.");
        }

        $file = $single->sortBy(fn (string $name) => strlen($name))->first();
        $id = substr($file, 0, -5);
        if (! LocalModelCatalog::isValidId($id)) {
            throw new RuntimeException('Dosya adı desteklenmiyor: '.$file);
        }

        return ['id' => $id, 'repo' => $parsed['repo'], 'file' => $file];
    }

    /**
     * Current state of every download recently requested.
     *
     * @return array<string, array{status: string, completed: int, total: int, message: ?string}>
     */
    public function states(): array
    {
        $states = [];
        foreach ((array) Cache::get(self::INDEX_KEY, []) as $spec) {
            $state = Cache::get($this->stateKey($spec));
            if (! is_array($state)) {
                continue;
            }
            if ($state['status'] === 'pulling' && now()->timestamp - ($state['updated_at'] ?? 0) > self::STALE_AFTER_SECONDS) {
                $state = ['status' => 'failed', 'message' => 'İndirme işlemi yanıt vermiyor; yeniden deneyin (kaldığı yerden devam eder).'];
            }
            $states[$spec] = ['status' => $state['status'], 'completed' => (int) ($state['completed'] ?? 0), 'total' => (int) ($state['total'] ?? 0), 'message' => $state['message'] ?? null];
        }

        return $states;
    }

    public function isPulling(string $spec): bool
    {
        return ($this->states()[$spec]['status'] ?? null) === 'pulling';
    }

    /** Marks the download as queued, so a second click is refused before the process has started. */
    public function markQueued(string $spec): void
    {
        $this->remember($spec);
        $this->putState($spec, ['status' => 'pulling', 'completed' => 0, 'total' => 0, 'message' => 'Sırada']);
    }

    private function isGguf(string $path): bool
    {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            return false;
        }
        $magic = fread($handle, 4);
        fclose($handle);

        return $magic === 'GGUF';
    }

    /** @param  array<string, mixed>  $state */
    private function putState(string $spec, array $state): void
    {
        Cache::put($this->stateKey($spec), [...$state, 'updated_at' => now()->timestamp], self::STATE_TTL_SECONDS);
    }

    private function remember(string $spec): void
    {
        $index = (array) Cache::get(self::INDEX_KEY, []);
        if (! in_array($spec, $index, true)) {
            $index[] = $spec;
            Cache::put(self::INDEX_KEY, array_slice($index, -30), self::STATE_TTL_SECONDS);
        }
    }

    private function stateKey(string $spec): string
    {
        return 'ai-local:pull:'.sha1($spec);
    }
}

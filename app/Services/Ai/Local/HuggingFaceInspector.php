<?php

namespace App\Services\Ai\Local;

use Illuminate\Support\Facades\Http;

/**
 * Looks at a Hugging Face link (or "user/repo[:QUANT]") BEFORE anything is downloaded and says
 * whether the model can run on the built-in engine, which files of it can be chosen, and what
 * to watch out for. Only huggingface.co is ever contacted; any other address is refused.
 *
 * The engine (llama.cpp) runs one kind of file: a single GGUF holding a text-generation model.
 * "Raw" repositories (safetensors / PyTorch weights, what most model pages are) cannot be run:
 * the message then says so and points to the GGUF edition people usually publish next to them.
 */
class HuggingFaceInspector
{
    /** Pipelines that are not chat/text generation: embeddings, classifiers, speech, image models ... */
    private const UNSUITABLE_PIPELINES = [
        'feature-extraction', 'sentence-similarity', 'fill-mask', 'text-classification', 'token-classification',
        'zero-shot-classification', 'question-answering', 'automatic-speech-recognition', 'text-to-speech', 'text-to-image',
        'image-classification', 'object-detection', 'image-segmentation', 'translation', 'summarization', 'reinforcement-learning',
    ];

    /** Quantizations in the order they are recommended. */
    private const PREFERRED_QUANTS = ['Q4_K_M', 'Q4_K_S', 'Q5_K_M', 'Q5_K_S', 'Q6_K', 'Q4_0', 'Q8_0', 'Q3_K_M'];

    /**
     * @return array{
     *     ok: bool, repo: ?string, message: ?string, raw: bool, search_url: ?string, warnings: list<string>,
     *     files: list<array{file: string, quant: ?string, size_gb: ?float, ram_gb: ?int, warning: ?string}>,
     *     recommended: ?string, url: ?string
     * }
     */
    public function inspect(string $source): array
    {
        $parsed = $this->parse($source);
        if (isset($parsed['error'])) {
            return $this->fail($parsed['error']);
        }
        ['repo' => $repo, 'file' => $wantedFile, 'quant' => $wantedQuant] = $parsed;

        $request = Http::timeout(30)->withHeaders(filled(config('ai.local.hf_token')) ? ['Authorization' => 'Bearer '.config('ai.local.hf_token')] : []);
        try {
            $response = $request->get("https://huggingface.co/api/models/{$repo}", ['blobs' => 'true']);
        } catch (\Throwable) {
            return $this->fail("Hugging Face'e ulaşılamadı; sunucunun internet erişimini kontrol edin.", $repo);
        }

        if ($response->status() === 404 || $response->status() === 401) {
            return $this->fail("Hugging Face'te \"{$repo}\" adlı bir model deposu bulunamadı (ya da özel). Bağlantıyı kontrol edin.", $repo);
        }
        if ($response->failed()) {
            return $this->fail("Hugging Face'e ulaşılamadı ({$response->status()}).", $repo);
        }

        $model = (array) $response->json();
        $name = (string) ($model['id'] ?? $repo);
        $siblings = collect((array) ($model['siblings'] ?? []))->filter(fn ($file) => is_array($file) && is_string($file['rfilename'] ?? null));
        $tags = array_map('strtolower', array_filter((array) ($model['tags'] ?? []), 'is_string'));
        $pipeline = (string) ($model['pipeline_tag'] ?? '');
        $warnings = [];

        $gated = ($model['gated'] ?? false) !== false;
        if ($gated && blank(config('ai.local.hf_token'))) {
            return $this->fail("Bu model erişime kapalı (gated): Hugging Face'te oturum açıp lisansını onaylamanız ve sunucuya bir erişim anahtarı (HF_TOKEN) tanımlamanız gerekir. Lisans onayı gerektirmeyen bir GGUF sürümü tercih etmek daha kolaydır.", $repo);
        }
        if ($gated) {
            $warnings[] = 'Bu model lisans onayı gerektiriyor; indirme ancak HF_TOKEN ile yapılan hesabın lisansı onaylamış olmasıyla çalışır.';
        }

        if (in_array($pipeline, self::UNSUITABLE_PIPELINES, true) || preg_match('/(^|[-_\/])(embed|embedding|rerank|bge|e5)([-_]|$)/i', $name) === 1) {
            return $this->fail("Bu bir sohbet/metin üretim modeli değil ({$pipeline}: ".($pipeline ?: 'embedding/sınıflandırma').'); ajanlar bu tür modellerle çalışamaz.', $repo);
        }

        $all = $siblings->pluck('rfilename');
        $ggufRoot = $all->filter(fn (string $file) => str_ends_with(strtolower($file), '.gguf') && ! str_contains($file, '/'));

        if ($ggufRoot->isEmpty()) {
            if ($all->contains(fn (string $file) => str_ends_with(strtolower($file), '.gguf'))) {
                return $this->fail('Bu depoda GGUF dosyaları alt klasörlerde; yalnızca depo kök dizinindeki dosyalar desteklenir. Tek dosyalı başka bir GGUF deposu seçin.', $repo);
            }
            $raw = $all->contains(fn (string $file) => preg_match('/\.(safetensors|bin|pt|pth|ckpt|h5|onnx)$/i', $file) === 1);

            return [...$this->fail($raw
                ? 'Bu depo ham model ağırlıkları (safetensors / PyTorch) içeriyor; yerel motor yalnızca GGUF dosyalarını çalıştırır. Aynı modelin GGUF sürümünü bulun: Hugging Face\'te model adını "GGUF" ile aratın (ör. bartowski, unsloth, lmstudio-community veya modeli yayınlayanın kendi "-GGUF" deposu).'
                : 'Bu depoda GGUF dosyası yok; yerel motor yalnızca GGUF modelleri çalıştırır.', $repo),
                'raw' => $raw,
                'search_url' => 'https://huggingface.co/models?'.http_build_query(['search' => preg_replace('/[-_ ]?gguf$/i', '', basename($repo)).' GGUF']),
            ];
        }

        $usable = $ggufRoot->reject(fn (string $file) => stripos($file, 'mmproj') !== false);
        $split = $usable->filter(fn (string $file) => preg_match('/-\d{5}-of-\d{5}/', $file) === 1);
        $usable = $usable->reject(fn (string $file) => $split->contains($file));

        if ($usable->isEmpty()) {
            return $this->fail($split->isNotEmpty()
                ? 'Bu modelin tüm sürümleri birden çok parçaya bölünmüş; şimdilik yalnızca tek dosyalı GGUF desteklenir. Daha küçük bir kuantizasyon ya da başka bir yayıncının tek dosyalı sürümünü seçin.'
                : 'Bu depodaki GGUF dosyaları yalnızca görüntü eşleştirme (mmproj) dosyaları; çalıştırılabilir bir model yok.', $repo);
        }
        if ($split->isNotEmpty()) {
            $warnings[] = 'Bazı sürümler çok parçalı olduğu için listede yok.';
        }

        $isChat = in_array('conversational', $tags, true) || preg_match('/(instruct|chat|[-_]it([-_.]|$)|assistant|\bit\b)/i', $name) === 1;
        if (! $isChat) {
            $warnings[] = 'Adında "Instruct/Chat/it" geçmiyor: bu bir temel (base) model olabilir. Temel modeller talimatları iyi izlemez ve saçma yanıtlar verebilir; "Instruct" sürümünü tercih edin.';
        }
        if (in_array($pipeline, ['image-text-to-text', 'visual-question-answering'], true) || $siblings->contains(fn ($f) => stripos($f['rfilename'], 'mmproj') !== false)) {
            $warnings[] = 'Bu model görüntü de işleyebilen bir model; burada yalnızca metin olarak kullanılır.';
        }

        $sizes = $siblings->mapWithKeys(fn ($file) => [$file['rfilename'] => isset($file['size']) ? (int) $file['size'] : null]);
        $files = $usable->map(function (string $file) use ($sizes) {
            $quant = $this->quantOf($file);
            $bytes = $sizes[$file] ?? null;
            $gb = $bytes ? round($bytes / 1e9, 1) : null;

            return [
                'file' => $file,
                'quant' => $quant,
                'size_gb' => $gb,
                'ram_gb' => $gb ? (int) ceil($gb * 1.25 + 1) : null,
                'warning' => $this->quantWarning($quant, $gb),
            ];
        })->sortBy(fn (array $row) => $row['size_gb'] ?? 0)->values();

        if ($wantedFile !== null && ! $files->contains('file', $wantedFile)) {
            return $this->fail("Bağlantıdaki \"{$wantedFile}\" dosyası bu depoda bulunamadı ya da çalıştırılamaz (parçalı / görüntü eşleştirme dosyası).", $repo);
        }

        $recommended = $wantedFile ?? $this->recommend($files->all(), $wantedQuant);

        return [
            'ok' => true,
            'repo' => $repo,
            'message' => null,
            'raw' => false,
            'search_url' => null,
            'warnings' => $warnings,
            'files' => $files->all(),
            'recommended' => $recommended,
            'url' => "https://huggingface.co/{$repo}",
        ];
    }

    /**
     * @return array{repo: string, file: ?string, quant: ?string}|array{error: string}
     */
    public function parse(string $source): array
    {
        $source = trim($source);
        // the commands Hugging Face's "Use this model" menu shows
        $source = preg_replace('/^(ollama\s+(run|pull)|llama-(server|cli)\s+(-hf|--hf-repo))\s+/i', '', $source) ?? $source;
        $source = trim($source, " \t\n\r\0\x0B\"'");

        if (preg_match('#^[a-z][a-z0-9+.\-]*://#i', $source) === 1 || preg_match('#^(www\.)?(huggingface\.co|hf\.co)/#i', $source) === 1) {
            $url = parse_url(preg_match('#^[a-z]+://#i', $source) === 1 ? $source : 'https://'.$source);
            $host = strtolower((string) ($url['host'] ?? ''));
            if (! in_array($host, ['huggingface.co', 'www.huggingface.co', 'hf.co'], true)) {
                return ['error' => 'Yalnızca huggingface.co bağlantıları kabul edilir.'];
            }

            $path = trim((string) ($url['path'] ?? ''), '/');
            if (preg_match('#^(datasets|spaces)/#', $path) === 1) {
                return ['error' => 'Bu bağlantı bir model değil (veri seti / uygulama). Bir model deposunun bağlantısını yapıştırın.'];
            }
            if (preg_match('#^([A-Za-z0-9][\w.\-]*)/([A-Za-z0-9][\w.\-]*)(?::([\w.\-]+))?(?:/(?:blob|resolve)/[^/]+/([^/]+\.gguf))?#', $path, $m) !== 1) {
                return ['error' => 'Bağlantıdan bir model deposu okunamadı. Beklenen biçim: https://huggingface.co/kullanıcı/depo'];
            }

            return ['repo' => $m[1].'/'.$m[2], 'file' => isset($m[4]) ? rawurldecode($m[4]) : null, 'quant' => ($m[3] ?? '') !== '' ? $m[3] : null];
        }

        $spec = LocalModelCatalog::parseRepoSpec($source);
        if ($spec === null) {
            return ['error' => 'Geçerli bir Hugging Face bağlantısı ya da "kullanıcı/depo" adı girin.'];
        }

        // "user/repo" alone has no quantization chosen: the inspector recommends one
        $explicitQuant = str_contains($source, ':') ? $spec['quant'] : null;

        return ['repo' => $spec['repo'], 'file' => null, 'quant' => $explicitQuant];
    }

    /** @param  list<array<string, mixed>>  $files */
    private function recommend(array $files, ?string $wantedQuant): ?string
    {
        if ($wantedQuant !== null) {
            foreach ($files as $row) {
                if (stripos($row['file'], $wantedQuant) !== false) {
                    return $row['file'];
                }
            }
        }
        foreach (self::PREFERRED_QUANTS as $quant) {
            foreach ($files as $row) {
                if (strcasecmp((string) $row['quant'], $quant) === 0) {
                    return $row['file'];
                }
            }
        }

        return $files[0]['file'] ?? null;
    }

    private function quantOf(string $file): ?string
    {
        return preg_match('/(?<![A-Za-z0-9])((?:I?Q\d(?:_[A-Z0-9]+)*)|BF16|F16|F32)(?![A-Za-z0-9])/i', $file, $m) === 1 ? strtoupper($m[1]) : null;
    }

    private function quantWarning(?string $quant, ?float $gb): ?string
    {
        return match (true) {
            in_array($quant, ['F16', 'BF16', 'F32'], true) => 'Sıkıştırılmamış: çok büyük ve yavaş; Q4_K_M gibi bir kuantizasyon yeterli.',
            $quant !== null && preg_match('/^I?Q[12]/', $quant) === 1 => 'Çok düşük kalite: yanıtlar belirgin biçimde bozulabilir.',
            $gb !== null && $gb > 16 => 'Çok büyük: yalnızca bol RAM\'li makineler için.',
            default => null,
        };
    }

    /** @return array<string, mixed> */
    private function fail(string $message, ?string $repo = null): array
    {
        return ['ok' => false, 'repo' => $repo, 'message' => $message, 'raw' => false, 'search_url' => null, 'warnings' => [], 'files' => [], 'recommended' => null, 'url' => null];
    }
}

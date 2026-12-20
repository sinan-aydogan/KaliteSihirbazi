<?php

namespace App\Services\Ai\Local;

/**
 * Small open models offered for one-click install on the built-in local model
 * service. They are GGUF files downloaded straight from Hugging Face
 * (https://huggingface.co/{repo}/resolve/main/{file}) and run by the app's own
 * llama.cpp engine: nothing is bundled with the app and no other server is needed.
 * Q4_K_M is the usual size/quality balance. Sizes are the real file sizes; "ram"
 * is the memory a machine should have free to run the model comfortably (CPU-only
 * runs work but are slow). Turkish quality varies by model and the larger ones are
 * noticeably better: the descriptions say so instead of promising it.
 *
 * A model's id is its file name without ".gguf"; that is also the name agents use.
 */
class LocalModelCatalog
{
    public const MODELS = [
        ['id' => 'Llama-3.2-3B-Instruct-Q4_K_M', 'repo' => 'bartowski/Llama-3.2-3B-Instruct-GGUF', 'family' => 'Llama 3.2', 'parameters' => '3B', 'size_gb' => 2.0, 'ram_gb' => 4, 'description' => 'En hafif seçenek: eski/zayıf makineler için. Türkçe ve uzun CV analizinde sınırlı.'],
        ['id' => 'Qwen2.5-3B-Instruct-Q4_K_M', 'repo' => 'bartowski/Qwen2.5-3B-Instruct-GGUF', 'family' => 'Qwen 2.5', 'parameters' => '3B', 'size_gb' => 1.9, 'ram_gb' => 4, 'description' => 'Hafif; çok dilli desteği 3B sınıfında iyi.'],
        ['id' => 'Qwen2.5-7B-Instruct-Q4_K_M', 'repo' => 'bartowski/Qwen2.5-7B-Instruct-GGUF', 'family' => 'Qwen 2.5', 'parameters' => '7B', 'size_gb' => 4.7, 'ram_gb' => 8, 'description' => 'Boyutuna göre güçlü, Türkçe için dengeli bir başlangıç.'],
        ['id' => 'Mistral-7B-Instruct-v0.3-Q4_K_M', 'repo' => 'bartowski/Mistral-7B-Instruct-v0.3-GGUF', 'family' => 'Mistral', 'parameters' => '7B', 'size_gb' => 4.4, 'ram_gb' => 8, 'description' => 'Genel amaçlı; Türkçesi Qwen/Llama kadar güçlü olmayabilir.'],
        ['id' => 'Meta-Llama-3.1-8B-Instruct-Q4_K_M', 'repo' => 'bartowski/Meta-Llama-3.1-8B-Instruct-GGUF', 'family' => 'Llama 3.1', 'parameters' => '8B', 'size_gb' => 4.9, 'ram_gb' => 8, 'description' => 'Genel amaçlı, yaygın ve iyi desteklenen; aday analizi için önerilir.'],
        ['id' => 'Qwen3-8B-Q4_K_M', 'repo' => 'Qwen/Qwen3-8B-GGUF', 'family' => 'Qwen 3', 'parameters' => '8B', 'size_gb' => 5.0, 'ram_gb' => 8, 'description' => 'Yeni nesil; çok dilli ve talimat takibi güçlü.'],
    ];

    /**
     * Embedding models (not chat models): they turn texts into vectors for the agents' document search and are
     * served by the engine's second instance. The default is multilingual, which matters for Turkish documents.
     */
    public const EMBEDDING_MODELS = [
        ['id' => 'bge-m3-Q4_K_M', 'repo' => 'lm-kit/bge-m3-gguf', 'family' => 'BGE-M3', 'parameters' => 'çok dilli', 'size_gb' => 0.44, 'ram_gb' => 2, 'kind' => 'embedding', 'description' => 'Doküman aramasında anlamla eşleştirme için varsayılan gömme modeli. 100\'den fazla dili (Türkçe dahil) destekler; küçük ve CPU\'da hızlıdır.'],
    ];

    public const DEFAULT_EMBEDDING = 'bge-m3-Q4_K_M';

    public static function isEmbedding(string $id): bool
    {
        return in_array($id, array_column(self::EMBEDDING_MODELS, 'id'), true);
    }

    /** @return array<string, mixed>|null */
    public static function find(string $id): ?array
    {
        foreach ([...self::MODELS, ...self::EMBEDDING_MODELS] as $model) {
            if ($model['id'] === $id) {
                return $model;
            }
        }

        return null;
    }

    /** The file name is the id plus ".gguf". */
    public static function file(string $id): string
    {
        return $id.'.gguf';
    }

    public static function url(string $repo, string $file): string
    {
        return 'https://huggingface.co/'.$repo.'/resolve/main/'.rawurlencode($file);
    }

    /** A model id: becomes a file name, so only letters, digits and . _ - are allowed (no path can ever be built from it). */
    public static function isValidId(string $id): bool
    {
        return strlen($id) <= 150 && preg_match('/^[A-Za-z0-9][A-Za-z0-9._\-]*$/', $id) === 1 && ! str_contains($id, '..');
    }

    /** "user/repo" or "user/repo:Q4_K_M": a Hugging Face repository, optionally with the quantization wanted. */
    public static function parseRepoSpec(string $spec): ?array
    {
        $spec = preg_replace('#^(https?://)?(huggingface\.co|hf\.co)/#i', '', trim($spec)) ?? '';

        if (preg_match('#^([A-Za-z0-9][\w.\-]*/[A-Za-z0-9][\w.\-]*)(?::([A-Za-z0-9_.\-]+))?$#', $spec, $m) !== 1) {
            return null;
        }

        return ['repo' => $m[1], 'quant' => $m[2] ?? 'Q4_K_M'];
    }
}

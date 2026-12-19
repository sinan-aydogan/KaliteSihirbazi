<?php

namespace App\Services\Ai;

/**
 * Small open models offered for one-click install on a local Ollama server.
 * Sizes are approximate download sizes; "ram" is the memory a machine should
 * have free to run the model comfortably (CPU-only runs work but are slow).
 * Turkish quality varies by model and the larger ones are noticeably better:
 * the descriptions say so instead of promising it.
 */
class OllamaModelCatalog
{
    public const MODELS = [
        ['name' => 'llama3.2:3b', 'family' => 'Llama 3.2', 'parameters' => '3B', 'size_gb' => 2.0, 'ram_gb' => 4, 'description' => 'En hafif seçenek: eski/zayıf makineler için. Türkçe ve uzun CV analizinde sınırlı.'],
        ['name' => 'qwen2.5:3b', 'family' => 'Qwen 2.5', 'parameters' => '3B', 'size_gb' => 1.9, 'ram_gb' => 4, 'description' => 'Hafif; çok dilli desteği 3B sınıfında iyi.'],
        ['name' => 'qwen2.5:7b', 'family' => 'Qwen 2.5', 'parameters' => '7B', 'size_gb' => 4.7, 'ram_gb' => 8, 'description' => 'Boyutuna göre güçlü, Türkçe için dengeli bir başlangıç.'],
        ['name' => 'mistral:7b', 'family' => 'Mistral', 'parameters' => '7B', 'size_gb' => 4.1, 'ram_gb' => 8, 'description' => 'Genel amaçlı; Türkçesi Qwen/Llama kadar güçlü olmayabilir.'],
        ['name' => 'llama3.1:8b', 'family' => 'Llama 3.1', 'parameters' => '8B', 'size_gb' => 4.9, 'ram_gb' => 8, 'description' => 'Genel amaçlı, yaygın ve iyi desteklenen; aday analizi için önerilir.'],
        ['name' => 'qwen3:8b', 'family' => 'Qwen 3', 'parameters' => '8B', 'size_gb' => 5.2, 'ram_gb' => 8, 'description' => 'Yeni nesil; çok dilli ve talimat takibi güçlü.'],
    ];

    /** A tag as Ollama accepts it: letters, digits and . _ - / : only, so it can never carry anything else into a request. */
    public static function isValidName(string $name): bool
    {
        return strlen($name) <= 120 && preg_match('#^[a-z0-9][a-z0-9._\-/]*(:[a-z0-9._\-]+)?$#i', $name) === 1;
    }
}

<?php

namespace App\Services\Ai\Rag;

use App\Models\AiAgent;
use App\Models\AiProvider;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelCatalog;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\LocalAiModelQueryService;
use Laravel\Ai\Ai;
use Laravel\Ai\Embeddings;

/**
 * Turns texts into vectors. By default that is the built-in embedding model (a multilingual one, served by the
 * app's own llama.cpp engine; nothing leaves the server) once it is installed; an agent can instead name another
 * embedding service and model, or switch to keyword search (its "rag" setting). Until an embedding model is
 * available documents are searched by keywords.
 */
class Embedder
{
    private const BATCH = 16;

    public function __construct(private readonly LlamaEngine $engine, private readonly LocalModelStore $store) {}

    /** Whether the built-in embedding model can run now: the engine program and the model file are both there. */
    public function builtInReady(): bool
    {
        return $this->engine->binary() !== null && $this->store->has(LocalModelCatalog::DEFAULT_EMBEDDING);
    }

    /**
     * The service and model an agent embeds with, or null when it searches by keywords (chosen, or nothing to embed with).
     *
     * @return array{provider: AiProvider, model: string, key: string, builtin: bool}|null
     */
    public function target(AiAgent $agent): ?array
    {
        $settings = $agent->ragSettings();

        if ($settings['mode'] === 'keyword') {
            return null;
        }

        if ($settings['mode'] === 'default') {
            return $this->defaultTarget();
        }

        $provider = $settings['provider_id'] ? AiProvider::where('is_active', true)->find($settings['provider_id']) : null;

        if (! $provider || ! filled($settings['model'])) {
            return null;
        }

        // the built-in engine can serve only its embedding models
        if ($provider->usesLocalEngine()) {
            return LocalModelCatalog::isEmbedding($settings['model']) && $this->builtInReady()
                ? $this->builtIn($settings['model'], $provider)
                : null;
        }

        return ['provider' => $provider, 'model' => $settings['model'], 'key' => "{$provider->id}:{$settings['model']}", 'builtin' => false];
    }

    /**
     * What "default" means: the embedding agent's service and model when it has any, else the built-in model.
     * An embedding agent that was switched off means keyword search; one that was deleted, the built-in model.
     *
     * @return array{provider: AiProvider, model: string, key: string, builtin: bool}|null
     */
    private function defaultTarget(): ?array
    {
        $agent = AiAgent::withTrashed()->where('code', AiAgent::EMBEDDING_CODE)->first();

        if ($agent === null || $agent->trashed()) {
            return $this->builtIn();
        }

        if (! $agent->is_active) {
            return null;
        }

        $provider = $agent->ai_provider_id ? AiProvider::where('is_active', true)->find($agent->ai_provider_id) : null;

        if ($provider === null) {
            return $this->builtIn();
        }

        if ($provider->usesLocalEngine()) {
            $model = filled($agent->model) ? $agent->model : LocalModelCatalog::DEFAULT_EMBEDDING;

            return LocalModelCatalog::isEmbedding($model) ? $this->builtIn($model, $provider) : null;
        }

        return filled($agent->model)
            ? ['provider' => $provider, 'model' => $agent->model, 'key' => "{$provider->id}:{$agent->model}", 'builtin' => false]
            : null;
    }

    /** @return array{provider: AiProvider, model: string, key: string, builtin: bool}|null */
    private function builtIn(?string $model = null, ?AiProvider $provider = null): ?array
    {
        $model ??= LocalModelCatalog::DEFAULT_EMBEDDING;

        if (! $this->builtInReady() || ! $this->store->has($model)) {
            return null;
        }

        $provider ??= AiProvider::where('driver', AiProvider::DRIVER_LOCAL)->where('is_active', true)->first()
            ?? new AiProvider(['name' => 'Yerleşik motor', 'driver' => AiProvider::DRIVER_LOCAL]);

        // one key for the built-in model whichever way it was chosen: its vectors are the same
        return ['provider' => $provider, 'model' => $model, 'key' => "builtin:{$model}", 'builtin' => true];
    }

    /**
     * @param  list<string>  $texts
     * @return list<list<float>> one vector per text, in the same order
     *
     * @throws \Throwable when the service cannot embed (the caller decides what that means)
     */
    public function embed(AiProvider $provider, string $model, array $texts): array
    {
        $name = $this->register($provider, $model);
        $vectors = [];

        foreach (array_chunk($texts, self::BATCH) as $batch) {
            $response = Embeddings::for($batch)->timeout(60)->generate($name, $model);

            foreach ($response->embeddings as $vector) {
                $vectors[] = array_map(fn ($value) => round((float) $value, 6), $vector);
            }
        }

        return $vectors;
    }

    private function register(AiProvider $provider, string $model): string
    {
        if ($provider->usesLocalEngine()) {
            Ai::build(['name' => 'ai-embedding-builtin', 'driver' => 'openai-compatible', 'key' => 'local', 'url' => $this->engine->ensureEmbeddingRunning($model)]);

            return 'ai-embedding-builtin';
        }

        $name = "ai-embedding-{$provider->id}";
        $baseUrl = $provider->base_url;
        $driver = $provider->driver;

        if (filled($baseUrl) && in_array($driver, ['ollama', 'openai-compatible'], true)) {
            $baseUrl = LocalAiModelQueryService::forDriver($driver, $baseUrl, $provider->api_schema);
            $driver = $provider->api_schema ?? $driver;
        }

        Ai::build(['name' => $name, 'driver' => $driver, 'key' => $provider->api_key, 'url' => $baseUrl, ...($provider->extra_config ?? [])]);

        return $name;
    }
}

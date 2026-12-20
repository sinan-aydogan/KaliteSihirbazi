<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use App\Services\Ai\Local\HuggingFaceInspector;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelCatalog;
use App\Services\Ai\Local\LocalModelDownloader;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\Local\LocalProcessLauncher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

/** "Yerel Modelleri Yönet" on the built-in local service: engine, installed models, one-click install from Hugging Face, removal. */
class LocalModelController extends Controller
{
    public function __construct(
        private readonly LocalModelStore $store,
        private readonly LocalModelDownloader $downloader,
        private readonly LlamaEngine $engine,
        private readonly LocalProcessLauncher $launcher,
    ) {}

    public function index(AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);

        try {
            [$installed, $error] = [$this->store->installed(), null];
        } catch (RuntimeException $e) {
            [$installed, $error] = [null, $e->getMessage()];
        }

        return response()->json([
            'installed' => $installed,
            'error' => $error,
            'states' => $this->downloader->states(),
            'engine' => $this->engine->status(),
            'catalog' => LocalModelCatalog::MODELS,
            'embedding_catalog' => LocalModelCatalog::EMBEDDING_MODELS,
            'default_model' => $aiProvider->default_model,
        ]);
    }

    /** Polled while a download or the engine install runs. */
    public function states(AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);

        return response()->json(['states' => $this->downloader->states(), 'engine' => $this->engine->status()]);
    }

    public function pull(Request $request, AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);
        $spec = trim((string) $request->validate(['model' => ['required', 'string', 'max:200']])['model']);
        abort_unless(LocalModelDownloader::isValidSpec($spec), 422, 'Geçersiz model adı. "kullanıcı/depo" veya "kullanıcı/depo:Q4_K_M" biçiminde bir Hugging Face GGUF deposu girin.');

        if ($this->downloader->isPulling($spec)) {
            return response()->json(['message' => 'Bu model zaten indiriliyor.'], 409);
        }

        $this->downloader->markQueued($spec);
        $this->launcher->pullModel($spec);

        return response()->json(['states' => $this->downloader->states()], 202);
    }

    /** Checks a pasted Hugging Face link before anything is downloaded: is it a GGUF model the engine can run, which files can be chosen. */
    public function inspect(Request $request, AiProvider $aiProvider, HuggingFaceInspector $inspector): JsonResponse
    {
        $this->ensureLocal($aiProvider);
        $source = (string) $request->validate(['source' => ['required', 'string', 'max:500']])['source'];

        return response()->json($inspector->inspect($source));
    }

    public function installEngine(AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);

        if (($this->engine->installState()['status'] ?? null) === 'pulling') {
            return response()->json(['message' => 'Motor zaten kuruluyor.'], 409);
        }
        if ($this->engine->platformAsset() === null) {
            return response()->json(['message' => 'Bu platformda motor otomatik kurulamıyor. llama.cpp\'nin llama-server programını kurup yolunu LOCAL_AI_BINARY ile verin.'], 422);
        }

        $this->engine->markInstallQueued();
        $this->launcher->installEngine();

        return response()->json(['engine' => $this->engine->status()], 202);
    }

    /** Frees the memory the running model holds; it starts again by itself on the next analysis. */
    public function stopEngine(AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);
        $this->engine->stop();

        return response()->json(['engine' => $this->engine->status()]);
    }

    public function destroy(Request $request, AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);
        $model = $this->validatedModel($request);

        // a model in use must be unloaded first
        $status = $this->engine->status();
        if ($status['model'] === $model) {
            $this->engine->stop();
        }
        if ($status['embedding_model'] === $model) {
            $this->engine->stop(LlamaEngine::EMBEDDING);
        }
        $this->store->delete($model);

        // A removed model must not stay the one agents are told to use
        foreach (AiProvider::where('driver', AiProvider::DRIVER_LOCAL)->where('default_model', $model)->get() as $provider) {
            $provider->update(['default_model' => null]);
        }

        return response()->json(['ok' => true]);
    }

    public function useAsDefault(Request $request, AiProvider $aiProvider): JsonResponse
    {
        $this->ensureLocal($aiProvider);
        $model = $this->validatedModel($request);
        abort_unless($this->store->has($model), 422, 'Bu model indirilmemiş.');
        $aiProvider->update(['default_model' => $model]);

        return response()->json(['default_model' => $aiProvider->default_model]);
    }

    private function validatedModel(Request $request): string
    {
        $model = (string) $request->validate(['model' => ['required', 'string', 'max:150']])['model'];
        abort_unless(LocalModelCatalog::isValidId($model), 422, 'Geçersiz model adı.');

        return $model;
    }

    private function ensureLocal(AiProvider $provider): void
    {
        abort_unless($provider->usesLocalEngine(), 404);
    }
}

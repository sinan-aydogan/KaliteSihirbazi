<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use App\Services\Ai\OllamaModelCatalog;
use App\Services\Ai\OllamaModelManager;
use App\Services\Ai\OllamaPullLauncher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

/** "Modelleri Yönet" on an Ollama AI service: installed models, one-click install of the recommended 3B/7B/8B ones, removal. */
class OllamaModelController extends Controller
{
    public function __construct(private readonly OllamaModelManager $manager, private readonly OllamaPullLauncher $launcher) {}

    public function index(AiProvider $aiProvider): JsonResponse
    {
        $this->ensureOllama($aiProvider);

        try {
            $installed = $this->manager->installed($aiProvider);
            $error = null;
        } catch (RuntimeException $e) {
            [$installed, $error] = [null, $e->getMessage()];
        } catch (\Throwable) {
            [$installed, $error] = [null, "Ollama sunucusuna bağlanılamadı: {$aiProvider->base_url}. Sunucunun çalıştığını kontrol edin."];
        }

        return response()->json([
            'installed' => $installed,
            'error' => $error,
            'states' => $this->manager->states($aiProvider),
            'catalog' => OllamaModelCatalog::MODELS,
            'default_model' => $aiProvider->default_model,
            'is_local' => $aiProvider->runsLocally(),
        ]);
    }

    /** Polled while a download runs. */
    public function states(AiProvider $aiProvider): JsonResponse
    {
        $this->ensureOllama($aiProvider);

        return response()->json(['states' => $this->manager->states($aiProvider)]);
    }

    public function pull(Request $request, AiProvider $aiProvider): JsonResponse
    {
        $this->ensureOllama($aiProvider);
        $model = $this->validatedModel($request);

        if ($this->manager->isPulling($aiProvider, $model)) {
            return response()->json(['message' => 'Bu model zaten indiriliyor.'], 409);
        }

        $this->manager->markQueued($aiProvider, $model);
        $this->launcher->start($aiProvider, $model);

        return response()->json(['states' => $this->manager->states($aiProvider)], 202);
    }

    public function destroy(Request $request, AiProvider $aiProvider): JsonResponse
    {
        $this->ensureOllama($aiProvider);
        $model = $this->validatedModel($request);

        try {
            $this->manager->delete($aiProvider, $model);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        // A removed model must not stay the one agents are told to use
        if ($aiProvider->default_model === $model) {
            $aiProvider->update(['default_model' => null]);
        }

        return response()->json(['ok' => true]);
    }

    public function useAsDefault(Request $request, AiProvider $aiProvider): JsonResponse
    {
        $this->ensureOllama($aiProvider);
        $aiProvider->update(['default_model' => $this->validatedModel($request)]);

        return response()->json(['default_model' => $aiProvider->default_model]);
    }

    private function validatedModel(Request $request): string
    {
        $model = (string) $request->validate(['model' => ['required', 'string', 'max:120']])['model'];
        abort_unless(OllamaModelCatalog::isValidName($model), 422, 'Geçersiz model adı.');

        return $model;
    }

    private function ensureOllama(AiProvider $provider): void
    {
        abort_unless(OllamaModelManager::supports($provider), 404);
    }
}

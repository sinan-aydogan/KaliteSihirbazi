<?php

namespace App\Http\Controllers;

use App\Services\Ai\Local\LlamaEngine;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

/**
 * The header widget's data: the model servers running on this machine, and a way to stop each one.
 * Access goes through the "manage-local-services" gate (see AuthServiceProvider).
 */
class LocalServiceController extends Controller
{
    public function __construct(private readonly LlamaEngine $engine) {}

    public function index(): JsonResponse
    {
        Gate::authorize('manage-local-services');

        return response()->json(['services' => $this->engine->services()]);
    }

    public function stop(string $role): JsonResponse
    {
        Gate::authorize('manage-local-services');
        abort_unless(in_array($role, [LlamaEngine::CHAT, LlamaEngine::EMBEDDING], true), 404);

        Log::info('Yerel model servisi durduruldu.', ['role' => $role, 'user_id' => auth()->id()]);
        $this->engine->stop($role);

        return response()->json(['services' => $this->engine->services()]);
    }
}

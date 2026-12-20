<?php

namespace App\Services\Ai;

use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\AiProvider;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Ai\Local\LlamaEngine;
use App\Services\Ai\Local\LocalModelStore;
use App\Services\Ai\Rag\KnowledgeSearch;
use App\Services\Ai\Tools\ToolCallLog;
use App\Services\Ai\Tools\ToolRegistry;
use App\Services\Ai\Tools\ToolSupport;
use Closure;
use Generator;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Ai\Ai;
use Laravel\Ai\Exceptions\AiException;
use Laravel\Ai\Exceptions\FailoverableException;
use Laravel\Ai\Exceptions\InsufficientCreditsException;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;
use Laravel\Ai\Responses\Data\TextUsage;
use Laravel\Ai\Streaming\Events\Error as StreamError;
use Laravel\Ai\Streaming\Events\StreamEnd;
use Laravel\Ai\Streaming\Events\TextDelta;
use RuntimeException;
use Throwable;

class AiSuggestionService
{
    /** Seconds a request waits for the built-in engine to be free: short for a person at the screen, long for a background run. */
    public const INTERACTIVE_ENGINE_WAIT = 20;

    public const BACKGROUND_ENGINE_WAIT = 900;

    private int $engineWait = self::INTERACTIVE_ENGINE_WAIT;

    /** Called about once a second while waiting for the engine (a background run shows it is alive there, and may stop by throwing). */
    private ?Closure $whileWaiting = null;

    /**
     * How long the next requests wait for the built-in engine when someone else is using it. The
     * engine runs one model at a time, so requests that need it take turns (a lock shared by all).
     */
    public function waitForEngine(int $seconds, ?Closure $whileWaiting = null): void
    {
        $this->engineWait = $seconds;
        $this->whileWaiting = $whileWaiting;
    }

    /**
     * Run the agent against the given record's context and log the result as an AiAgentSuggestion.
     * If the agent's own service is unreachable, overloaded or rate-limited, its backup services are
     * tried in order; what happened is kept in the suggestion's meta ("failovers").
     *
     * @param  array<int, string>  $targetFields  Form field keys the user asked the suggestion to target
     * @param  array<string, mixed>|null  $meta  non-sensitive context of the run, kept with the suggestion
     */
    public function suggest(
        AiAgent $agent,
        Model $suggestable,
        User $user,
        string $contextText,
        ?string $instructionNote,
        array $targetFields,
        ?array $meta = null,
    ): AiAgentSuggestion {
        try {
            $this->assertMayRun($agent, $user);
            app(AiQuota::class)->assertWithin($agent, $user->id);

            return $this->suggestNow($agent, $suggestable, $user, $contextText, $instructionNote, $targetFields, $meta);
        } catch (Throwable $e) {
            $this->usage()->failure('suggestion', $agent, $user->id, $e);

            throw $e;
        }
    }

    private function suggestNow(
        AiAgent $agent,
        Model $suggestable,
        User $user,
        string $contextText,
        ?string $instructionNote,
        array $targetFields,
        ?array $meta = null,
    ): AiAgentSuggestion {
        $targets = $this->targets($agent);
        $failovers = [];

        foreach ($targets as $index => $target) {
            $turn = null;
            $retries = 0;

            try {
                $turn = $this->takeEngineTurn($target);
                $startedAt = microtime(true);
                $run = $this->prepare($agent, $contextText, $instructionNote, null, $target, $user);

                try {
                    try {
                        $response = $this->withRetries($target, $retries, fn () => $run['agent']->prompt($run['prompt'], [], $run['providerName'], $run['model'], 180));
                    } catch (Throwable $e) {
                        // a model that cannot call tools answers without them (said so in the record) instead of failing the run
                        if (! $run['toolsAttached'] || ! ToolSupport::isRefusal($e)) {
                            throw $e;
                        }

                        Ai::flushState();
                        $run = $this->prepare($agent, $contextText, $instructionNote, null, $target, $user, false, 'refused');
                        $response = $this->withRetries($target, $retries, fn () => $run['agent']->prompt($run['prompt'], [], $run['providerName'], $run['model'], 180));
                    }
                } finally {
                    Ai::flushState();
                }

                $text = $response->text;
                $usage = $response->usage;
                $structured = null;
                $repairs = 0;

                // an agent with an output schema answers in fields: read them, ask for a correction when they do not fit
                if ($schema = $agent->outputSchema()) {
                    $result = $this->structure($schema, $text, $run['prompt'], fn (string $prompt) => $this->askAgain($agent, $contextText, $instructionNote, null, $target, $prompt));
                    ['text' => $text, 'structured' => $structured, 'repairs' => $repairs] = $result;
                    $usage = $result['usage'] ? $usage->add($result['usage']) : $usage;
                }
            } catch (FailoverableException $e) {
                if ($index === count($targets) - 1) {
                    throw $e;
                }

                $failovers[] = $this->failover($target, $e);

                continue;
            } finally {
                $turn?->release();
            }

            return $this->record(
                $agent, $suggestable, $user, $instructionNote, $targetFields, $meta, $run,
                $text, $response->conversationId,
                $usage->inputTokens, $usage->outputTokens,
                (int) round((microtime(true) - $startedAt) * 1000),
                $failovers,
                $retries,
                $structured,
                $repairs,
            );
        }

        throw new RuntimeException('Bu ajana bir AI servisi atanmamış.');
    }

    /**
     * The same run as suggest(), but the answer is produced piece by piece.
     *
     * Yields ['type' => 'delta', 'text' => ...] while the model writes, ['type' => 'fallback', ...]
     * when the agent moved on to a backup service, and finally ['type' => 'done', 'suggestion' =>
     * AiAgentSuggestion]. The suggestion is only stored once the whole answer is in: an answer that
     * breaks off half-way (service error, the user pressing "stop") leaves no record behind.
     * Failures are thrown, as RuntimeException (our own message) or a Laravel\Ai AiException.
     *
     * @param  array<int, string>  $targetFields
     * @param  array<string, mixed>|null  $meta
     * @return Generator<int, array<string, mixed>>
     */
    public function stream(
        AiAgent $agent,
        Model $suggestable,
        User $user,
        string $contextText,
        ?string $instructionNote,
        array $targetFields,
        ?array $meta = null,
    ): Generator {
        try {
            $this->assertMayRun($agent, $user);
            app(AiQuota::class)->assertWithin($agent, $user->id);

            yield from $this->streamSuggestion($agent, $suggestable, $user, $contextText, $instructionNote, $targetFields, $meta);
        } catch (Throwable $e) {
            if (! $e instanceof RunCancelledException) {
                $this->usage()->failure('suggestion', $agent, $user->id, $e);
            }

            throw $e;
        }
    }

    /** @return Generator<int, array<string, mixed>> */
    private function streamSuggestion(AiAgent $agent, Model $suggestable, User $user, string $contextText, ?string $instructionNote, array $targetFields, ?array $meta): Generator
    {
        $attempt = $this->streamAttempts($agent, $contextText, $instructionNote, null, $user);

        foreach ($attempt as $event) {
            if ($event['type'] !== 'prepared') {
                yield $event;
            }
        }

        ['text' => $text, 'usage' => $usage, 'run' => $run, 'failovers' => $failovers, 'retries' => $retries, 'startedAt' => $startedAt, 'structured' => $structured, 'repairs' => $repairs] = $attempt->getReturn();

        if (trim($text) === '') {
            throw new RuntimeException('AI servisi boş yanıt döndürdü.');
        }

        yield [
            'type' => 'done',
            'suggestion' => $this->record(
                $agent, $suggestable, $user, $instructionNote, $targetFields, $meta, $run,
                $text, null, $usage?->inputTokens, $usage?->outputTokens,
                (int) round((microtime(true) - $startedAt) * 1000),
                $failovers,
                $retries,
                $structured,
                $repairs,
            ),
        ];
    }

    /**
     * Try an agent out: the same run as stream(), but nothing is stored and no record is touched.
     * $draft is a set of instructions and settings (see AiAgent::DRAFT_FIELDS) tried instead of the live ones.
     *
     * Yields ['type' => 'prompt', 'system' => ..., 'user' => ...] first (what is about to be sent),
     * then ['type' => 'delta', 'text' => ...] pieces (and 'fallback' when a backup service takes over),
     * then ['type' => 'done', ...] with the result and its figures (tokens, duration, service, model).
     *
     * @return Generator<int, array<string, mixed>>
     */
    public function playground(AiAgent $agent, string $contextText, ?string $instructionNote, ?array $draft = null): Generator
    {
        try {
            app(AiQuota::class)->assertWithin($agent, auth()->id());

            yield from $this->playgroundNow($agent, $contextText, $instructionNote, $draft);
        } catch (Throwable $e) {
            $this->usage()->failure('playground', $agent, null, $e);

            throw $e;
        }
    }

    /** @return Generator<int, array<string, mixed>> */
    private function playgroundNow(AiAgent $agent, string $contextText, ?string $instructionNote, ?array $draft): Generator
    {
        $attempt = $this->streamAttempts($agent, $contextText, $instructionNote, $draft, auth()->user());

        foreach ($attempt as $event) {
            yield match ($event['type']) {
                'prepared' => ['type' => 'prompt', 'system' => $event['run']['system'], 'user' => $event['run']['prompt']],
                default => $event,
            };
        }

        ['text' => $text, 'usage' => $usage, 'run' => $run, 'failovers' => $failovers, 'retries' => $retries, 'startedAt' => $startedAt, 'structured' => $structured] = $attempt->getReturn();

        if (trim($text) === '') {
            throw new RuntimeException('AI servisi boş yanıt döndürdü.');
        }

        $this->usage()->success('playground', $agent, $run['provider'], $run['model'], null, $usage?->inputTokens, $usage?->outputTokens, (int) round((microtime(true) - $startedAt) * 1000), $retries);

        yield [
            'type' => 'done',
            'response_text' => $text,
            'structured' => $structured,
            'tool_calls' => $run['toolLog']->all(),
            'tools_skipped' => $run['toolsSkipped'],
            'sources' => $run['sources'],
            'prompt_tokens' => $usage?->inputTokens,
            'completion_tokens' => $usage?->outputTokens,
            'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            'cost' => app(AiPricing::class)->cost($run['provider'], $run['model'], $usage?->inputTokens, $usage?->outputTokens),
            'currency' => AiPricing::currency(),
            'provider' => $run['provider']->name,
            'driver' => $run['provider']->driver,
            'model' => $run['model'],
            'failovers' => $failovers,
        ];
    }

    /**
     * Streams the answer from the first service that works. Yields 'prepared' (the run that is about
     * to start), 'delta' pieces and 'fallback' (a service failed before writing anything, the next one
     * takes over); returns the whole text and usage of the service that answered. A service that fails
     * after it has begun writing is not replaced: half an answer cannot be continued elsewhere.
     *
     * @return Generator<int, array<string, mixed>, mixed, array<string, mixed>>
     */
    private function streamAttempts(AiAgent $agent, string $contextText, ?string $instructionNote, ?array $draft, ?User $user = null): Generator
    {
        $targets = $this->targets($agent);
        $failovers = [];

        foreach ($targets as $index => $target) {
            $written = false;
            $turn = null;
            $retries = 0;

            try {
                $turn = $this->takeEngineTurn($target);
                $startedAt = microtime(true);
                $run = $this->prepare($agent, $contextText, $instructionNote, $draft, $target, $user);
                yield ['type' => 'prepared', 'run' => $run];

                for ($attempt = 0; ; $attempt++) {
                    try {
                        $this->takeRateSlot($target['provider']);

                        $pieces = $this->streamText($run);
                        foreach ($pieces as $piece) {
                            $written = true;
                            yield $piece;
                        }

                        break;
                    } catch (FailoverableException $e) {
                        // a transient failure before anything was written is tried again on the same service
                        if ($written || ! $this->shouldRetry($e, $attempt)) {
                            throw $e;
                        }

                        $retries++;
                        $this->backoff($attempt);
                        // the failed try released the provider registration: set it up again
                        $run = $this->prepare($agent, $contextText, $instructionNote, $draft, $target, $user, $run['toolsSkipped'] !== 'refused', $run['toolsSkipped']);
                    } catch (AiException|RequestException $e) {
                        // a model that cannot call tools answers without them instead of failing the run
                        if ($written || ! $run['toolsAttached'] || ! ToolSupport::isRefusal($e)) {
                            throw $e;
                        }

                        $run = $this->prepare($agent, $contextText, $instructionNote, $draft, $target, $user, false, 'refused');
                    }
                }

                ['text' => $text, 'usage' => $usage] = $pieces->getReturn();
                $structured = null;
                $repairs = 0;

                if ($schema = $agent->outputSchema()) {
                    $result = $this->structure($schema, $text, $run['prompt'], fn (string $prompt) => $this->askAgain($agent, $contextText, $instructionNote, $draft, $target, $prompt));
                    ['text' => $text, 'structured' => $structured, 'repairs' => $repairs] = $result;
                    $usage = $result['usage'] ? ($usage?->add($result['usage']) ?? $result['usage']) : $usage;
                }
            } catch (FailoverableException $e) {
                if ($written || $index === count($targets) - 1) {
                    throw $e;
                }

                $failovers[] = $this->failover($target, $e);
                yield ['type' => 'fallback', 'from' => $target['provider']->name, 'reason' => $this->reasonOf($e)];

                continue;
            } finally {
                $turn?->release();
            }

            return ['text' => $text, 'usage' => $usage, 'run' => $run, 'failovers' => $failovers, 'retries' => $retries, 'startedAt' => $startedAt, 'structured' => $structured, 'repairs' => $repairs];
        }

        throw new RuntimeException('Bu ajana bir AI servisi atanmamış.');
    }

    /**
     * Streams the model's answer: yields the 'delta' pieces and returns the whole text and the usage.
     *
     * @return Generator<int, array{type: string, text: string}, mixed, array{text: string, usage: ?TextUsage}>
     */
    private function streamText(array $run): Generator
    {
        $text = '';
        $usage = null;

        try {
            foreach ($run['agent']->stream($run['prompt'], [], $run['providerName'], $run['model'], 180) as $event) {
                if ($event instanceof TextDelta) {
                    $text .= $event->delta;
                    yield ['type' => 'delta', 'text' => $event->delta];
                } elseif ($event instanceof StreamEnd) {
                    $usage = $usage instanceof TextUsage ? $usage->add($event->usage) : $event->usage;
                } elseif ($event instanceof StreamError && ! $event->recoverable) {
                    throw new RuntimeException("AI servisi yanıtı yarıda kesti: {$event->message}");
                }
            }
        } finally {
            Ai::flushState();
        }

        return ['text' => $text, 'usage' => $usage];
    }

    /**
     * Takes the turn on the built-in engine for a run on it (null for any other service). The turn is
     * released with release(); waiting too long counts as the service being unavailable.
     */
    private function takeEngineTurn(array $target): ?Lock
    {
        if (! $target['provider']->usesLocalEngine()) {
            return null;
        }

        $lock = Cache::lock('ai-local-engine', 1800);

        $deadline = microtime(true) + $this->engineWait;

        while (! $lock->get()) {
            if (microtime(true) >= $deadline) {
                throw new ServiceUnavailableException('Yerel motor şu anda başka bir istek için kullanılıyor. Birazdan yeniden deneyin.', safe: true);
            }

            if ($this->whileWaiting) {
                ($this->whileWaiting)();
            }

            usleep(500_000);
        }

        return $lock;
    }

    /**
     * Calls a service, trying again (with growing pauses) when it failed in a way that usually passes:
     * unreachable, rate-limited or overloaded. Anything else, and the last failed try, is thrown.
     *
     * @param  array{provider: AiProvider}  $target
     * @param  int  $retries  incremented for every repeat, so the run can record how many it took
     */
    private function withRetries(array $target, int &$retries, Closure $call): mixed
    {
        for ($attempt = 0; ; $attempt++) {
            try {
                $this->takeRateSlot($target['provider']);

                return $call();
            } catch (FailoverableException $e) {
                if (! $this->shouldRetry($e, $attempt)) {
                    throw $e;
                }

                $retries++;
                $this->backoff($attempt);
            }
        }
    }

    private function shouldRetry(FailoverableException $e, int $attempt): bool
    {
        return $attempt < (int) config('ai.resilience.retries')
            && in_array($this->reasonOf($e), ['connection', 'rate_limited', 'overloaded'], true);
    }

    /** Pause before try number $attempt + 2: base * 2^attempt, up to a ceiling, with some jitter so callers do not retry in step. */
    private function backoff(int $attempt): void
    {
        $base = (int) config('ai.resilience.retry_base_ms');
        $delay = min((int) config('ai.resilience.retry_max_ms'), $base * (2 ** $attempt));
        $delay = (int) ($delay * (mt_rand(80, 120) / 100));

        if ($delay > 0) {
            usleep($delay * 1000);
        }

        if ($this->whileWaiting) {
            ($this->whileWaiting)();
        }
    }

    /**
     * A service's per-minute request limit (its own setting, else the default). A request over the
     * limit waits for its turn the way it waits for the engine; waiting too long counts as the service
     * being unavailable, so a backup service can take over.
     */
    private function takeRateSlot(AiProvider $provider): void
    {
        // the service's own monthly limit: used up counts as the service being unavailable, so a backup can take over
        if ($blocking = app(AiQuota::class)->blockingFor($provider)) {
            throw new ServiceUnavailableException(app(AiQuota::class)->message($blocking), safe: true);
        }

        $limit = (int) ($provider->rate_limit_per_minute ?? config('ai.resilience.rate_limit_per_minute'));

        if ($limit <= 0) {
            return;
        }

        $key = "ai-rate:{$provider->id}";
        $deadline = microtime(true) + $this->engineWait;

        while (! RateLimiter::attempt($key, $limit, fn () => true, 60)) {
            if (microtime(true) >= $deadline) {
                throw new ServiceUnavailableException("{$provider->name} servisinin dakikalık istek sınırına ulaşıldı. Birazdan yeniden deneyin.", safe: true);
            }

            if ($this->whileWaiting) {
                ($this->whileWaiting)();
            }

            usleep(500_000);
        }
    }

    /**
     * The services to try, own first. An agent without a service cannot run at all.
     *
     * @return list<array{provider: AiProvider, model: ?string, primary: bool}>
     */
    private function targets(AiAgent $agent): array
    {
        $this->guardPrivacy($agent);
        $targets = $agent->serviceTargets();

        if ($targets === [] || ! $targets[0]['primary']) {
            throw new RuntimeException('Bu ajana bir AI servisi atanmamış.');
        }

        return $targets;
    }

    /**
     * The agent may be limited to some roles; the check lives here, not only in the controllers, so every
     * way of running it (page, stream, background run) honours it.
     *
     * @throws AgentAccessException
     */
    public function assertMayRun(AiAgent $agent, ?User $user): void
    {
        if (! $agent->isRunnableBy($user)) {
            throw new AgentAccessException('Bu AI ajanını çalıştırma yetkiniz yok. Sistem yöneticinizle görüşün.');
        }
    }

    /**
     * An agent locked to "local only" never runs on a service outside the organization: the run is
     * refused and the attempt is written to the agent's audit trail (who tried, which service).
     *
     * @throws PrivacyViolationException
     */
    public function guardPrivacy(AiAgent $agent): void
    {
        $provider = $agent->provider;

        if (! $agent->restrictsToLocal() || ! $provider || $provider->runsLocally()) {
            return;
        }

        AuditLog::record($agent, 'privacy_blocked', null, [
            'provider' => $provider->name,
            'reason' => 'local_only',
            'module' => $agent->module_key,
        ]);
        Log::warning("AI agent \"{$agent->code}\" is local-only: a run on service \"{$provider->name}\" was refused.");

        throw new PrivacyViolationException('Bu ajan "yalnızca yerel servis" olarak kilitli; atanmış servisi kurum dışında olduğu için çalıştırılmadı. Ajanın servisini yerel bir servise çevirin.');
    }

    /**
     * What is kept about a service that was skipped. Only the kind of failure, never the service's own
     * error text (it can carry addresses and keys).
     *
     * @param  array{provider: AiProvider, model: ?string, primary: bool}  $target
     * @return array{provider: string, reason: string}
     */
    private function failover(array $target, FailoverableException $e): array
    {
        $reason = $this->reasonOf($e);
        Log::warning("AI service \"{$target['provider']->name}\" skipped, trying the next one ({$reason}).");

        return ['provider' => $target['provider']->name, 'reason' => $reason];
    }

    private function reasonOf(FailoverableException $e): string
    {
        return match (true) {
            $e instanceof ProviderConnectionException => 'connection',
            $e instanceof RateLimitedException => 'rate_limited',
            $e instanceof ProviderOverloadedException => 'overloaded',
            $e instanceof InsufficientCreditsException => 'credits',
            default => 'unavailable',
        };
    }

    /**
     * Resolve the service, model and prompt for a run and register the provider with laravel/ai.
     * For the built-in engine this may start (or switch) the local server, which takes a while.
     *
     * @param  array{provider: AiProvider, model: ?string, primary: bool}  $target
     * @return array{agent: DynamicAgent, system: string, prompt: string, providerName: string, model: ?string, provider: AiProvider}
     */
    private function prepare(AiAgent $agent, string $contextText, ?string $instructionNote, ?array $draft, array $target, ?User $user = null, bool $withTools = true, ?string $toolsSkipped = null, bool $bare = false): array
    {
        $provider = $target['provider'];

        $providerName = "ai-provider-{$provider->id}";
        $baseUrl = $provider->base_url;
        $effectiveDriver = $provider->driver;
        // a draft replaces the agent's own instructions and settings as a whole (an empty field means "not set")
        $settings = $draft !== null ? $draft : $agent->only(AiAgent::DRAFT_FIELDS);
        // the agent's own model belongs to its own service; a backup service uses the model chosen for it
        $model = $target['primary'] ? (($settings['model'] ?? null) ?: $provider->default_model) : ($target['model'] ?: $provider->default_model);

        if ($provider->usesLocalEngine()) {
            // the built-in engine: start it (or switch it) for the model this agent uses
            try {
                $model = $this->localModel($model);
                $baseUrl = app(LlamaEngine::class)->ensureRunning($model);
            } catch (RuntimeException $e) {
                // the engine itself cannot serve right now: a backup service may
                throw new ServiceUnavailableException($e->getMessage(), previous: $e);
            }
            $effectiveDriver = 'openai-compatible';
        } elseif (filled($baseUrl) && in_array($provider->driver, ['ollama', 'openai-compatible'], true)) {
            $baseUrl = LocalAiModelQueryService::forDriver($provider->driver, $baseUrl, $provider->api_schema);
            // api_schema overrides which API the request is actually built for (native Ollama
            // vs. OpenAI-compatible chat completions), not just the URL's "/v1" shape — a manual
            // escape hatch for when the server running there doesn't match the driver's own guess.
            $effectiveDriver = $provider->api_schema ?? $provider->driver;
        }

        Ai::build([
            'name' => $providerName,
            'driver' => $effectiveDriver,
            'key' => $provider->api_key,
            'url' => $baseUrl,
            ...($provider->extra_config ?? []),
        ]);

        $prompt = $contextText;
        if (filled($instructionNote)) {
            $prompt .= "\n\nKullanıcının ek talimatı: {$instructionNote}";
        }

        // what identifies a person is hidden before it leaves for the model (the agent's own instructions are left as written)
        if ($agent->masksPersonalData()) {
            $prompt = app(PersonalDataMasker::class)->mask($prompt, $agent->maskRules());
        }

        // a bare run is a plain single question to the agent's service: no memory, fields, tools or documents
        $system = $agent->composedInstructions($draft['system_instructions'] ?? null, ! $bare);

        if (! $bare && $schema = $agent->outputSchema()) {
            $system .= "\n\n".$schema->instructions();
        }

        // the agent's tools, built for the person who asked; none when the model is known not to call tools
        $toolLog = new ToolCallLog;
        $tools = [];

        if ($withTools && $user && ($keys = $agent->toolKeys()) !== []) {
            if (app(ToolSupport::class)->check($provider, $model) === false) {
                $toolsSkipped = 'unsupported';
            } else {
                $tools = ToolRegistry::make($keys, $user, $toolLog);
            }
        }

        // passages of the agent's documents that fit the question (only those the person may see), with their sources
        $found = $user ? $this->passages($agent, $user, $contextText.($instructionNote ? "\n".$instructionNote : '')) : ['passages' => [], 'mode' => 'none'];

        if ($found['passages'] !== []) {
            $system .= "\n\n## Doküman parçaları\nAşağıdaki parçalar, kurumun dokümanlarından soruya en yakın bulunanlardır. Yanıtında bunlardan yararlandığında köşeli parantezle kaynak numarasını yaz (örn. [1]). Parçalarda olmayan bir bilgiyi dokümandan geliyormuş gibi sunma.\n\n"
                .collect($found['passages'])->map(fn (array $p) => "[{$p['n']}] {$p['title']}".($p['heading'] ? " — {$p['heading']}" : '')."\n{$p['content']}")->implode("\n\n");
        }

        if ($tools !== []) {
            $system .= "\n\n## Araçlar\nElindeki araçlarla sistemdeki kayıtlara bakabilirsin. Yalnızca gerektiğinde ve en fazla birkaç kez kullan; araçtan gelen bilgiye dayan, bulunamayanı uydurma.";
        }

        return [
            'sources' => array_map(fn (array $p) => ['n' => $p['n'], 'document_id' => $p['document_id'], 'title' => $p['title'], 'heading' => $p['heading'], 'score' => $p['score']], $found['passages']),
            'retrieval' => $found['mode'],
            'toolLog' => $toolLog,
            'toolsAttached' => $tools !== [],
            'toolsSkipped' => $toolsSkipped,
            'agent' => new DynamicAgent(
                $system, [], $tools,
                isset($settings['temperature']) ? (float) $settings['temperature'] : null,
                isset($settings['max_tokens']) ? (int) $settings['max_tokens'] : null,
                isset($settings['top_p']) ? (float) $settings['top_p'] : null,
                $tools === [] ? null : (int) config('ai.tools.max_steps', 5),
            ),
            'system' => $system,
            'prompt' => $prompt,
            'providerName' => $providerName,
            'model' => $model,
            'provider' => $provider,
        ];
    }

    /**
     * @param  array<int, string>  $targetFields
     * @param  array<string, mixed>|null  $meta
     * @param  array{provider: AiProvider, model: ?string}  $run
     * @param  list<array{provider: string, reason: string}>  $failovers  services skipped before this one answered
     */
    private function record(
        AiAgent $agent,
        Model $suggestable,
        User $user,
        ?string $instructionNote,
        array $targetFields,
        ?array $meta,
        array $run,
        string $text,
        ?string $conversationId,
        ?int $promptTokens,
        ?int $completionTokens,
        int $durationMs,
        array $failovers = [],
        int $retries = 0,
        ?array $structured = null,
        int $repairs = 0,
    ): AiAgentSuggestion {
        $suggestion = AiAgentSuggestion::create([
            'ai_agent_id' => $agent->id,
            // the exact state of the agent that wrote this: instructions, model, memory ...
            'ai_agent_version_id' => $agent->currentVersion()->id,
            'suggestable_type' => $suggestable->getMorphClass(),
            'suggestable_id' => $suggestable->getKey(),
            'requested_by_id' => $user->id,
            'instruction_note' => $instructionNote,
            'target_fields' => $targetFields,
            // which service and model answered, and how long it took (shown to system administrators)
            'meta' => [
                ...($meta ?? []),
                'provider' => $run['provider']->name,
                'driver' => $run['provider']->driver,
                'model' => $run['model'],
                'duration_ms' => $durationMs,
                ...($failovers === [] ? [] : ['failovers' => $failovers]),
                ...($retries > 0 ? ['retries' => $retries] : []),
                ...($repairs > 0 ? ['repairs' => $repairs] : []),
                ...($run['toolLog']->isEmpty() ? [] : ['tool_calls' => $run['toolLog']->all()]),
                ...($run['toolsSkipped'] ? ['tools_skipped' => $run['toolsSkipped']] : []),
                ...($run['sources'] === [] ? [] : ['sources' => $run['sources'], 'retrieval' => $run['retrieval']]),
            ],
            'response_text' => $text,
            'structured_output' => $structured,
            'conversation_id' => $conversationId,
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            // the exact request, only when the organisation chose to keep it (encrypted; purged after the retention period)
            'prompt_text' => config('ai.audit.store_prompts') ? "{$run['system']}\n\n---\n\n{$run['prompt']}" : null,
        ]);

        app(AiAudit::class)->run($suggestion, $suggestable, $user, [
            'agent_id' => $agent->id,
            'agent' => $agent->name,
            'agent_version' => $suggestion->agentVersion?->version,
            'provider' => $run['provider']->name,
            'model' => $run['model'],
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'fallback' => $failovers !== [],
            'background' => (bool) ($meta['background'] ?? false),
            'tool_calls' => count($run['toolLog']->all()),
        ]);

        $this->usage()->success('suggestion', $agent, $run['provider'], $run['model'], $user->id, $promptTokens, $completionTokens, $durationMs, $retries);

        return $suggestion;
    }

    /**
     * One plain question to the service an agent runs on (its first one), answered as text: no memory, output fields,
     * tools or documents. Used where the agent itself is not the subject, e.g. a model judging another answer.
     *
     * @return array{text: string, provider: string, model: ?string}
     */
    public function ask(AiAgent $agent, string $system, string $prompt): array
    {
        $target = $this->targets($agent)[0] ?? throw new RuntimeException('Bu ajana bir AI servisi atanmamış.');
        $turn = null;

        try {
            $turn = $this->takeEngineTurn($target);
            $run = $this->prepare($agent, $prompt, null, ['system_instructions' => $system, 'temperature' => 0], $target, null, false, null, true);

            try {
                $this->takeRateSlot($target['provider']);
                $response = $run['agent']->prompt($run['prompt'], [], $run['providerName'], $run['model'], 180);
            } finally {
                Ai::flushState();
            }
        } finally {
            $turn?->release();
        }

        return ['text' => $response->text, 'provider' => $run['provider']->name, 'model' => $run['model']];
    }

    /** @var array<string, array{passages: list<array<string, mixed>>, mode: string}> what was found for a question, so a retry does not search again */
    private array $retrievals = [];

    /** @return array{passages: list<array<string, mixed>>, mode: string} */
    private function passages(AiAgent $agent, User $user, string $query): array
    {
        $key = $agent->id.':'.$user->id.':'.md5($query);

        return $this->retrievals[$key] ??= $agent->documents()->exists()
            ? app(KnowledgeSearch::class)->retrieve($agent, $user, $query)
            : ['passages' => [], 'mode' => 'none'];
    }

    /**
     * Reads an answer against the agent's output schema. An answer that does not fit is sent back for correction
     * (config ai.structured.repair_attempts, once by default); one that still does not fit is a failure, because
     * a screen that expects fields cannot use free text. Returns the readable text, the field entries, the usage of
     * the correction calls (null when there were none) and how many corrections were needed.
     *
     * @param  Closure(string): array{text: string, usage: ?TextUsage}  $ask  sends a prompt to the same service and returns its answer
     * @return array{text: string, structured: list<array<string, mixed>>, usage: ?TextUsage, repairs: int}
     */
    private function structure(OutputSchema $schema, string $text, string $originalPrompt, Closure $ask): array
    {
        $repairs = 0;
        $usage = null;

        while (true) {
            $read = $schema->read($text);

            if ($read['entries'] !== null) {
                return ['text' => OutputSchema::toText($read['entries']), 'structured' => $read['entries'], 'usage' => $usage, 'repairs' => $repairs];
            }

            if ($repairs >= (int) config('ai.structured.repair_attempts', 1)) {
                Log::warning('An AI answer did not fit the agent\'s output schema.', ['errors' => $read['errors'], 'repairs' => $repairs]);

                throw new RuntimeException('AI servisi yanıtı istenen alanlarla veremedi ('.implode(' ', $read['errors']).'). Tekrar deneyin.');
            }

            $repairs++;
            $answer = $ask($schema->correctionPrompt($originalPrompt, $text, $read['errors']));
            $text = $answer['text'];

            if ($answer['usage'] !== null) {
                $usage = $usage?->add($answer['usage']) ?? $answer['usage'];
            }
        }
    }

    /**
     * One more question to the service that answered (the registration of a finished run is gone, so it is set up again).
     *
     * @param  array<string, mixed>|null  $draft
     * @param  array{provider: AiProvider, model: ?string, primary: bool}  $target
     * @return array{text: string, usage: ?TextUsage}
     */
    private function askAgain(AiAgent $agent, string $contextText, ?string $instructionNote, ?array $draft, array $target, string $prompt): array
    {
        $run = $this->prepare($agent, $contextText, $instructionNote, $draft, $target);

        try {
            $response = $run['agent']->prompt($prompt, [], $run['providerName'], $run['model'], 180);
        } finally {
            Ai::flushState();
        }

        return ['text' => $response->text, 'usage' => $response->usage];
    }

    private function usage(): AiUsageLog
    {
        return app(AiUsageLog::class);
    }

    /** The model to run on the built-in engine: the one asked for, or the only one installed. */
    private function localModel(?string $model): string
    {
        if (filled($model)) {
            return $model;
        }

        $installed = app(LocalModelStore::class)->ids();
        if (count($installed) === 1) {
            return $installed[0];
        }

        throw new RuntimeException($installed === []
            ? 'Yerel serviste indirilmiş model yok. Ayarlar > AI Servisleri > "Yerel Modelleri Yönet" bölümünden bir model indirin.'
            : 'Yerel serviste birden çok model var: ajanda veya serviste hangisinin kullanılacağını seçin.');
    }
}

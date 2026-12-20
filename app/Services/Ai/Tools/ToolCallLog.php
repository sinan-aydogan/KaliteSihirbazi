<?php

namespace App\Services\Ai\Tools;

/** What the tools did during one run: which, with what, whether it worked and how long it took. */
class ToolCallLog
{
    /** @var list<array{tool: string, arguments: array<string, mixed>, ok: bool, ms: int, reason: ?string}> */
    private array $calls = [];

    /** @param  array<string, mixed>  $arguments */
    public function add(string $tool, array $arguments, bool $ok, float $startedAt, ?string $reason = null): void
    {
        $this->calls[] = [
            'tool' => $tool,
            // the model's own search words, kept short
            'arguments' => collect($arguments)->map(fn ($value) => is_scalar($value) ? mb_substr((string) $value, 0, 200) : null)->all(),
            'ok' => $ok,
            'ms' => (int) round((microtime(true) - $startedAt) * 1000),
            'reason' => $reason,
        ];
    }

    /** @return list<array{tool: string, arguments: array<string, mixed>, ok: bool, ms: int, reason: ?string}> */
    public function all(): array
    {
        return $this->calls;
    }

    public function isEmpty(): bool
    {
        return $this->calls === [];
    }
}

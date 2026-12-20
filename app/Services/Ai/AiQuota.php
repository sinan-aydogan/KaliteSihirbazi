<?php

namespace App\Services\Ai;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationPriority;
use App\Models\AiAgent;
use App\Models\AiLimit;
use App\Models\AiProvider;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Collection;

/**
 * Monthly AI limits (see AiLimit): refuses a run whose limit is used up, and tells the system
 * administrators when a limit passes its warning point or is reached.
 */
class AiQuota
{
    /** @return Collection<int, AiLimit> the active limits that apply to this request */
    public function limitsFor(AiAgent $agent, ?int $userId, ?AiProvider $provider = null): Collection
    {
        return AiLimit::where('is_active', true)->where(function ($q) use ($agent, $userId, $provider) {
            $q->where('scope', 'global')
                ->orWhere(fn ($q) => $q->where('scope', 'agent')->where('scope_id', $agent->id));

            if ($userId) {
                $q->orWhere(fn ($q) => $q->where('scope', 'user')->where('scope_id', $userId));
            }

            if ($provider) {
                $q->orWhere(fn ($q) => $q->where('scope', 'provider')->where('scope_id', $provider->id));
            }
        })->get();
    }

    /**
     * Before a run: refuse when the system, the agent or the user has used up a limit that blocks.
     *
     * @throws QuotaExceededException
     */
    public function assertWithin(AiAgent $agent, ?int $userId): void
    {
        foreach ($this->limitsFor($agent, $userId)->where('scope', '!=', 'provider') as $limit) {
            if ($limit->block_at_limit && $limit->state() === 'full') {
                $this->announce($limit, 'full');

                throw new QuotaExceededException($this->message($limit));
            }
        }
    }

    /**
     * Before a run on one service: whether a blocking limit of that service is used up (the agent's next
     * service may take over). Returns the limit that stops it, or null.
     */
    public function blockingFor(AiProvider $provider): ?AiLimit
    {
        return AiLimit::where('is_active', true)->where('scope', 'provider')->where('scope_id', $provider->id)->get()
            ->first(fn (AiLimit $limit) => $limit->block_at_limit && $limit->state() === 'full');
    }

    /** After an answered run: warn the administrators when a limit has just passed its warning point or been reached. */
    public function afterUse(AiAgent $agent, ?int $userId, ?AiProvider $provider): void
    {
        foreach ($this->limitsFor($agent, $userId, $provider) as $limit) {
            $state = $limit->state();

            if ($state !== 'ok') {
                $this->announce($limit, $state);
            }
        }
    }

    public function message(AiLimit $limit): string
    {
        $target = match ($limit->scope) {
            'global' => 'Sistemin',
            'agent' => "\"{$limit->targetLabel()}\" ajanının",
            'user' => 'Sizin',
            default => "\"{$limit->targetLabel()}\" servisinin",
        };

        return "{$target} bu ayki AI kullanım limiti doldu; yeni istek yapılamıyor. Ay başında yenilenir ya da bir sistem yöneticisi limiti geçici olarak yükseltebilir.";
    }

    /** One notice per limit, state and month (a later boost of the limit allows a new one). */
    private function announce(AiLimit $limit, string $state): void
    {
        $admins = User::role('Sistem Yöneticisi')->get();

        if ($admins->isEmpty()) {
            return;
        }

        $used = $limit->used();
        $percent = (int) round(min($limit->ratio($used), 9.99) * 100);
        $target = $limit->scope === 'global' ? 'Sistem geneli' : $limit->targetLabel();

        app(NotificationService::class)->send([
            'title' => $state === 'full' ? "AI limiti doldu: {$target}" : "AI limiti %{$limit->warn_percent} eşiğini geçti: {$target}",
            'body' => "{$target} için bu ayki AI kullanımı limitin %{$percent}'ine ulaştı".($state === 'full' && $limit->block_at_limit ? '; yeni istekler engelleniyor.' : '.'),
            'category' => NotificationCategory::System,
            'priority' => $state === 'full' ? NotificationPriority::High : NotificationPriority::Normal,
            'action_url' => route('ai-limit.index', [], false),
            'subject' => $limit,
            'dedupe_key' => "ai-limit:{$limit->id}:{$state}:".now()->format('Y-m').':'.($limit->boosted() ? $limit->boost_until->timestamp : '0'),
        ], $admins);
    }
}

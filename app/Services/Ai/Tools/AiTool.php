<?php

namespace App\Services\Ai\Tools;

use App\Models\User;
use App\Support\ModulePermission;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;
use Throwable;

/**
 * A read-only look into the system that an agent may use while it answers. Every tool is built for the person
 * who asked, runs with that person's permissions (a module they may not view answers "not permitted"), is
 * capped in how much it returns, never throws into the model's loop and leaves a line in the call log.
 */
abstract class AiTool implements Tool
{
    /** The longest answer handed to the model, in characters. */
    public const MAX_RESULT_CHARS = 6000;

    public function __construct(protected readonly User $user, private readonly ToolCallLog $log) {}

    /** The tool's name as the model sees it (letters, digits, underscore). */
    abstract public static function key(): string;

    /** What people see in the agent form. */
    abstract public static function label(): string;

    /** The module permission the tool needs: [module, action]. @return array{0: string, 1: string} */
    abstract public static function permission(): array;

    /** Whether the person may use the tool at all (by default: may view the tool's module). */
    protected function authorized(): bool
    {
        [$module, $action] = static::permission();

        return ModulePermission::allows($this->user, $module, $action);
    }

    /** @param  array<string, mixed>  $arguments */
    abstract protected function run(array $arguments): string;

    public function name(): string
    {
        return static::key();
    }

    final public function handle(Request $request): Stringable|string
    {
        $arguments = $request->all();
        $started = microtime(true);
        try {
            if (count($this->log->all()) >= (int) config('ai.tools.max_calls', 8)) {
                $this->log->add(static::key(), $arguments, false, $started, 'limit');

                return 'Araç çağrı sınırına ulaşıldı; eldeki bilgiyle yanıtla.';
            }

            if (! $this->authorized()) {
                $this->log->add(static::key(), $arguments, false, $started, 'permission');

                return 'Bu bilgiye erişim yetkisi yok; kullanıcının bu modülü görüntüleme izni bulunmuyor.';
            }

            $result = $this->run($arguments);
            $this->log->add(static::key(), $arguments, true, $started);

            return mb_strlen($result) > self::MAX_RESULT_CHARS ? mb_substr($result, 0, self::MAX_RESULT_CHARS)."\n[Sonuç kısaltıldı]" : $result;
        } catch (Throwable $e) {
            report($e);
            $this->log->add(static::key(), $arguments, false, $started, 'error');

            // the model gets a plain sentence, never a stack trace or a query
            return 'Araç şu anda çalışmadı; bu bilgi olmadan devam et.';
        }
    }

    /** A number from the model's arguments kept inside bounds. @param  array<string, mixed>  $arguments */
    protected function limit(array $arguments, int $default = 5, int $max = 10): int
    {
        return max(1, min($max, (int) ($arguments['limit'] ?? $default)));
    }

    protected function clip(?string $text, int $length = 300): string
    {
        $text = trim(preg_replace('/\s+/', ' ', (string) $text));

        return mb_strlen($text) > $length ? mb_substr($text, 0, $length).'…' : $text;
    }
}

<?php

namespace App\Services\Ai\Tools;

use App\Models\User;
use Laravel\Ai\Contracts\Tool;

/** The tools an agent may be given. Only reading tools exist; adding one is adding a class here. */
class ToolRegistry
{
    /** @var list<class-string<AiTool>> */
    public const TOOLS = [SearchProblems::class, ProductHistory::class, SearchCapas::class, GetRecord::class];

    /** What the agent form offers. @return list<array{key: string, label: string, description: string}> */
    public static function catalog(): array
    {
        return array_map(function (string $class) {
            return ['key' => $class::key(), 'label' => $class::label(), 'description' => (new $class(new User, new ToolCallLog))->description()];
        }, self::TOOLS);
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return array_map(fn (string $class) => $class::key(), self::TOOLS);
    }

    /**
     * The tools of the given keys, built for the person who asked (unknown keys are ignored).
     *
     * @param  array<int, string>  $keys
     * @return list<Tool>
     */
    public static function make(array $keys, User $user, ToolCallLog $log): array
    {
        return collect(self::TOOLS)->filter(fn (string $class) => in_array($class::key(), $keys, true))->map(fn (string $class) => new $class($user, $log))->values()->all();
    }
}

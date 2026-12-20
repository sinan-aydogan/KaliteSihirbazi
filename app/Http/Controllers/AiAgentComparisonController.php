<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The winners people pick in the test area's compare mode, and how each setup has fared so far. */
class AiAgentComparisonController extends Controller
{
    private const SIDE_RULES = [
        'key' => 'required|string|max:100',
        'label' => 'required|string|max:200',
        'version' => 'nullable|integer',
        'model' => 'nullable|string|max:255',
        'provider' => 'nullable|string|max:255',
        'prompt_tokens' => 'nullable|integer',
        'completion_tokens' => 'nullable|integer',
        'duration_ms' => 'nullable|integer',
        'cost' => 'nullable|numeric',
    ];

    /** @return array{setups: list<array{key: string, label: string, wins: int, losses: int, ties: int}>, total: int} */
    public static function statsFor(AiAgent $agent): array
    {
        $comparisons = $agent->comparisons()->latest('id')->limit(500)->get(['side_a', 'side_b', 'winner']);
        $setups = [];

        foreach ($comparisons as $comparison) {
            foreach (['a' => 'b', 'b' => 'a'] as $side => $other) {
                $setup = $comparison->{"side_{$side}"};
                $entry = &$setups[$setup['key']];
                $entry ??= ['key' => $setup['key'], 'label' => $setup['label'], 'wins' => 0, 'losses' => 0, 'ties' => 0];

                match ($comparison->winner) {
                    $side => $entry['wins']++,
                    $other => $entry['losses']++,
                    default => $entry['ties']++,
                };
                unset($entry);
            }
        }

        usort($setups, fn ($x, $y) => [$y['wins'], $x['losses']] <=> [$x['wins'], $y['losses']]);

        return ['setups' => array_slice($setups, 0, 8), 'total' => $comparisons->count()];
    }

    public function store(Request $request, AiAgent $aiAgent): JsonResponse
    {
        $rules = ['record_id' => 'nullable|integer', 'winner' => 'required|in:a,b,tie', 'reason' => 'nullable|string|max:500'];
        foreach (self::SIDE_RULES as $field => $rule) {
            $rules["side_a.{$field}"] = $rule;
            $rules["side_b.{$field}"] = $rule;
        }
        $data = $request->validate($rules + ['side_a' => 'required|array', 'side_b' => 'required|array']);

        $aiAgent->comparisons()->create($data + ['user_id' => $request->user()->id]);

        return response()->json(self::statsFor($aiAgent));
    }
}

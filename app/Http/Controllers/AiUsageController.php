<?php

namespace App\Http\Controllers;

use App\Services\Ai\AiUsageReport;
use Illuminate\Http\Request;
use Inertia\Inertia;

/** The AI usage and cost dashboard (system administrators; guarded by the ai-agent permission). */
class AiUsageController extends Controller
{
    public function index(Request $request, AiUsageReport $report)
    {
        $data = $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'group' => 'nullable|in:day,month',
        ]);

        $to = isset($data['to']) ? now()->parse($data['to']) : now();
        $from = isset($data['from']) ? now()->parse($data['from']) : $to->copy()->subDays(29);
        $group = $data['group'] ?? 'day';

        return Inertia::render('Setting/Ai/Usage/IndexPage', [
            'report' => $report->build($from, $to, $group),
            'filters' => ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'group' => $group],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\CapaStatus;
use App\Enums\CustomerComplaintStatus;
use App\Enums\ProblemStatus;
use App\Models\Capa;
use App\Models\CustomerComplaint;
use App\Models\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTask;
use App\Models\Problem;
use App\Models\User;
use App\Services\Dashboard\MyWorkService;
use App\Support\ModulePermission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Personal start page: everyone sees their own pending work; summary tiles
 * and quick actions appear only for the modules the user may use.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request, MyWorkService $myWork): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Line operators with no module permissions only use the quality point terminal.
        if ($user->getAllPermissions()->isEmpty() && $user->qualityPoints()->where('quality_points.is_active', true)->exists()) {
            return redirect()->route('terminal.index');
        }

        return Inertia::render('Dashboard', [
            'myWork' => $myWork->for($user),
            'summary' => $this->summary($user),
            'quickActions' => $this->quickActions($user),
        ]);
    }

    /** @return list<array{key: string, label: string, value: int, tone: string, url: string}> */
    private function summary(User $user): array
    {
        $tiles = [];
        $can = fn (string $module) => ModulePermission::allows($user, $module, 'view');

        if ($can('problem')) {
            $tiles[] = ['key' => 'problems', 'label' => 'Açık uygunsuzluk', 'value' => Problem::query()->whereIn('status', [ProblemStatus::Open, ProblemStatus::UnderReview])->count(), 'tone' => 'red', 'url' => route('problem.index', [], false)];
        }
        if ($can('capa')) {
            $open = Capa::query()->whereNotIn('status', [CapaStatus::ClosedEffective, CapaStatus::ClosedIneffective]);
            $tiles[] = ['key' => 'capas', 'label' => 'Açık DÖF', 'value' => (clone $open)->count(), 'tone' => 'orange', 'url' => route('capa.index', [], false)];
            $tiles[] = ['key' => 'overdue_capas', 'label' => 'Termini geçmiş DÖF', 'value' => $open->whereNotNull('due_date')->whereDate('due_date', '<', today())->count(), 'tone' => 'red', 'url' => route('capa.index', [], false)];
        }
        if ($can('customer-complaint')) {
            $tiles[] = ['key' => 'complaints', 'label' => 'Açık müşteri şikâyeti', 'value' => CustomerComplaint::query()->whereNotIn('status', [CustomerComplaintStatus::Closed, CustomerComplaintStatus::Resolved])->count(), 'tone' => 'orange', 'url' => route('customer-complaint.index', [], false)];
        }
        if ($can('measurement-device')) {
            $tiles[] = ['key' => 'calibrations', 'label' => '30 gün içinde kalibrasyon', 'value' => MeasurementDeviceCalibrationTask::query()->where('status', false)->whereDate('planned_date', '<=', today()->addDays(30))->count(), 'tone' => 'blue', 'url' => route('measurement-device.index', [], false)];
        }

        return $tiles;
    }

    /** @return array<int, array{label: string, icon: string, url: string}> */
    private function quickActions(User $user): array
    {
        $actions = [
            ['module' => 'ohs-incident', 'action' => 'create', 'label' => 'Kaza / ramak kala bildir', 'icon' => 'person-falling', 'route' => 'ohs-incident.index', 'params' => ['new' => 1]],
            ['module' => 'maintenance-record', 'action' => 'create', 'label' => 'Makine arızası bildir', 'icon' => 'screwdriver-wrench', 'route' => 'maintenance-record.index', 'params' => ['new' => 1]],
            ['module' => 'kaizen-suggestion', 'action' => 'create', 'label' => 'Kaizen önerisi ver', 'icon' => 'lightbulb', 'route' => 'kaizen-suggestion.create'],
            ['module' => 'problem', 'action' => 'create', 'label' => 'Uygunsuzluk bildir', 'icon' => 'triangle-exclamation', 'route' => 'problem.create'],
            ['module' => 'customer-complaint', 'action' => 'create', 'label' => 'Şikâyet kaydet', 'icon' => 'comment-dots', 'route' => 'customer-complaint.create'],
            ['module' => 'document', 'action' => 'view', 'label' => 'Dokümanlar', 'icon' => 'file', 'route' => 'document.index'],
        ];

        return collect($actions)
            ->filter(fn ($a) => ModulePermission::allows($user, $a['module'], $a['action']) && app('router')->has($a['route']))
            ->map(fn ($a) => ['label' => $a['label'], 'icon' => $a['icon'], 'url' => route($a['route'], $a['params'] ?? [], false)])
            ->values()
            ->all();
    }
}

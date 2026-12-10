<?php

namespace App\Services\Notification;

use App\Enums\AccreditationStatus;
use App\Enums\CapaActionStatus;
use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationPriority;
use App\Enums\Quality\ObjectiveStatus;
use App\Enums\Quality\ReviewDecisionStatus;
use App\Models\Capa;
use App\Models\CapaAction;
use App\Models\CompanyAccreditation;
use App\Models\CustomerComplaint;
use App\Models\EquipmentOperatorAuthorization;
use App\Models\HumanResources\Education\EducationParticipation;
use App\Models\HumanResources\Employee\Employee;
use App\Models\ManagementReviewDecision;
use App\Models\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTask;
use App\Models\QualityObjective;
use App\Models\Risk;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\User;
use App\Registers\RegisterRepository;
use App\Services\Quality\QualityObjectiveService;
use App\Support\ModulePermission;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Daily scan that turns silent due dates into notifications (in-app + e-mail).
 * Each reminder carries a dedupe key that includes the date being reminded
 * about, so a record is reminded once per stage ("upcoming" and "overdue")
 * and again only if its date is moved.
 */
class DueDateReminderService
{
    public function __construct(private readonly NotificationService $notifications) {}

    /** @return array<string, int> number of notifications sent per source */
    public function run(): array
    {
        return [
            'calibration' => $this->calibrations(),
            'capa' => $this->capas(),
            'capa_action' => $this->capaActions(),
            'risk_review' => $this->riskReviews(),
            'accreditation' => $this->accreditations(),
            'education' => $this->educationValidity(),
            'operator_authorization' => $this->operatorAuthorizations(),
            'customer_complaint' => $this->complaintResponses(),
            'supplier_evaluation' => $this->supplierEvaluations(),
            'quality_objective' => $this->objectiveMeasurements(),
            'management_review_decision' => $this->reviewDecisions(),
            'registers' => $this->registerWork(),
        ];
    }

    private function calibrations(): int
    {
        $days = (int) (json_decode(Setting::where('code', 'calibration_reminder_days')->value('value') ?? '30') ?: 30);
        $sent = 0;

        $tasks = MeasurementDeviceCalibrationTask::with('device.calibrationSupervisor.account', 'device.deviceSupervisor.account')
            ->where('status', false)
            ->whereDate('planned_date', '<=', today()->addDays($days))
            ->whereHas('device', fn ($q) => $q->active())
            ->get();

        foreach ($tasks as $task) {
            $device = $task->device;
            $overdue = $task->planned_date->lt(today());
            $users = $this->usersOfEmployees([$device->calibrationSupervisor, $device->deviceSupervisor]);

            $sent += $this->remind($task, $task->planned_date, $overdue, $users, [
                'title' => ($overdue ? 'Kalibrasyon gecikti: ' : 'Kalibrasyon yaklaşıyor: ').$device->code,
                'body' => "{$device->code} kodlu ölçüm cihazının kalibrasyonu {$task->planned_date->format('d.m.Y')} tarihinde planlandı.",
                'action_url' => route('measurement-device.show', $device->id, false),
            ]);
        }

        return $sent;
    }

    private function capas(): int
    {
        $sent = 0;

        $capas = Capa::with('responsible')
            ->whereNotNull('due_date')
            ->whereNotNull('responsible_id')
            ->whereNull('closed_at')
            ->whereDate('due_date', '<=', today()->addDays(3))
            ->get()
            ->reject(fn (Capa $capa) => $capa->status->isClosed());

        foreach ($capas as $capa) {
            $overdue = $capa->due_date->lt(today());

            $sent += $this->remind($capa, $capa->due_date, $overdue, [$capa->responsible], [
                'title' => ($overdue ? 'DÖF süresi geçti: ' : 'DÖF termini yaklaşıyor: ').$capa->code,
                'body' => "{$capa->code} - {$capa->title} DÖF kaydının termin tarihi {$capa->due_date->format('d.m.Y')}.",
                'action_url' => route('capa.show', $capa->id, false),
            ]);
        }

        return $sent;
    }

    private function capaActions(): int
    {
        $sent = 0;

        $actions = CapaAction::with('responsible', 'capa')
            ->whereNotNull('due_date')
            ->whereNotNull('responsible_id')
            ->where('status', '!=', CapaActionStatus::Done)
            ->whereDate('due_date', '<=', today()->addDays(2))
            ->get();

        foreach ($actions as $action) {
            $overdue = $action->due_date->lt(today());

            $sent += $this->remind($action, $action->due_date, $overdue, [$action->responsible], [
                'title' => ($overdue ? 'DÖF aksiyonu gecikti: ' : 'DÖF aksiyon termini yaklaşıyor: ').$action->capa?->code,
                'body' => "Aksiyon: {$action->description}\nTermin: {$action->due_date->format('d.m.Y')}",
                'action_url' => $action->capa ? route('capa.show', $action->capa_id, false) : null,
            ]);
        }

        return $sent;
    }

    private function riskReviews(): int
    {
        $sent = 0;

        $risks = Risk::with('riskOwner')
            ->whereNotNull('next_review_date')
            ->whereNotNull('risk_owner_id')
            ->whereNull('closed_at')
            ->whereDate('next_review_date', '<=', today()->addDays(7))
            ->get()
            ->reject(fn (Risk $risk) => $risk->status->isClosed());

        foreach ($risks as $risk) {
            $overdue = $risk->next_review_date->lt(today());

            $sent += $this->remind($risk, $risk->next_review_date, $overdue, [$risk->riskOwner], [
                'title' => ($overdue ? 'Risk gözden geçirmesi gecikti: ' : 'Risk gözden geçirmesi yaklaşıyor: ').$risk->code,
                'body' => "{$risk->code} - {$risk->title} riskinin gözden geçirme tarihi {$risk->next_review_date->format('d.m.Y')}.",
                'action_url' => route('risk.show', $risk->id, false),
            ]);
        }

        return $sent;
    }

    private function accreditations(): int
    {
        $sent = 0;
        $qualityManagers = User::whereHas('roles', fn ($q) => $q->where('name', 'Kalite Yöneticisi'))->get();

        if ($qualityManagers->isEmpty()) {
            return 0;
        }

        $accreditations = CompanyAccreditation::with('standard')
            ->where('status', AccreditationStatus::Active)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', today()->addDays(60))
            ->get();

        foreach ($accreditations as $accreditation) {
            $overdue = $accreditation->expiry_date->lt(today());
            $name = $accreditation->standard?->name ?? $accreditation->certificate_number;

            $sent += $this->remind($accreditation, $accreditation->expiry_date, $overdue, $qualityManagers, [
                'title' => ($overdue ? 'Sertifika süresi doldu: ' : 'Sertifika süresi doluyor: ').$name,
                'body' => "{$accreditation->certificate_number} numaralı sertifikanın geçerlilik bitişi {$accreditation->expiry_date->format('d.m.Y')}.",
                'action_url' => $accreditation->standard_id ? route('company-accreditation.index', $accreditation->standard_id, false) : null,
            ]);
        }

        return $sent;
    }

    private function educationValidity(): int
    {
        $sent = 0;

        $participations = EducationParticipation::with('user', 'education')
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', today()->addDays(30))
            ->get();

        foreach ($participations as $participation) {
            $overdue = $participation->expires_at->lt(today());
            $educationName = $participation->education?->name ?? 'Eğitim';

            $sent += $this->remind($participation, $participation->expires_at, $overdue, [$participation->user], [
                'title' => ($overdue ? 'Eğitim geçerliliği doldu: ' : 'Eğitim geçerliliği doluyor: ').$educationName,
                'body' => "{$educationName} eğitiminizin geçerliliği {$participation->expires_at->format('d.m.Y')} tarihinde bitiyor.",
                'action_url' => $participation->education_id ? route('education.show', $participation->education_id, false) : null,
            ]);
        }

        return $sent;
    }

    private function operatorAuthorizations(): int
    {
        $sent = 0;

        $authorizations = EquipmentOperatorAuthorization::with('employee.account', 'equipment')
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', today()->addDays(30))
            ->get();

        foreach ($authorizations as $authorization) {
            $overdue = $authorization->expires_at->lt(today());
            $equipment = $authorization->equipment?->code ?? $authorization->equipment?->name ?? 'ekipman';
            $users = $this->usersOfEmployees([$authorization->employee]);

            $sent += $this->remind($authorization, $authorization->expires_at, $overdue, $users, [
                'title' => ($overdue ? 'Operatör yetkisi doldu: ' : 'Operatör yetkisi doluyor: ').$equipment,
                'body' => "{$equipment} için operatör yetkinizin geçerliliği {$authorization->expires_at->format('d.m.Y')}.",
            ]);
        }

        return $sent;
    }

    /** Periodic supplier re-evaluations (ISO 9001 8.4.1), to the quality managers. */
    private function supplierEvaluations(): int
    {
        $qualityManagers = User::whereHas('roles', fn ($q) => $q->where('name', 'Kalite Yöneticisi'))->get();
        if ($qualityManagers->isEmpty()) {
            return 0;
        }

        $sent = 0;
        $suppliers = Supplier::where('is_active', true)
            ->whereNotNull('next_evaluation_date')
            ->whereDate('next_evaluation_date', '<=', today()->addDays(14))
            ->get();

        foreach ($suppliers as $supplier) {
            $overdue = $supplier->next_evaluation_date->lt(today());

            $sent += $this->remind($supplier, $supplier->next_evaluation_date, $overdue, $qualityManagers, [
                'title' => ($overdue ? 'Tedarikçi değerlendirmesi gecikti: ' : 'Tedarikçi değerlendirmesi yaklaşıyor: ').$supplier->name,
                'body' => "{$supplier->code} - {$supplier->name} tedarikçisinin periyodik değerlendirme tarihi {$supplier->next_evaluation_date->format('d.m.Y')}.",
                'action_url' => route('supplier.show', $supplier->id, false),
            ]);
        }

        return $sent;
    }

    /** Manual quality objectives whose last finished period has no value yet, to the objective owner. */
    private function objectiveMeasurements(): int
    {
        $sent = 0;
        $objectives = QualityObjective::with('owner')
            ->where('status', ObjectiveStatus::Active)
            ->where('indicator', 'manual')
            ->whereNotNull('owner_id')
            ->get();

        foreach ($objectives as $objective) {
            $period = collect(app(QualityObjectiveService::class)->periods($objective))
                ->filter(fn ($p) => $p['end']->lt(today()))
                ->last();
            if (! $period || $objective->measurements()->whereDate('period_start', $period['start'])->exists()) {
                continue;
            }
            $overdue = $period['end']->lt(today()->subDays(7));

            $sent += $this->remind($objective, $period['end'], $overdue, [$objective->owner], [
                'title' => 'Kalite hedefi ölçümü bekleniyor: '.$objective->code,
                'body' => "{$objective->title} hedefinin {$period['start']->format('d.m.Y')} - {$period['end']->format('d.m.Y')} dönemi için değer girilmedi.",
                'action_url' => route('quality-objective.show', $objective->id, false),
            ]);
        }

        return $sent;
    }

    /** Open management review decisions near or past their due date, to the responsible person. */
    private function reviewDecisions(): int
    {
        $sent = 0;
        $decisions = ManagementReviewDecision::with(['responsible', 'review:id,code'])
            ->where('status', ReviewDecisionStatus::Open)
            ->whereNotNull('responsible_id')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', today()->addDays(7))
            ->get();

        foreach ($decisions as $decision) {
            $overdue = $decision->due_date->lt(today());

            $sent += $this->remind($decision, $decision->due_date, $overdue, [$decision->responsible], [
                'title' => ($overdue ? 'YGG kararının termini geçti: ' : 'YGG kararının termini yaklaşıyor: ').$decision->review?->code,
                'body' => "{$decision->description} — termin {$decision->due_date->format('d.m.Y')}.",
                'action_url' => route('management-review.show', $decision->management_review_id, false),
            ]);
        }

        return $sent;
    }

    private function complaintResponses(): int
    {
        $sent = 0;

        $complaints = CustomerComplaint::with('reportedBy')
            ->whereNotNull('response_due_date')
            ->whereNotNull('reported_by_id')
            ->whereNull('first_response_at')
            ->whereNull('closed_at')
            ->whereDate('response_due_date', '<=', today()->addDays(2))
            ->get()
            ->reject(fn (CustomerComplaint $complaint) => $complaint->status->isClosed());

        foreach ($complaints as $complaint) {
            $due = $complaint->response_due_date instanceof CarbonInterface ? $complaint->response_due_date : Carbon::parse($complaint->response_due_date);
            $overdue = $due->lt(today());

            $sent += $this->remind($complaint, $due, $overdue, [$complaint->reportedBy], [
                'title' => ($overdue ? 'Şikayet yanıt süresi geçti: ' : 'Şikayet yanıt süresi yaklaşıyor: ').$complaint->code,
                'body' => "{$complaint->code} - {$complaint->title} şikayetine {$due->format('d.m.Y')} tarihine kadar ilk yanıt verilmeli.",
                'action_url' => route('customer-complaint.show', $complaint->id, false),
            ]);
        }

        return $sent;
    }

    /**
     * Register modules (legal requirements, OHS, environment, maintenance,
     * FMEA, ...): every dated item on a user's start page that is due within
     * a week or overdue is also sent to that user, once per date and stage.
     */
    private function registerWork(): int
    {
        $sent = 0;
        $registers = app(RegisterRepository::class)->all();
        $limit = today()->addDays(7);

        User::where('is_active', true)->chunkById(200, function ($users) use ($registers, $limit, &$sent) {
            foreach ($users as $user) {
                foreach ($registers as $register) {
                    if (! ModulePermission::allows($user, $register->module(), 'view')) {
                        continue;
                    }
                    foreach ($register->myWork($user) as $work) {
                        if (empty($work['due'])) {
                            continue;
                        }
                        $due = Carbon::parse($work['due'])->startOfDay();
                        if ($due->gt($limit)) {
                            continue;
                        }
                        $overdue = $due->lt(today());
                        $key = sprintf('due:register:%s:%s:%s:%s:%s', $register->key(), $work['code'] ?? md5((string) $work['url']), $due->toDateString(), $overdue ? 'overdue' : 'upcoming', $user->id);
                        $message = $this->notifications->send([
                            'title' => ($overdue ? 'Süresi geçti: ' : 'Yaklaşan iş: ').$work['reason'],
                            'body' => trim(($work['code'] ? $work['code'].' ' : '').$work['title']).' — '.$due->format('d.m.Y'),
                            'action_url' => $work['url'],
                            'category' => NotificationCategory::DueDate,
                            'priority' => $overdue ? NotificationPriority::High : NotificationPriority::Normal,
                            'dedupe_key' => $key,
                            'channels' => [NotificationChannel::Database, NotificationChannel::Mail],
                        ], collect([$user]));
                        $sent += $message ? 1 : 0;
                    }
                }
            }
        });

        return $sent;
    }

    /**
     * @param  iterable<User|null>  $users
     * @param  array{title: string, body: string, action_url?: ?string}  $content
     */
    private function remind(Model $subject, CarbonInterface $date, bool $overdue, iterable $users, array $content): int
    {
        $recipients = collect($users)->filter()->unique('id');

        if ($recipients->isEmpty()) {
            return 0;
        }

        $stage = $overdue ? 'overdue' : 'upcoming';
        $key = sprintf('due:%s:%s:%s:%s', $subject->getMorphClass(), $subject->getKey(), $date->toDateString(), $stage);

        $message = $this->notifications->send([
            ...$content,
            'category' => NotificationCategory::DueDate,
            'priority' => $overdue ? NotificationPriority::High : NotificationPriority::Normal,
            'subject' => $subject,
            'dedupe_key' => $key,
            'channels' => [NotificationChannel::Database, NotificationChannel::Mail],
        ], $recipients);

        return $message ? 1 : 0;
    }

    /**
     * @param  array<int, Employee|null>  $employees
     * @return Collection<int, User>
     */
    private function usersOfEmployees(array $employees): Collection
    {
        return collect($employees)->filter()->map(fn (Employee $e) => $e->account)->filter();
    }
}

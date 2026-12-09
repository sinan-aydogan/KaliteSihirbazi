<?php

namespace App\Services\QualityForm;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationPriority;
use App\Enums\QualityForm\RuleOperator;
use App\Models\HumanResources\Employee\Employee;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\QualityForm\QualityPoint;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Collection;

/**
 * Form rules: "if <field> <operator> <value>, notify <people>". Evaluated on
 * every saved measurement; each triggered rule becomes one notification.
 */
class QualityRuleEngine
{
    public function __construct(private NotificationService $notifications) {}

    /**
     * @param  list<array<string, mixed>>  $rules
     * @param  array<string, mixed>  $values
     * @param  array<string, array<string, mixed>>  $evaluations
     * @return list<array<string, mixed>> the rules that fired
     */
    public function evaluate(array $rules, array $values, array $evaluations): array
    {
        return array_values(array_filter($rules, function (array $rule) use ($values, $evaluations) {
            $value = $values[$rule['field']] ?? null;
            if ($value === null) {
                return false;
            }

            $target = $rule['value'] ?? null;

            return match (RuleOperator::from($rule['operator'])) {
                RuleOperator::LessThan => $value < $target,
                RuleOperator::LessOrEqual => $value <= $target,
                RuleOperator::GreaterThan => $value > $target,
                RuleOperator::GreaterOrEqual => $value >= $target,
                RuleOperator::Equal => $this->same($value, $target),
                RuleOperator::NotEqual => ! $this->same($value, $target),
                RuleOperator::OutOfSpec => ($evaluations[$rule['field']]['result'] ?? 'ok') !== 'ok',
            };
        }));
    }

    public function notify(QualityMeasurement $measurement): int
    {
        $measurement->loadMissing('form', 'version', 'qualityPoint.department.manager.account', 'user');
        $sent = 0;

        foreach ($measurement->triggered_rules ?? [] as $rule) {
            $field = $measurement->version->field($rule['field']) ?? ['label' => $rule['field'], 'unit' => null];
            $value = $this->display($measurement->values[$rule['field']] ?? null, $field['unit'] ?? null);
            $condition = RuleOperator::from($rule['operator'])->symbol()
                .(RuleOperator::from($rule['operator'])->needsValue() ? ' '.$this->display($rule['value'], $field['unit'] ?? null) : '');

            $message = $this->notifications->send([
                'title' => "{$measurement->form->name}: {$field['label']} {$value}",
                'body' => collect([
                    $rule['message'] ?? null,
                    "Kural: {$field['label']} {$condition}",
                    "Kalite noktası: {$measurement->qualityPoint->name}",
                    'Giren: '.($measurement->user->name ?? '-').' · '.$measurement->measured_at->format('d.m.Y H:i'),
                ])->filter()->implode("\n"),
                'category' => NotificationCategory::Rule,
                'priority' => NotificationPriority::tryFrom($rule['priority'] ?? 'high') ?? NotificationPriority::High,
                'action_url' => route('quality-measurement.show', $measurement, false),
                'subject' => $measurement,
                'dedupe_key' => "rule:{$measurement->id}:{$rule['key']}",
                'channels' => ($rule['send_mail'] ?? false)
                    ? [NotificationChannel::Database, NotificationChannel::Mail]
                    : [NotificationChannel::Database],
            ], $this->recipients($rule, $measurement->qualityPoint));

            $sent += $message ? 1 : 0;
        }

        return $sent;
    }

    /**
     * @param  array<string, mixed>  $rule
     * @return Collection<int, int>
     */
    public function recipients(array $rule, QualityPoint $point): Collection
    {
        $ids = collect(array_map('intval', is_array($rule['user_ids'] ?? null) ? $rule['user_ids'] : []));

        if ($rule['role_ids'] ?? []) {
            $ids = $ids->merge(User::whereHas('roles', fn ($q) => $q->whereIn('id', $rule['role_ids']))->pluck('id'));
        }

        $manager = $point->department?->manager;
        $managerAccount = $manager instanceof Employee ? $manager->account : null;
        if (($rule['notify_point_manager'] ?? false) && $managerAccount instanceof User) {
            $ids->push($managerAccount->id);
        }

        return $ids->map(fn ($id) => (int) $id)->unique()->values();
    }

    private function same(mixed $value, mixed $target): bool
    {
        if (is_bool($value)) {
            return $value === (bool) $target;
        }
        if (is_numeric($value) && is_numeric($target)) {
            return $value + 0 == $target + 0;
        }

        return mb_strtolower(trim((string) $value)) === mb_strtolower(trim((string) $target));
    }

    private function display(mixed $value, ?string $unit): string
    {
        $text = match (true) {
            is_bool($value) => $value ? 'Uygun' : 'Uygun değil',
            is_float($value) => rtrim(rtrim(number_format($value, 4, ',', '.'), '0'), ','),
            default => (string) $value,
        };

        return trim($text.' '.($unit ?? ''));
    }
}

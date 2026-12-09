<?php

namespace App\Services\Notification;

use App\Models\HumanResources\Employee\Employee;
use App\Models\Notification\NotificationAudienceList;
use App\Models\User;
use App\Support\ModulePermission;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Turns an audience definition into user ids:
 *
 *   mode: all | my_department | custom | list
 *   department_ids / user_ids          (custom: either is enough)
 *   exclude_department_ids / exclude_user_ids
 *   list_id                            (list: a saved definition of the sender)
 *
 * Departments include their sub-departments. The sender is only included
 * when they pick themself by name. A manager without the notification-center
 * permission is limited to their own team: "all" means everyone they manage,
 * and naming anyone outside the team is refused.
 */
class AudienceResolver
{
    public const MODES = ['all', 'my_department', 'custom', 'list'];

    public function __construct(private readonly OrganizationHierarchyService $hierarchy) {}

    /** @return array<string, mixed> */
    public static function rules(bool $allowList = true): array
    {
        return [
            'audience' => ['required', 'array'],
            'audience.mode' => ['required', Rule::in($allowList ? self::MODES : array_diff(self::MODES, ['list']))],
            'audience.department_ids' => ['array'],
            'audience.department_ids.*' => ['integer'],
            'audience.user_ids' => ['array'],
            'audience.user_ids.*' => ['integer'],
            'audience.exclude_department_ids' => ['array'],
            'audience.exclude_department_ids.*' => ['integer'],
            'audience.exclude_user_ids' => ['array'],
            'audience.exclude_user_ids.*' => ['integer'],
            'audience.list_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * Keep only the known keys, as integers.
     *
     * @param  array<string, mixed>  $audience
     * @return array{mode: string, department_ids: list<int>, user_ids: list<int>, exclude_department_ids: list<int>, exclude_user_ids: list<int>, list_id: int|null}
     */
    public static function normalize(array $audience): array
    {
        $ids = fn (string $key): array => array_values(array_unique(array_filter(
            array_map('intval', (array) ($audience[$key] ?? [])),
            fn (int $id) => $id > 0,
        )));

        return [
            'mode' => in_array($audience['mode'] ?? null, self::MODES, true) ? $audience['mode'] : 'custom',
            'department_ids' => $ids('department_ids'),
            'user_ids' => $ids('user_ids'),
            'exclude_department_ids' => $ids('exclude_department_ids'),
            'exclude_user_ids' => $ids('exclude_user_ids'),
            'list_id' => isset($audience['list_id']) ? (int) $audience['list_id'] : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $audience
     * @return Collection<int, int>
     *
     * @throws ValidationException
     */
    public function resolve(User $sender, array $audience): Collection
    {
        $audience = self::normalize($audience);

        if ($audience['mode'] === 'list') {
            $list = NotificationAudienceList::where('owner_id', $sender->id)->find($audience['list_id']);

            if (! $list) {
                throw ValidationException::withMessages(['audience.list_id' => __('messages.notification.listMissing')]);
            }

            $definition = self::normalize($list->definition);
            $definition['mode'] = $definition['mode'] === 'list' ? 'custom' : $definition['mode'];

            return $this->resolve($sender, $definition);
        }

        $isAdmin = ModulePermission::allows($sender, 'notification-center', 'create');
        $team = $isAdmin ? null : $this->hierarchy->subordinateUserIds($sender);

        $ids = match ($audience['mode']) {
            'all' => $isAdmin ? User::pluck('id') : $team,
            'my_department' => $this->hierarchy->userIdsInDepartments($this->hierarchy->withDescendants($this->ownDepartmentIds($sender))),
            default => $this->hierarchy->userIdsInDepartments($this->hierarchy->withDescendants(collect($audience['department_ids']))),
        };

        // Group audiences never include the sender; naming yourself does
        $ids = $ids->reject(fn (int $id) => $id === $sender->id);

        if ($audience['mode'] === 'custom') {
            $ids = $ids->merge($audience['user_ids']);
        }

        $excluded = $this->hierarchy->userIdsInDepartments($this->hierarchy->withDescendants(collect($audience['exclude_department_ids'])))
            ->merge($audience['exclude_user_ids']);

        $ids = $ids->map(fn ($id) => (int) $id)->unique()->diff($excluded)->values();

        if ($team !== null) {
            $outside = $ids->diff($team)->reject(fn (int $id) => $id === $sender->id);

            if ($outside->isNotEmpty()) {
                throw ValidationException::withMessages(['audience' => __('messages.notification.outsideTeam')]);
            }
        }

        // Only real accounts
        return User::whereIn('id', $ids)->pluck('id')->values();
    }

    /** @return Collection<int, int> */
    private function ownDepartmentIds(User $user): Collection
    {
        $employee = $user->accountable;

        /** @var Collection<int, int> $ids */
        $ids = collect();

        return $employee instanceof Employee && $employee->department_id
            ? $ids->push((int) $employee->department_id)
            : $ids;
    }
}

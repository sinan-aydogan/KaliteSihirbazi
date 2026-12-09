<?php

namespace App\Http\Controllers\Notification;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationPriority;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Notification\NotificationMessage;
use App\Models\User;
use App\Services\Notification\NotificationService;
use App\Services\Notification\OrganizationHierarchyService;
use App\Support\ModulePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * Announcements a user sends, and the read / acknowledgement / response
 * tracking for them. A manager can address (and therefore track) only the
 * people in the departments they manage; the notification-center
 * administrator can address everyone.
 */
class SentNotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notifications,
        private readonly OrganizationHierarchyService $hierarchy,
    ) {}

    public function index(Request $request)
    {
        $messages = NotificationMessage::withCount([
            'recipients',
            'recipients as read_count' => fn ($q) => $q->whereNotNull('read_at'),
            'recipients as acknowledged_count' => fn ($q) => $q->whereNotNull('acknowledged_at'),
        ])
            ->where('sender_id', $request->user()->id)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Modules/Notification/SentPage', [
            'tableData' => $messages,
            'audience' => $this->audienceFor($request->user()),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', Rule::enum(NotificationPriority::class)],
            'user_ids' => ['array'],
            'user_ids.*' => ['integer'],
            'department_ids' => ['array'],
            'department_ids.*' => ['integer'],
            'requires_acknowledgement' => ['boolean'],
            'response_options' => ['array', 'max:6'],
            'response_options.*' => ['string', 'max:60'],
            'response_deadline' => ['nullable', 'date', 'after:now'],
            'send_mail' => ['boolean'],
        ]);

        $recipientIds = $this->resolveRecipients($user, $validated['user_ids'] ?? [], $validated['department_ids'] ?? []);

        if ($recipientIds->isEmpty()) {
            throw ValidationException::withMessages(['user_ids' => __('messages.notification.noRecipients')]);
        }

        $channels = [NotificationChannel::Database];
        if ($validated['send_mail'] ?? false) {
            $channels[] = NotificationChannel::Mail;
        }

        $message = $this->notifications->send([
            'title' => $validated['title'],
            'body' => $validated['body'] ?? null,
            'category' => NotificationCategory::Announcement,
            'priority' => NotificationPriority::from($validated['priority']),
            'requires_acknowledgement' => $validated['requires_acknowledgement'] ?? false,
            'response_options' => $validated['response_options'] ?? null,
            'response_deadline' => $validated['response_deadline'] ?? null,
            'channels' => $channels,
        ], $recipientIds, $user);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.notification.sent', ['count' => $recipientIds->count()])]);

        return redirect()->route('notification.sent.show', $message);
    }

    public function show(Request $request, NotificationMessage $message)
    {
        $user = $request->user();
        $isCenterAdmin = ModulePermission::allows($user, 'notification-center', 'view');

        abort_unless($message->sender_id === $user->id || $isCenterAdmin, 403);

        return Inertia::render('Modules/Notification/MessagePage', self::messageDetail($message, $this->notifications));
    }

    /** @return array<string, mixed> */
    public static function messageDetail(NotificationMessage $message, NotificationService $notifications): array
    {
        $message->load(['sender:id,name', 'recipients.user:id,name,email', 'recipients.deliveries']);

        return [
            'message' => [
                'id' => $message->id,
                'title' => $message->title,
                'body' => $message->body,
                'category_label' => $message->category->label(),
                'priority' => $message->priority->value,
                'priority_label' => $message->priority->label(),
                'sender' => $message->sender?->name,
                'requires_acknowledgement' => $message->requires_acknowledgement,
                'response_options' => $message->response_options ?? [],
                'response_deadline' => $message->response_deadline?->toIso8601String(),
                'channels' => $message->channels,
                'created_at' => $message->created_at?->toIso8601String(),
            ],
            'stats' => $notifications->stats($message),
            'recipients' => $message->recipients->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->user?->name,
                'email' => $r->user?->email,
                'read_at' => $r->read_at?->toIso8601String(),
                'acknowledged_at' => $r->acknowledged_at?->toIso8601String(),
                'response_label' => $message->responseLabel($r->response_key),
                'response_note' => $r->response_note,
                'responded_at' => $r->responded_at?->toIso8601String(),
                'deliveries' => $r->deliveries->map(fn ($d) => [
                    'channel' => $d->channel->label(),
                    'status' => $d->status->value,
                    'status_label' => $d->status->label(),
                    'error' => $d->error,
                    'sent_at' => $d->sent_at?->toIso8601String(),
                ]),
            ])->sortBy('name')->values(),
        ];
    }

    /**
     * People and departments this user may address.
     *
     * @return array{all: bool, users: Collection, departments: Collection}
     */
    private function audienceFor(User $user): array
    {
        if (ModulePermission::allows($user, 'notification-center', 'create')) {
            return [
                'all' => true,
                'users' => User::orderBy('name')->get(['id', 'name']),
                'departments' => Department::orderBy('name')->get(['id', 'name']),
            ];
        }

        $departmentIds = $this->hierarchy->managedDepartmentIds($user);

        return [
            'all' => false,
            'users' => User::whereIn('id', $this->hierarchy->subordinateUserIds($user))->orderBy('name')->get(['id', 'name']),
            'departments' => Department::whereIn('id', $departmentIds)->orderBy('name')->get(['id', 'name']),
        ];
    }

    /**
     * @param  array<int, int>  $userIds
     * @param  array<int, int>  $departmentIds
     * @return Collection<int, int>
     */
    private function resolveRecipients(User $user, array $userIds, array $departmentIds): Collection
    {
        $canAddressEveryone = ModulePermission::allows($user, 'notification-center', 'create');

        $requestedDepartments = $this->hierarchy->withDescendants(collect($departmentIds)->map(fn ($id) => (int) $id));
        $ids = collect($userIds)->map(fn ($id) => (int) $id)
            ->merge($this->hierarchy->userIdsInDepartments($requestedDepartments))
            ->unique()
            ->reject(fn (int $id) => $id === $user->id);

        if ($canAddressEveryone) {
            return User::whereIn('id', $ids)->pluck('id');
        }

        $allowed = $this->hierarchy->subordinateUserIds($user);
        $outside = $ids->diff($allowed);

        if ($outside->isNotEmpty()) {
            throw ValidationException::withMessages(['user_ids' => __('messages.notification.outsideTeam')]);
        }

        return $ids->values();
    }
}

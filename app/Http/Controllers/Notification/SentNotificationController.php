<?php

namespace App\Http\Controllers\Notification;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationPriority;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Notification\NotificationAudienceList;
use App\Models\Notification\NotificationMessage;
use App\Models\User;
use App\Services\Notification\AudienceResolver;
use App\Services\Notification\NotificationService;
use App\Services\Notification\OrganizationHierarchyService;
use App\Services\Sms\SmsManager;
use App\Support\ModulePermission;
use Illuminate\Http\Request;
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
        private readonly AudienceResolver $audiences,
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
            ...AudienceResolver::rules(),
            'requires_acknowledgement' => ['boolean'],
            'response_options' => ['array', 'max:6'],
            'response_options.*' => ['string', 'max:60'],
            'response_deadline' => ['nullable', 'date', 'after:now'],
            'send_mail' => ['boolean'],
            'send_sms' => ['boolean'],
        ]);

        $audience = AudienceResolver::normalize($validated['audience']);
        $recipientIds = $this->audiences->resolve($user, $audience);

        if ($recipientIds->isEmpty()) {
            throw ValidationException::withMessages(['audience' => __('messages.notification.noRecipients')]);
        }

        $channels = [NotificationChannel::Database];
        if ($validated['send_mail'] ?? false) {
            $channels[] = NotificationChannel::Mail;
        }
        if (($validated['send_sms'] ?? false) && SmsManager::enabled()) {
            $channels[] = NotificationChannel::Sms;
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
            'audience' => $audience,
        ], $recipientIds, $user);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.notification.sent', ['count' => $recipientIds->count()])]);

        return redirect()->route('notification.sent.show', $message);
    }

    public function show(Request $request, NotificationMessage $message)
    {
        $user = $request->user();
        $isCenterAdmin = ModulePermission::allows($user, 'notification-center', 'view');

        abort_unless($message->sender_id === $user->id || $isCenterAdmin, 403);

        return Inertia::render('Modules/Notification/MessagePage', self::messageDetail($message, $this->notifications) + [
            'canResend' => $this->canResend($user, $message),
        ]);
    }

    /** Queue again the e-mail / SMS deliveries that failed or were skipped. */
    public function resend(Request $request, NotificationMessage $message)
    {
        abort_unless($this->canResend($request->user(), $message), 403);

        $count = $this->notifications->resend($message);

        session()->flash('message', $count > 0
            ? ['type' => 'success', 'content' => __('messages.notification.resent', ['count' => $count])]
            : ['type' => 'warning', 'content' => __('messages.notification.nothingToResend')]);

        return back();
    }

    /** How many people an audience reaches, for the compose form. */
    public function preview(Request $request)
    {
        $validated = $request->validate(AudienceResolver::rules());

        try {
            $ids = $this->audiences->resolve($request->user(), $validated['audience']);
        } catch (ValidationException $e) {
            return response()->json(['count' => 0, 'error' => collect($e->errors())->flatten()->first()]);
        }

        return response()->json([
            'count' => $ids->count(),
            'names' => User::whereIn('id', $ids->take(8))->orderBy('name')->pluck('name'),
        ]);
    }

    public function storeList(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            ...AudienceResolver::rules(false),
        ]);

        $definition = AudienceResolver::normalize($validated['audience']);
        // Refuse a list the user could not send to
        $this->audiences->resolve($request->user(), $definition);

        NotificationAudienceList::updateOrCreate(
            ['owner_id' => $request->user()->id, 'name' => $validated['name']],
            ['definition' => $definition],
        );

        session()->flash('message', ['type' => 'success', 'content' => __('messages.notification.listSaved')]);

        return back();
    }

    public function destroyList(Request $request, NotificationAudienceList $list)
    {
        abort_unless($list->owner_id === $request->user()->id, 403);

        $list->delete();

        return back();
    }

    private function canResend(User $user, NotificationMessage $message): bool
    {
        return $message->sender_id === $user->id || ModulePermission::allows($user, 'notification-center', 'update');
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
                'channels' => collect($message->channels ?? [])
                    ->map(fn ($c) => NotificationChannel::tryFrom($c)?->label() ?? $c)->values(),
                'audience_label' => self::describeAudience($message->audience),
                'created_at' => $message->created_at?->toIso8601String(),
            ],
            'dispatch' => [
                'status' => $message->dispatch_status->value,
                'status_label' => $message->dispatch_status->label(),
                'finished' => $message->dispatch_status->isFinished(),
                'queued_at' => $message->created_at?->toIso8601String(),
                'started_at' => $message->dispatch_started_at?->toIso8601String(),
                'finished_at' => $message->dispatch_finished_at?->toIso8601String(),
                'counts' => $notifications->deliveryCounts($message),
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
                    'attempts' => $d->attempts,
                    'started_at' => $d->started_at?->toIso8601String(),
                    'sent_at' => $d->sent_at?->toIso8601String(),
                    'failed_at' => $d->failed_at?->toIso8601String(),
                ]),
            ])->sortBy('name')->values(),
        ];
    }

    /** "Herkes · Hariç: Muhasebe, Ali Veli" from a stored audience definition. */
    public static function describeAudience(?array $audience): ?string
    {
        if (! $audience) {
            return null;
        }

        $audience = AudienceResolver::normalize($audience);
        $departments = fn (array $ids) => Department::whereIn('id', $ids)->orderBy('name')->pluck('name');
        $users = fn (array $ids) => User::whereIn('id', $ids)->orderBy('name')->pluck('name');

        $base = match ($audience['mode']) {
            'all' => __('messages.notification.audience.all'),
            'my_department' => __('messages.notification.audience.myDepartment'),
            'list' => NotificationAudienceList::find($audience['list_id'])?->name ?? __('messages.notification.audience.list'),
            default => $departments($audience['department_ids'])->merge($users($audience['user_ids']))->implode(', '),
        };

        $excluded = $departments($audience['exclude_department_ids'])->merge($users($audience['exclude_user_ids']));

        return $excluded->isEmpty() ? $base : $base.' · '.__('messages.notification.audience.except').': '.$excluded->implode(', ');
    }

    /**
     * People and departments this user may address.
     *
     * @return array<string, mixed>
     */
    private function audienceFor(User $user): array
    {
        $common = [
            'lists' => NotificationAudienceList::where('owner_id', $user->id)->orderBy('name')->get(['id', 'name', 'definition']),
            'sms' => SmsManager::enabled(),
        ];

        if (ModulePermission::allows($user, 'notification-center', 'create')) {
            return $common + [
                'all' => true,
                'users' => User::orderBy('name')->get(['id', 'name']),
                'departments' => Department::orderBy('name')->get(['id', 'name']),
            ];
        }

        $departmentIds = $this->hierarchy->managedDepartmentIds($user);
        $userIds = $this->hierarchy->subordinateUserIds($user)->push($user->id);

        return $common + [
            'all' => false,
            'users' => User::whereIn('id', $userIds)->orderBy('name')->get(['id', 'name']),
            'departments' => Department::whereIn('id', $departmentIds)->orderBy('name')->get(['id', 'name']),
        ];
    }
}

<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\Notification\NotificationRecipient;
use App\Services\Notification\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use InvalidArgumentException;

/**
 * The signed-in user's own notifications (inbox, bell, read / acknowledge / respond).
 */
class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(Request $request)
    {
        $filter = $request->string('filter', 'all')->toString();

        $query = NotificationRecipient::with(['message.sender:id,name'])
            ->where('user_id', $request->user()->id)
            ->whereNull('archived_at');

        match ($filter) {
            'unread' => $query->whereNull('read_at'),
            'pending' => $query->whereNull('responded_at')
                ->whereNull('acknowledged_at')
                ->whereHas('message', fn ($q) => $q->where('requires_acknowledgement', true)),
            default => null,
        };

        $recipients = $query->latest('id')->paginate(15)->withQueryString();
        $recipients->getCollection()->transform(fn (NotificationRecipient $r) => $this->present($r));

        return Inertia::render('Modules/Notification/IndexPage', [
            'tableData' => $recipients,
            'filter' => $filter,
            'counts' => [
                'unread' => NotificationRecipient::where('user_id', $request->user()->id)->whereNull('read_at')->count(),
                'pending' => NotificationRecipient::where('user_id', $request->user()->id)
                    ->whereNull('acknowledged_at')
                    ->whereHas('message', fn ($q) => $q->where('requires_acknowledgement', true))
                    ->count(),
            ],
        ]);
    }

    public function show(Request $request, NotificationRecipient $recipient)
    {
        $this->authorizeOwner($request, $recipient);
        $this->notifications->markRead($recipient);

        return Inertia::render('Modules/Notification/ShowPage', [
            'notification' => $this->present($recipient->fresh(['message.sender:id,name'])),
        ]);
    }

    /** Data for the header bell, polled by the layout. */
    public function feed(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $latest = NotificationRecipient::with(['message.sender:id,name'])
            ->where('user_id', $userId)
            ->whereNull('archived_at')
            ->latest('id')
            ->limit(8)
            ->get()
            ->map(fn (NotificationRecipient $r) => $this->present($r));

        return response()->json([
            'unread' => NotificationRecipient::where('user_id', $userId)->whereNull('read_at')->count(),
            'items' => $latest,
        ]);
    }

    public function read(Request $request, NotificationRecipient $recipient)
    {
        $this->authorizeOwner($request, $recipient);
        $this->notifications->markRead($recipient);

        return $request->expectsJson() ? response()->json(['ok' => true]) : redirect()->back();
    }

    public function readAll(Request $request)
    {
        $this->notifications->markAllRead($request->user());

        session()->flash('message', ['type' => 'success', 'content' => __('messages.notification.allRead')]);

        return redirect()->back();
    }

    public function acknowledge(Request $request, NotificationRecipient $recipient)
    {
        $this->authorizeOwner($request, $recipient);
        $this->notifications->acknowledge($recipient);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.notification.acknowledged')]);

        return redirect()->back();
    }

    public function respond(Request $request, NotificationRecipient $recipient)
    {
        $this->authorizeOwner($request, $recipient);

        $validated = $request->validate([
            'response_key' => ['required', 'string', 'max:64'],
            'response_note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->notifications->respond($recipient, $validated['response_key'], $validated['response_note'] ?? null);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['response_key' => $e->getMessage()]);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.notification.responded')]);

        return redirect()->back();
    }

    private function authorizeOwner(Request $request, NotificationRecipient $recipient): void
    {
        abort_unless($recipient->user_id === $request->user()->id, 403);
    }

    /** @return array<string, mixed> */
    public static function present(NotificationRecipient $recipient): array
    {
        $message = $recipient->message;

        return [
            'id' => $recipient->id,
            'title' => $message->title,
            'body' => $message->body,
            'category' => $message->category->value,
            'category_label' => $message->category->label(),
            'priority' => $message->priority->value,
            'priority_label' => $message->priority->label(),
            'action_url' => $message->action_url,
            'sender' => $message->sender?->name,
            'requires_acknowledgement' => $message->requires_acknowledgement,
            'response_options' => $message->response_options ?? [],
            'response_deadline' => $message->response_deadline?->toIso8601String(),
            'response_closed' => (bool) $message->response_deadline?->isPast(),
            'read_at' => $recipient->read_at?->toIso8601String(),
            'acknowledged_at' => $recipient->acknowledged_at?->toIso8601String(),
            'response_key' => $recipient->response_key,
            'response_label' => $message->responseLabel($recipient->response_key),
            'response_note' => $recipient->response_note,
            'responded_at' => $recipient->responded_at?->toIso8601String(),
            'pending_action' => $recipient->isPendingAction(),
            'created_at' => $recipient->created_at?->toIso8601String(),
        ];
    }
}

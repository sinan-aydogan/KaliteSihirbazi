<?php

namespace App\Http\Controllers\Notification;

use App\Enums\Notification\NotificationCategory;
use App\Http\Controllers\Controller;
use App\Models\Notification\NotificationMessage;
use App\Services\Notification\NotificationService;
use App\Support\ModulePermission;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * System-wide view for administrators: every notification, who it went to,
 * who read / acknowledged / answered it and how each delivery went.
 */
class NotificationCenterController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(Request $request)
    {
        $category = $request->string('category')->toString();
        $search = $request->string('search')->toString();

        $messages = NotificationMessage::with('sender:id,name')
            ->withCount([
                'recipients',
                'recipients as read_count' => fn ($q) => $q->whereNotNull('read_at'),
                'recipients as acknowledged_count' => fn ($q) => $q->whereNotNull('acknowledged_at'),
            ])
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $messages->getCollection()->transform(fn (NotificationMessage $m) => [
            'id' => $m->id,
            'title' => $m->title,
            'category_label' => $m->category->label(),
            'priority' => $m->priority->value,
            'priority_label' => $m->priority->label(),
            'sender' => $m->sender?->name ?? 'Sistem',
            'requires_acknowledgement' => $m->requires_acknowledgement,
            'recipients_count' => $m->recipients_count,
            'read_count' => $m->read_count,
            'acknowledged_count' => $m->acknowledged_count,
            'created_at' => $m->created_at?->toIso8601String(),
        ]);

        return Inertia::render('Modules/Notification/CenterPage', [
            'tableData' => $messages,
            'filters' => ['category' => $category, 'search' => $search],
            'categories' => collect(NotificationCategory::cases())->map(fn ($c) => ['id' => $c->value, 'name' => $c->label()]),
        ]);
    }

    public function show(NotificationMessage $message)
    {
        return Inertia::render('Modules/Notification/MessagePage', SentNotificationController::messageDetail($message, $this->notifications) + [
            'canResend' => ModulePermission::allows(request()->user(), 'notification-center', 'update'),
        ]);
    }
}

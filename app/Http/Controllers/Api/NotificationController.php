<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20)
            ->through(fn (DatabaseNotification $notification): array => $this->notificationData($notification));

        return response()->json($notifications);
    }

    public function unread(Request $request)
    {
        $notifications = $request->user()
            ->unreadNotifications()
            ->latest()
            ->paginate(20)
            ->through(fn (DatabaseNotification $notification): array => $this->notificationData($notification));

        return response()->json($notifications);
    }

    public function markRead(Request $request, string $notificationId)
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($notificationId);

        $notification->markAsRead();

        return response()->json([
            'status' => 'ok',
            'notification_id' => $notification->id,
            'read_at' => $notification->read_at,
        ]);
    }

    public function markAllRead(Request $request)
    {
        $updated = $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return response()->json([
            'status' => 'ok',
            'updated' => $updated,
        ]);
    }

    /**
     * @return array{
     *     id: string,
     *     event: string|null,
     *     title: string|null,
     *     body: string|null,
     *     data: array,
     *     read_at: \Illuminate\Support\Carbon|null,
     *     created_at: \Illuminate\Support\Carbon|null
     * }
     */
    private function notificationData(DatabaseNotification $notification): array
    {
        $data = $notification->data;

        return [
            'id' => $notification->id,
            'event' => $data['event'] ?? null,
            'title' => $data['title'] ?? null,
            'body' => $data['body'] ?? null,
            'data' => $data['data'] ?? [],
            'read_at' => $notification->read_at,
            'created_at' => $notification->created_at,
        ];
    }
}

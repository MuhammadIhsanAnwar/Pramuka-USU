<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class UserNotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $this->authorizeNotificationAccess($user);
        $notifications = $user->notifications()
            ->latest()
            ->limit(8)
            ->get(['id', 'data', 'read_at', 'created_at']);

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications->map(fn (DatabaseNotification $notification): array => [
                'id' => $notification->getKey(),
                'title' => $notification->data['title'] ?? 'Pemberitahuan baru',
                'body' => $notification->data['body'] ?? '',
                'details' => $notification->data['details'] ?? [],
                'url' => $notification->data['url'] ?? route('home'),
                'is_read' => $notification->read_at !== null,
                'created_at' => $notification->created_at?->diffForHumans(),
            ])->all(),
        ]);
    }

    public function markAsRead(Request $request, string $notification): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $this->authorizeNotificationAccess($user);

        $user->notifications()->whereKey($notification)->firstOrFail()->markAsRead();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    public function destroy(Request $request, string $notification): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $this->authorizeNotificationAccess($user);

        $user->notifications()->whereKey($notification)->firstOrFail()->delete();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    private function authorizeNotificationAccess(User $user): void
    {
        abort_unless(in_array($user->jenis_user?->value, ['pembina', 'peserta_didik'], true), 403);
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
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
        $this->authorizeNotificationCenter($user);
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
        $this->authorizeNotificationCenter($user);

        $user->notifications()->whereKey($notification)->firstOrFail()->markAsRead();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    public function destroy(Request $request, string $notification): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $this->authorizeNotificationCenter($user);

        $user->notifications()->whereKey($notification)->firstOrFail()->delete();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $this->authorizeNotificationCenter($user);

        $user->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['unread_count' => 0]);
    }

    public function destroyAll(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $this->authorizeNotificationCenter($user);

        $user->notifications()->delete();

        return response()->json(['unread_count' => 0]);
    }

    private function authorizeNotificationCenter(User $user): void
    {
        abort_unless(
            $user->hasRole(RoleName::User->value) || $user->hasRole(RoleName::Admin->value),
            403,
        );
    }
}

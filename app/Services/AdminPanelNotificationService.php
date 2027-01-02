<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AdminPanelActivityReceived;
use Illuminate\Support\Facades\Notification;
use Throwable;

class AdminPanelNotificationService
{
    /**
     * @param  array<string, scalar|null>  $details
     */
    public function notify(string $title, string $body, string $url, array $details = []): void
    {
        try {
            $admins = User::query()->role('Admin')->get();

            if ($admins->isNotEmpty()) {
                Notification::send($admins, new AdminPanelActivityReceived($title, $body, $url, $details));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}

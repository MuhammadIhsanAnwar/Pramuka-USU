<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class AdminMemberMessageReceived extends Notification
{
    public function __construct(private readonly int $messageId) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'content_type' => 'Pesan Masuk',
            'content_name' => 'Pesan baru dari Admin Pramuka USU',
            'title' => 'Pesan baru dari admin',
            'body' => 'Ada email baru untuk Anda. Buka menu Pesan Masuk untuk membacanya.',
            'details' => [],
            'admin_member_message_id' => $this->messageId,
            'url' => url('/user/pesan-masuk'),
        ];
    }
}

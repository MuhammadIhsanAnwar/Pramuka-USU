<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class AdminMemberMessageReceived extends Notification
{
    public function __construct(
        private readonly string $subject,
        private readonly string $summary,
        private readonly int $attachmentCount = 0,
    ) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $details = ['Pesan dari Admin Pramuka USU. Email ini tidak menerima balasan.'];

        if ($this->attachmentCount > 0) {
            $details[] = $this->attachmentCount.' lampiran disertakan dalam email.';
        }

        return [
            'content_type' => 'Pesan Admin',
            'content_name' => $this->subject,
            'title' => $this->subject,
            'body' => $this->summary,
            'details' => $details,
            'url' => url('/user'),
        ];
    }
}

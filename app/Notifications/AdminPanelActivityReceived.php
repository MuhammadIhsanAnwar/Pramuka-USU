<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class AdminPanelActivityReceived extends Notification
{
    /**
     * @param  array<string, scalar|null>  $details
     */
    public function __construct(
        private readonly string $title,
        private readonly string $body,
        private readonly string $url,
        private readonly array $details = [],
    ) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'content_type' => 'Aktivitas Panel',
            'content_name' => $this->title,
            'title' => $this->title,
            'body' => $this->body,
            'details' => $this->details,
            'url' => $this->url,
        ];
    }
}

<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminContentCreated extends Notification
{
    /**
     * @param  array<int, string>  $details
     */
    public function __construct(
        private readonly string $contentType,
        private readonly string $contentName,
        private readonly array $details = [],
        private readonly ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return filled($notifiable->email ?? null)
            ? ['database', 'mail']
            : ['database'];
    }

    /**
     * @return array{content_type: string, content_name: string, title: string, body: string, details: array<int, string>, url: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'content_type' => $this->contentType,
            'content_name' => $this->contentName,
            'title' => $this->contentType.' baru',
            'body' => $this->contentName,
            'details' => $this->details,
            'url' => $this->url ?? route('home'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject($this->contentType.' baru - Pramuka USU')
            ->greeting('Salam Pramuka!')
            ->line('Admin telah membuat '.$this->contentType.' baru.')
            ->line('Nama: '.$this->contentName);

        foreach ($this->details as $detail) {
            $message->line($detail);
        }

        return $message
            ->action('Lihat '.$this->contentType, $this->url ?? route('home'))
            ->line('Email ini dikirim sebagai pemberitahuan otomatis.');
    }
}

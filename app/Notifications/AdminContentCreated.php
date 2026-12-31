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
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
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
            ->action('Buka Situs Pramuka USU', route('home'))
            ->line('Email ini dikirim sebagai pemberitahuan otomatis.');
    }
}

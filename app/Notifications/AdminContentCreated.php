<?php

namespace App\Notifications;

use Illuminate\Notifications\AnonymousNotifiable;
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
        private readonly bool $sendMail = true,
    ) {}

    public function contentType(): string
    {
        return $this->contentType;
    }

    public function contentName(): string
    {
        return $this->contentName;
    }

    /** @return array<int, string> */
    public function details(): array
    {
        return $this->details;
    }

    public function url(): ?string
    {
        return $this->url;
    }

    public function via(object $notifiable): array
    {
        if ($notifiable instanceof AnonymousNotifiable) {
            return ['mail'];
        }

        return $this->sendMail && filled($notifiable->email ?? null)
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
        $url = $this->url ?? route('home');
        $path = parse_url($url, PHP_URL_PATH);

        if (\is_string($path)
            && ($path === '/admin' || str_starts_with($path, '/admin/')
                || $path === '/user' || str_starts_with($path, '/user/'))) {
            $url = route('login.with_intended', ['intended' => $url]);
        }

        $message = (new MailMessage)
            ->subject($this->contentType.' baru - Pramuka USU')
            ->greeting('Salam Pramuka!')
            ->line('Admin telah membuat '.$this->contentType.' baru.')
            ->line('Nama: '.$this->contentName);

        foreach ($this->details as $detail) {
            $message->line($detail);
        }

        return $message
            ->action('Lihat '.$this->contentType, $url)
            ->line('Email ini dikirim sebagai pemberitahuan otomatis.');
    }
}

<?php

namespace App\Notifications;

use App\Models\MembershipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MembershipApplicationReceived extends Notification
{
    use Queueable;

    public function __construct(private readonly MembershipApplication $application) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $application = $this->application;

        return (new MailMessage)
            ->subject('Pendaftaran calon anggota baru Pramuka USU')
            ->greeting('Ada pendaftaran baru.')
            ->line('Nama: '.$application->name)
            ->line('Email: '.$application->email)
            ->line('Nomor HP: '.$application->phone)
            ->line('Status pendidikan: '.$application->applicantTypeLabel())
            ->line('Waktu pendaftaran: '.$application->created_at?->format('d M Y, H:i').' WIB')
            ->action('Tinjau pendaftaran', route('login.with_intended', [
                'intended' => url('/admin/membership-applications'),
            ]))
            ->line('Silakan masuk ke panel admin untuk menyetujui atau menolak pendaftaran ini.');
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MembershipApplicationDecision extends Notification
{
    use Queueable;

    public function __construct(
        private readonly bool $approved,
        private readonly string $applicantName,
        private readonly ?string $reason = null,
        private readonly ?string $defaultPassword = null,
        private readonly ?string $heregistrationDeadline = null,
    ) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        if (! $this->approved) {
            return (new MailMessage)
                ->subject('Hasil Pendaftaran Pramuka USU')
                ->greeting('Halo '.$this->applicantName.',')
                ->line('Terima kasih telah mendaftar sebagai calon anggota Pramuka USU.')
                ->line('Mohon maaf, pendaftaran Anda belum dapat disetujui.')
                ->line('Alasan: '.$this->reason)
                ->line('Silakan hubungi admin pendaftaran jika Anda ingin meminta penjelasan lebih lanjut.');
        }

        return (new MailMessage)
            ->subject('Pendaftaran Pramuka USU Disetujui')
            ->greeting('Selamat, '.$this->applicantName.'!')
            ->line('Pendaftaran Anda sebagai calon anggota Pramuka USU telah disetujui. Akun Anda sudah aktif.')
            ->line('Email akun: '.$notifiable->routeNotificationFor('mail'))
            ->line('Password awal: '.$this->defaultPassword)
            ->line('Silakan masuk dan segera selesaikan Heregistrasi wajib Anda sebelum '.$this->heregistrationDeadline.'.')
            ->action('Masuk dan Heregistrasi', route('login.with_intended', [
                'intended' => url('/user/heregistrasi'),
            ]))
            ->line('Demi keamanan, ganti password awal setelah masuk.');
    }
}

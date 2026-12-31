<?php

namespace App\Notifications;

use App\Models\OutgoingLetter;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OutgoingLetterAdded extends Notification
{
    public function __construct(
        private readonly OutgoingLetter $letter,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Surat keluar baru - Pramuka USU')
            ->greeting('Salam Pramuka!')
            ->line('Admin telah menambahkan surat keluar baru.')
            ->line('Jenis Surat: '.(OutgoingLetter::TYPES[$this->letter->letter_type] ?? $this->letter->letter_type))
            ->line('Tanggal Dikeluarkan: '.$this->letter->issued_at?->format('d/m/Y'))
            ->line('Nomor: '.$this->letter->number);

        if ($this->letter->letter_type === 'surat_keputusan') {
            $message->line('Tentang: '.$this->letter->about);
        } else {
            $message
                ->line('Klasifikasi: '.$this->letter->classification)
                ->line('Lampiran: '.$this->letter->attachment)
                ->line('Perihal: '.$this->letter->subject)
                ->line('Tujuan: '.$this->letter->destination)
                ->line('Keterangan: '.($this->letter->notes ?: '-'));
        }

        return $message
            ->action('Lihat File Surat', route('surat-keluar.file', $this->letter))
            ->line('Silakan masuk ke akun Anda untuk mengakses file surat.');
    }
}

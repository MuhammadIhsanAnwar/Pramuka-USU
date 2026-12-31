<?php

namespace App\Notifications;

use App\Models\IncomingLetter;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IncomingLetterAdded extends Notification
{
    public function __construct(
        private readonly IncomingLetter $letter,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Surat masuk baru - Pramuka USU')
            ->greeting('Salam Pramuka!')
            ->line('Admin telah menambahkan surat masuk baru.')
            ->line('No.: '.$this->letter->id)
            ->line('Tanggal Surat: '.$this->letter->letter_date?->format('d/m/Y'))
            ->line('Tanggal Diterima: '.$this->letter->received_date?->format('d/m/Y'))
            ->line('Asal Surat: '.$this->letter->sender)
            ->line('Nomor: '.$this->letter->letter_number)
            ->line('Klasifikasi: '.$this->letter->classification)
            ->line('Lampiran: '.$this->letter->attachment)
            ->line('Perihal: '.$this->letter->subject)
            ->line('Tindak Lanjut/Keterangan: '.($this->letter->follow_up ?: '-'))
            ->action('Lihat File Surat', route('surat-masuk.file', $this->letter))
            ->line('Silakan masuk ke akun Anda untuk mengakses file surat.');
    }
}

<?php

namespace App\Services;

use App\Enums\UserKind;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Illuminate\Support\Facades\Notification;
use InvalidArgumentException;

class EmailNotificationService
{
    public const array AUDIENCES = [
        'none' => 'Jangan kirim email',
        'all' => 'Semua pengguna aktif',
        'pembina' => 'Pembina',
        'peserta_didik' => 'Peserta Didik',
        'specific' => 'Pengguna tertentu',
    ];

    /**
     * @param  array<int, int|string>  $userIds
     */
    public function send(string $audience, array $userIds, AdminContentCreated $notification): void
    {
        if ($audience === 'none') {
            return;
        }

        $users = User::query()
            ->active()
            ->whereNotNull('email')
            ->where('email', '!=', '');

        $recipients = match ($audience) {
            'all' => $users->get(),
            'pembina' => $users->where('jenis_user', UserKind::Pembina->value)->get(),
            'peserta_didik' => $users->where('jenis_user', UserKind::PesertaDidik->value)->get(),
            'specific' => $users->whereKey($userIds)->get(),
            default => throw new InvalidArgumentException("Unknown email notification audience [{$audience}]."),
        };

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, $notification);
        }
    }
}

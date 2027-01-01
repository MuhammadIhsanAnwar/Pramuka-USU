<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Notification;
use InvalidArgumentException;

class EmailNotificationService
{
    public function __construct(private readonly SemanticSearchService $semanticSearchService) {}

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

    /**
     * @param  array<int, string>  $details
     */
    public function notifyMembers(
        string $contentType,
        string $contentName,
        array $details = [],
        ?string $url = null,
        ?string $audience = null,
    ): void {
        $this->semanticSearchService->invalidate();

        $targetKinds = match ($audience) {
            'pembina' => [UserKind::Pembina->value],
            'peserta_didik' => [UserKind::PesertaDidik->value],
            null, 'all' => [UserKind::PesertaDidik->value, UserKind::Pembina->value],
            default => throw new InvalidArgumentException("Unknown notification audience [{$audience}]."),
        };

        User::query()
            ->active()
            ->whereIn('jenis_user', $targetKinds)
            ->whereDoesntHave('roles', fn (Builder $query): Builder => $query->where('name', RoleName::Admin->value))
            ->chunkById(100, function ($recipients) use ($contentType, $contentName, $details, $url): void {
                Notification::send(
                    $recipients,
                    new AdminContentCreated($contentType, $contentName, $details, $url),
                );
            });
    }
}

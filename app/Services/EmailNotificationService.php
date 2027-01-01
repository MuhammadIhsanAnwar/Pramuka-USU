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
            Notification::send($recipients, $this->withoutEmail($notification));
            $this->sendGroupedEmail($recipients->pluck('email')->all(), $notification);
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

        $recipients = User::query()
            ->active()
            ->whereIn('jenis_user', $targetKinds)
            ->whereDoesntHave('roles', fn (Builder $query): Builder => $query->where('name', RoleName::Admin->value));

        $notification = new AdminContentCreated($contentType, $contentName, $details, $url);
        (clone $recipients)->chunkById(100, function ($batch) use ($notification): void {
            Notification::send($batch, $this->withoutEmail($notification));
        });

        $emails = (clone $recipients)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('email')
            ->all();

        $this->sendGroupedEmail($emails, $notification);
    }

    private function withoutEmail(AdminContentCreated $notification): AdminContentCreated
    {
        return new AdminContentCreated(
            $notification->contentType(),
            $notification->contentName(),
            $notification->details(),
            $notification->url(),
            false,
        );
    }

    /** @param array<int, string|null> $emails */
    private function sendGroupedEmail(array $emails, AdminContentCreated $notification): void
    {
        $emails = array_values(array_unique(array_filter($emails, fn (?string $email): bool => filled($email))));

        if ($emails !== []) {
            Notification::route('mail', $emails)->notify($notification);
        }
    }
}

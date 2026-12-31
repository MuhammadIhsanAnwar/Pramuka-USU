<?php

namespace App\Filament\Admin\Resources\PresensiSessionResource\Pages;

use App\Filament\Admin\Resources\PresensiSessionResource;
use App\Models\PresensiSession;
use App\Notifications\AdminContentCreated;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreatePresensiSession extends CreateRecord
{
    protected static string $resource = PresensiSessionResource::class;

    protected string $notificationAudience = 'none';

    protected array $notificationUserIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->notificationAudience = (string) ($data['notification_audience'] ?? 'none');
        $this->notificationUserIds = (array) ($data['notification_user_ids'] ?? []);
        unset($data['notification_audience'], $data['notification_user_ids']);

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var PresensiSession $session */
        $session = $this->record;

        app(EmailNotificationService::class)->send(
            $this->notificationAudience,
            $this->notificationUserIds,
            new AdminContentCreated('Jadwal presensi', $session->name ?? '-', [
                'Agenda: '.$session->agenda?->name,
                'Lokasi: '.($session->location ?: $session->agenda?->location ?: '-'),
                'Mulai: '.$session->starts_at?->format('d/m/Y H:i'),
                'Batas presensi: '.$session->ends_at?->format('d/m/Y H:i'),
            ]),
        );
    }
}

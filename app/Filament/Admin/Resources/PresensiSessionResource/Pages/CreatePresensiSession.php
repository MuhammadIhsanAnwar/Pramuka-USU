<?php

namespace App\Filament\Admin\Resources\PresensiSessionResource\Pages;

use App\Filament\Admin\Resources\PresensiSessionResource;
use App\Models\PresensiSession;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreatePresensiSession extends CreateRecord
{
    protected static string $resource = PresensiSessionResource::class;

    protected static ?string $title = 'Buat Presensi';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var PresensiSession $session */
        $session = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Jadwal presensi',
            $session->name ?? '-',
            [
                'Agenda: '.$session->agenda?->name,
                'Lokasi: '.($session->location ?: $session->agenda?->location ?: '-'),
                'Mulai: '.$session->starts_at?->format('d/m/Y H:i'),
                'Batas presensi: '.$session->ends_at?->format('d/m/Y H:i'),
            ],
            route('filament.user.pages.presensi'),
        );
    }
}

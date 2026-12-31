<?php

namespace App\Filament\Admin\Resources\EventAgendaResource\Pages;

use App\Filament\Admin\Resources\EventAgendaResource;
use App\Models\EventAgenda;
use App\Notifications\AdminContentCreated;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateEventAgenda extends CreateRecord
{
    protected static string $resource = EventAgendaResource::class;

    protected static ?string $title = 'Buat Agenda';

    protected string $notificationAudience = 'none';

    protected array $notificationUserIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->notificationAudience = (string) ($data['notification_audience'] ?? 'none');
        $this->notificationUserIds = (array) ($data['notification_user_ids'] ?? []);
        unset($data['notification_audience'], $data['notification_user_ids']);

        $data['created_by'] = Auth::id();

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var EventAgenda $agenda */
        $agenda = $this->record;

        app(EmailNotificationService::class)->send(
            $this->notificationAudience,
            $this->notificationUserIds,
            new AdminContentCreated('Agenda', $agenda->name, [
                'Lokasi: '.$agenda->location,
                'Mulai: '.$agenda->starts_at?->format('d/m/Y H:i'),
                'Selesai: '.($agenda->ends_at?->format('d/m/Y H:i') ?? '-'),
            ]),
        );
    }
}

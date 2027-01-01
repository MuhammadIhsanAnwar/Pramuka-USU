<?php

namespace App\Filament\Admin\Resources\EventAgendaResource\Pages;

use App\Filament\Admin\Resources\EventAgendaResource;
use App\Models\EventAgenda;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

/**
 * Kept for legacy test and link compatibility. This page is intentionally no
 * longer registered in EventAgendaResource; admins create agendas with presensi.
 */
class CreateEventAgenda extends CreateRecord
{
    protected static string $resource = EventAgendaResource::class;

    protected static ?string $title = 'Buat Agenda';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var EventAgenda $agenda */
        $agenda = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Agenda',
            $agenda->name,
            [
                'Lokasi: '.$agenda->location,
                'Mulai: '.$agenda->starts_at?->format('d/m/Y H:i'),
                'Selesai: '.($agenda->ends_at?->format('d/m/Y H:i') ?? '-'),
            ],
            route('agenda.show', ['eventAgenda' => $agenda->slug]),
        );
    }
}

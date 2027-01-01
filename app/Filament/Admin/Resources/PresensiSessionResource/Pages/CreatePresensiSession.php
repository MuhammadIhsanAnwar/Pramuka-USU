<?php

namespace App\Filament\Admin\Resources\PresensiSessionResource\Pages;

use App\Filament\Admin\Resources\PresensiSessionResource;
use App\Models\EventAgenda;
use App\Models\PresensiSession;
use App\Services\EmailNotificationService;
use App\Services\PresensiSessionQrCodeService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreatePresensiSession extends CreateRecord
{
    protected static string $resource = PresensiSessionResource::class;

    protected static ?string $title = 'Buat Presensi';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): PresensiSession {
            $agenda = EventAgenda::query()->create([
                'name' => $data['name'],
                'location' => $data['location'] ?? null,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'radius' => $data['radius'],
                'type' => $data['event_type'],
                'organizer' => $data['organizer'] ?? null,
                'description' => $data['description'] ?? null,
                'starts_at' => $data['agenda_starts_at'],
                'ends_at' => $data['agenda_ends_at'] ?? null,
                'status' => $data['status'],
                'created_by' => Auth::id(),
            ]);

            unset($data['event_type'], $data['organizer'], $data['agenda_starts_at'], $data['agenda_ends_at']);
            $data['event_agenda_id'] = $agenda->getKey();
            $data['created_by'] = Auth::id();

            $session = PresensiSession::query()->create($data);
            app(PresensiSessionQrCodeService::class)->ensureGenerated($session);

            return $session;
        });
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
            $session->target_type,
        );
    }
}

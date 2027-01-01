<?php

namespace App\Filament\Admin\Resources\PresensiSessionResource\Pages;

use App\Filament\Admin\Resources\PresensiSessionResource;
use App\Models\EventAgenda;
use App\Models\PresensiSession;
use App\Services\PresensiSessionQrCodeService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditPresensiSession extends EditRecord
{
    protected static string $resource = PresensiSessionResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $agenda = $this->record->agenda;
        $data['event_type'] = $agenda?->type ?? 'internal';
        $data['organizer'] = $agenda?->organizer;
        $data['agenda_starts_at'] = $agenda?->starts_at;
        $data['agenda_ends_at'] = $agenda?->ends_at;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $agendaData = [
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
                'created_by' => $record->created_by,
            ];

            unset($data['event_type'], $data['organizer'], $data['agenda_starts_at'], $data['agenda_ends_at']);
            $agenda = $record->agenda ?? new EventAgenda;
            $agenda->fill($agendaData)->save();
            $data['event_agenda_id'] = $agenda->getKey();

            $record->update($data);
            app(PresensiSessionQrCodeService::class)->ensureGenerated($record, force: true);

            return $record;
        });
    }
}

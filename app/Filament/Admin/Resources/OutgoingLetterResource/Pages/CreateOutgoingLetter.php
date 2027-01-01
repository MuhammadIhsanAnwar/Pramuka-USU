<?php

namespace App\Filament\Admin\Resources\OutgoingLetterResource\Pages;

use App\Filament\Admin\Resources\OutgoingLetterResource;
use App\Models\OutgoingLetter;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateOutgoingLetter extends CreateRecord
{
    protected static string $resource = OutgoingLetterResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['notification_audience'] = 'all';
        unset($data['notification_user_ids']);

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var OutgoingLetter $letter */
        $letter = $this->record;

        $subject = $letter->letter_type === 'surat_keputusan'
            ? $letter->about
            : $letter->subject;

        app(EmailNotificationService::class)->notifyMembers(
            'Surat keluar',
            $subject ?: $letter->number,
            [
                'Nomor: '.$letter->number,
                'Tujuan: '.($letter->destination ?: '-'),
            ],
            route('filament.user.pages.surat-keluar'),
        );
    }
}

<?php

namespace App\Filament\Admin\Resources\IncomingLetterResource\Pages;

use App\Filament\Admin\Resources\IncomingLetterResource;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateIncomingLetter extends CreateRecord
{
    protected static string $resource = IncomingLetterResource::class;

    protected function afterCreate(): void
    {
        $letter = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Surat masuk',
            $letter->subject,
            [
                'Nomor: '.$letter->letter_number,
                'Asal surat: '.$letter->sender,
            ],
            route('filament.user.pages.surat-masuk'),
        );
    }
}

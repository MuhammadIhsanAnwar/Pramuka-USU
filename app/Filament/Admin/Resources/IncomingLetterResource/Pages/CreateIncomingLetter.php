<?php

namespace App\Filament\Admin\Resources\IncomingLetterResource\Pages;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\IncomingLetterResource;
use App\Models\User;
use App\Notifications\IncomingLetterAdded;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Notification;

class CreateIncomingLetter extends CreateRecord
{
    protected static string $resource = IncomingLetterResource::class;

    protected function afterCreate(): void
    {
        $recipients = User::query()
            ->active()
            ->whereIn('jenis_user', [
                UserKind::PesertaDidik->value,
                UserKind::Pembina->value,
            ])
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        Notification::send($recipients, new IncomingLetterAdded($this->record));
    }
}

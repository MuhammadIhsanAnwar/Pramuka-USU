<?php

namespace App\Filament\Admin\Resources\OutgoingLetterResource\Pages;

use App\Filament\Admin\Resources\OutgoingLetterResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOutgoingLetter extends EditRecord
{
    protected static string $resource = OutgoingLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

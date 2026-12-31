<?php

namespace App\Filament\Admin\Resources\ArchiveFolderResource\Pages;

use App\Filament\Admin\Resources\ArchiveFolderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditArchiveFolder extends EditRecord
{
    protected static string $resource = ArchiveFolderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

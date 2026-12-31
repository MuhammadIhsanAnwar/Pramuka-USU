<?php

namespace App\Filament\Admin\Resources\ArchiveFolderResource\Pages;

use App\Filament\Admin\Resources\ArchiveFolderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArchiveFolders extends ListRecords
{
    protected static string $resource = ArchiveFolderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Buat Folder Arsip'),
        ];
    }
}

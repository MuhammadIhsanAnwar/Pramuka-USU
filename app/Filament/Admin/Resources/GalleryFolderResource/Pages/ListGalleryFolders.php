<?php

namespace App\Filament\Admin\Resources\GalleryFolderResource\Pages;

use App\Filament\Admin\Resources\GalleryFolderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGalleryFolders extends ListRecords
{
    protected static string $resource = GalleryFolderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Buat Folder Galeri'),
        ];
    }
}

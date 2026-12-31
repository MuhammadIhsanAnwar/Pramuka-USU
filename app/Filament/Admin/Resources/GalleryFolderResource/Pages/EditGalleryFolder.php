<?php

namespace App\Filament\Admin\Resources\GalleryFolderResource\Pages;

use App\Filament\Admin\Resources\GalleryFolderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGalleryFolder extends EditRecord
{
    protected static string $resource = GalleryFolderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

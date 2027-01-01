<?php

namespace App\Filament\Admin\Resources\GalleryFolderResource\Pages;

use App\Filament\Admin\Resources\GalleryFolderResource;
use App\Models\GalleryFolder;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateGalleryFolder extends CreateRecord
{
    protected static string $resource = GalleryFolderResource::class;

    protected function afterCreate(): void
    {
        /** @var GalleryFolder $folder */
        $folder = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Galeri',
            $folder->name,
            [$folder->description ?? 'Album galeri baru telah ditambahkan.'],
            route('gallery.index'),
        );
    }
}

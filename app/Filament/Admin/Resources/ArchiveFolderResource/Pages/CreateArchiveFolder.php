<?php

namespace App\Filament\Admin\Resources\ArchiveFolderResource\Pages;

use App\Filament\Admin\Resources\ArchiveFolderResource;
use App\Models\ArchiveFolder;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateArchiveFolder extends CreateRecord
{
    protected static string $resource = ArchiveFolderResource::class;

    protected function afterCreate(): void
    {
        /** @var ArchiveFolder $folder */
        $folder = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Arsip',
            $folder->name,
            [$folder->description ?? 'Folder arsip baru telah ditambahkan.'],
            route('archive.index'),
        );
    }
}

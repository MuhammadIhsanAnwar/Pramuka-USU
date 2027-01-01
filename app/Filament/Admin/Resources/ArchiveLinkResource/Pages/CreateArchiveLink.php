<?php

namespace App\Filament\Admin\Resources\ArchiveLinkResource\Pages;

use App\Filament\Admin\Resources\ArchiveLinkResource;
use App\Models\ArchiveLink;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateArchiveLink extends CreateRecord
{
    protected static string $resource = ArchiveLinkResource::class;

    protected static ?string $title = 'Tambah Arsip';

    protected function afterCreate(): void
    {
        /** @var ArchiveLink $archiveLink */
        $archiveLink = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Arsip',
            $archiveLink->title,
            [$archiveLink->description ?? 'Arsip baru telah ditambahkan.'],
            route('archive.index'),
        );
    }
}

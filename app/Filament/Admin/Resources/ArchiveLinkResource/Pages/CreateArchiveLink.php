<?php

namespace App\Filament\Admin\Resources\ArchiveLinkResource\Pages;

use App\Filament\Admin\Resources\ArchiveLinkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArchiveLink extends CreateRecord
{
    protected static string $resource = ArchiveLinkResource::class;

    protected static ?string $title = 'Tambah Arsip';
}

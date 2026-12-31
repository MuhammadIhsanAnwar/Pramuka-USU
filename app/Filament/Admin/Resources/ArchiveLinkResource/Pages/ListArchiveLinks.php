<?php

namespace App\Filament\Admin\Resources\ArchiveLinkResource\Pages;

use App\Filament\Admin\Resources\ArchiveLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArchiveLinks extends ListRecords
{
    protected static string $resource = ArchiveLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Arsip'),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources\ArchiveFolderResource\Pages;

use App\Filament\Admin\Resources\ArchiveFolderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditArchiveFolder extends EditRecord
{
    protected static ?string $title = 'Ubah Folder Arsip';

    protected static string $resource = ArchiveFolderResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $fileNames = is_array($data['file_names'] ?? null) ? $data['file_names'] : [];

        foreach ($data['files'] ?? [] as $file) {
            if (is_string($file) && filled($file)) {
                $fileNames[$file] ??= basename($file);
            }
        }

        $data['file_names'] = $fileNames;

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

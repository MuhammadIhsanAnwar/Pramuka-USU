<?php

namespace App\Filament\Admin\Resources\MabigusMemberResource\Pages;

use App\Filament\Admin\Resources\MabigusMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMabigusMembers extends ListRecords
{
    protected static string $resource = MabigusMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Anggota Mabigus dan LPK'),
        ];
    }
}

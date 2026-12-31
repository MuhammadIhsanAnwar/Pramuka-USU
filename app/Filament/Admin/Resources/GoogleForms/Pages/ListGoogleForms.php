<?php

namespace App\Filament\Admin\Resources\GoogleForms\Pages;

use App\Filament\Admin\Resources\GoogleForms\GoogleFormResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGoogleForms extends ListRecords
{
    protected static string $resource = GoogleFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

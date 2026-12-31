<?php

namespace App\Filament\Admin\Resources\GoogleForms\Pages;

use App\Filament\Admin\Resources\GoogleForms\GoogleFormResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGoogleForm extends EditRecord
{
    protected static string $resource = GoogleFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

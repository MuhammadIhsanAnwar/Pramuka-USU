<?php

namespace App\Filament\Admin\Resources\GoogleForms\Pages;

use App\Filament\Admin\Resources\GoogleForms\GoogleFormResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGoogleForm extends CreateRecord
{
    protected static string $resource = GoogleFormResource::class;
}

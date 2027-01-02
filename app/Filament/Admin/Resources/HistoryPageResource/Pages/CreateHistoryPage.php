<?php

namespace App\Filament\Admin\Resources\HistoryPageResource\Pages;

use App\Filament\Admin\Resources\HistoryPageResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;

class CreateHistoryPage extends CreateRecord
{
    protected static string $resource = HistoryPageResource::class;

    protected static ?string $title = 'Buat Sejarah';

    public static string|Alignment $formActionsAlignment = Alignment::End;
}

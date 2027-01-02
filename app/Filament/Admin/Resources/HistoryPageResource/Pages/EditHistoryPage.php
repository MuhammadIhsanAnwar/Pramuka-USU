<?php

namespace App\Filament\Admin\Resources\HistoryPageResource\Pages;

use App\Filament\Admin\Resources\HistoryPageResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Alignment;

class EditHistoryPage extends EditRecord
{
    protected static string $resource = HistoryPageResource::class;

    public static string|Alignment $formActionsAlignment = Alignment::End;
}

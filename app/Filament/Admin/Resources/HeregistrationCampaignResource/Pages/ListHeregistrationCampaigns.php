<?php

namespace App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;

use App\Filament\Admin\Resources\HeregistrationCampaignResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHeregistrationCampaigns extends ListRecords
{
    protected static string $resource = HeregistrationCampaignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Buat Jadwal Heregistrasi'),
        ];
    }
}

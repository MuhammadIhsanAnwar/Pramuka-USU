<?php

namespace App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\HeregistrationCampaignResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateHeregistrationCampaign extends CreateRecord
{
    protected static string $resource = HeregistrationCampaignResource::class;

    protected array $targetUserIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->targetUserIds = $this->resolveTargetUserIds($data);
        $data['created_by'] = auth()->id();
        unset($data['target_user_ids']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->targetUsers()->sync($this->targetUserIds);
    }

    private function resolveTargetUserIds(array $data): array
    {
        if ($data['target_all'] ?? false) {
            return User::query()
                ->active()
                ->where('jenis_user', UserKind::PesertaDidik->value)
                ->pluck('id')
                ->all();
        }

        return User::query()
            ->active()
            ->where('jenis_user', UserKind::PesertaDidik->value)
            ->whereKey(array_map('intval', $data['target_user_ids'] ?? []))
            ->pluck('id')
            ->all();
    }
}

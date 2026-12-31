<?php

namespace App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\HeregistrationCampaignResource;
use App\Models\User;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditHeregistrationCampaign extends EditRecord
{
    protected static string $resource = HeregistrationCampaignResource::class;

    protected array $targetUserIds = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $targetType = $data['target_type'] ?? UserKind::PesertaDidik->value;
        $data['target_user_ids'] = $this->record->targetUsers()
            ->where('jenis_user', $targetType)
            ->pluck('users.id')
            ->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->targetUserIds = $this->resolveTargetUserIds($data);
        unset($data['target_user_ids']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->targetUsers()->sync($this->targetUserIds);
    }

    private function resolveTargetUserIds(array $data): array
    {
        $targetType = $data['target_type'] ?? UserKind::PesertaDidik->value;

        if (! \in_array($targetType, [UserKind::PesertaDidik->value, UserKind::Pembina->value], true)) {
            throw ValidationException::withMessages([
                'target_type' => 'Jenis sasaran tidak valid.',
            ]);
        }

        $users = User::query()
            ->active()
            ->where('jenis_user', $targetType);

        if ($data['target_all'] ?? false) {
            return $users->pluck('id')->all();
        }

        return $users
            ->whereKey(array_map('intval', $data['target_user_ids'] ?? []))
            ->pluck('id')
            ->all();
    }
}

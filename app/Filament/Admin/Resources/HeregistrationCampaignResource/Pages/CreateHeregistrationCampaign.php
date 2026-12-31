<?php

namespace App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\HeregistrationCampaignResource;
use App\Models\HeregistrationCampaign;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateHeregistrationCampaign extends CreateRecord
{
    protected static string $resource = HeregistrationCampaignResource::class;

    protected array $targetUserIds = [];

    protected string $notificationAudience = 'none';

    protected array $notificationUserIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->targetUserIds = $this->resolveTargetUserIds($data);
        $this->notificationAudience = (string) ($data['notification_audience'] ?? 'none');
        $this->notificationUserIds = (array) ($data['notification_user_ids'] ?? []);
        $data['created_by'] = auth()->id();
        unset($data['target_user_ids'], $data['notification_audience'], $data['notification_user_ids']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->targetUsers()->sync($this->targetUserIds);

        /** @var HeregistrationCampaign $campaign */
        $campaign = $this->record;

        app(EmailNotificationService::class)->send(
            $this->notificationAudience,
            $this->notificationUserIds,
            new AdminContentCreated('Jadwal heregistrasi', $campaign->name, [
                'Mulai: '.$campaign->opens_at?->format('d/m/Y H:i'),
                'Batas akhir: '.$campaign->deadline_at?->format('d/m/Y H:i'),
                'Sasaran: '.($campaign->target_all
                    ? 'Semua '.$campaign->targetTypeLabel()
                    : \count($this->targetUserIds).' '.$campaign->targetTypeLabel().' terpilih'),
            ]),
        );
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

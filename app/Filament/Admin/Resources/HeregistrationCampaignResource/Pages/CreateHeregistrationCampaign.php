<?php

namespace App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\HeregistrationCampaignResource;
use App\Models\HeregistrationCampaign;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;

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
                    ? 'Semua Peserta Didik'
                    : \count($this->targetUserIds).' Peserta Didik terpilih'),
            ]),
        );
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

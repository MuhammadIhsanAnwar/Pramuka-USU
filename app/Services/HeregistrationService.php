<?php

namespace App\Services;

use App\Enums\UserKind;
use App\Models\HeregistrationCampaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class HeregistrationService
{
    public function pendingCampaignFor(User $user): ?HeregistrationCampaign
    {
        $targetType = match ($user->jenis_user) {
            UserKind::PesertaDidik => UserKind::PesertaDidik->value,
            UserKind::Pembina => UserKind::Pembina->value,
            default => null,
        };

        if (! $user->is_active || $targetType === null) {
            return null;
        }

        $now = now();

        return HeregistrationCampaign::query()
            ->where('opens_at', '<=', $now)
            ->where('deadline_at', '>=', $now)
            ->where('target_type', $targetType)
            ->whereHas('targetUsers', fn (Builder $query): Builder => $query->whereKey($user->getKey()))
            ->whereDoesntHave('submissions', fn (Builder $query): Builder => $query->where('user_id', $user->getKey()))
            ->orderBy('deadline_at')
            ->first();
    }

    public function deactivateOverdueUsers(): int
    {
        $deactivatedCount = 0;
        $campaigns = HeregistrationCampaign::query()
            ->where('deadline_at', '<', now())
            ->get();

        foreach ($campaigns as $campaign) {
            if (! \in_array($campaign->target_type, [UserKind::PesertaDidik->value, UserKind::Pembina->value], true)) {
                continue;
            }

            $users = $campaign->targetUsers()
                ->where('jenis_user', $campaign->target_type)
                ->where('is_active', true)
                ->whereDoesntHave(
                    'heregistrationSubmissions',
                    fn (Builder $query): Builder => $query->where('campaign_id', $campaign->getKey()),
                )
                ->get();

            foreach ($users as $user) {
                $user->forceFill(['is_active' => false])->save();
                $deactivatedCount++;
            }
        }

        return $deactivatedCount;
    }
}

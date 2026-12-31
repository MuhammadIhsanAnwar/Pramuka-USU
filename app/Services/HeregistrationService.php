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
        if (! $user->is_active || $user->jenis_user !== UserKind::PesertaDidik) {
            return null;
        }

        $now = now();

        return HeregistrationCampaign::query()
            ->where('opens_at', '<=', $now)
            ->where('deadline_at', '>=', $now)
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
            $users = $campaign->targetUsers()
                ->where('jenis_user', UserKind::PesertaDidik->value)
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

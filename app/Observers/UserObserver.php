<?php

namespace App\Observers;

use App\Models\User;
use App\Models\UserActivityStatusHistory;
use Illuminate\Support\Facades\Schema;

class UserObserver
{
    public function created(User $user): void
    {
        $this->recordStatus($user, $user->created_at ?? now());
    }

    public function updated(User $user): void
    {
        if (! $user->wasChanged(['jabatan', 'is_active'])) {
            return;
        }

        $this->recordStatus($user, now());
    }

    private function recordStatus(User $user, \Illuminate\Support\Carbon $effectiveAt): void
    {
        if (! Schema::hasTable('user_activity_status_histories')) {
            return;
        }

        UserActivityStatusHistory::query()->create([
            'user_id' => $user->getKey(),
            'membership_stage' => $user->isCalonAnggota() ? 'candidate' : 'member',
            'is_active' => (bool) $user->is_active,
            'effective_at' => $effectiveAt,
        ]);
    }
}

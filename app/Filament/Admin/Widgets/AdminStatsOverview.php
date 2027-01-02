<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Models\MabigusMember;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '120s';

    protected ?string $heading = 'Ringkasan Anggota';

    protected function getStats(): array
    {
        $counts = Cache::remember('dashboard.admin.stats', now()->addMinutes(2), fn (): array => [
            'mabigus_lpk' => MabigusMember::query()->count(),
            'users' => User::query()
                ->where('is_active', true)
                ->whereDoesntHave('roles', fn ($query) => $query->where('name', RoleName::Admin->value))
                ->count(),
            'pembina_08_137' => User::query()->where('satuan', 'Gugus Depan Gerakan Pramuka Kota Medan 08-137')->count(),
            'pembina_08_138' => User::query()->where('satuan', 'Gugus Depan Gerakan Pramuka Kota Medan 08-138')->count(),
            'anggota_racana_soetan' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Racana Soetan Koemala Pontas')
                ->count(),
            'anggota_racana_rasuna' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Racana Rasuna Said')
                ->count(),
            'anggota_ambalan_soetan' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Ambalan Soetan Koemala Pontas')
                ->count(),
            'anggota_ambalan_rasuna' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Ambalan Rasuna Said')
                ->count(),
            'calon_anggota' => User::query()->calonAnggota()->count(),
        ]);

        return [
            Stat::make('Anggota Mabigus dan LPK', $counts['mabigus_lpk']),
            Stat::make('User Aktif', $counts['users']),
            Stat::make('Pembina 08-137', $counts['pembina_08_137']),
            Stat::make('Pembina 08-138', $counts['pembina_08_138']),
            Stat::make('Racana Soetan Koemala Pontas', $counts['anggota_racana_soetan']),
            Stat::make('Racana Rasuna Said', $counts['anggota_racana_rasuna']),
            Stat::make('Ambalan Soetan Koemala Pontas', $counts['anggota_ambalan_soetan']),
            Stat::make('Ambalan Rasuna Said', $counts['anggota_ambalan_rasuna']),
            Stat::make('Calon Anggota', $counts['calon_anggota']),
        ];
    }
}

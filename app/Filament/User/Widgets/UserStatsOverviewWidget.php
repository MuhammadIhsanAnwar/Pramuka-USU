<?php

namespace App\Filament\User\Widgets;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\MabigusMember;
use App\Models\NewsPost;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UserStatsOverviewWidget extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '120s';

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int|array|null
    {
        return 2;
    }

    protected function getStats(): array
    {
        $user = Auth::user();
        $counts = Cache::remember('dashboard.user.stats.'.($user?->id ?? 'guest'), now()->addMinutes(2), fn (): array => [
            'mabigus_lpk' => MabigusMember::query()->count(),
            'active_users' => User::query()->where('is_active', true)->whereHas('roles', fn ($query) => $query->where('name', RoleName::User->value))->count(),
            'pembina_08_137' => User::query()->where('satuan', 'Gugus Depan Gerakan Pramuka Kota Medan 08-137')->count(),
            'pembina_08_138' => User::query()->where('satuan', 'Gugus Depan Gerakan Pramuka Kota Medan 08-138')->count(),
            'racana_soetan' => User::query()->withoutCalonAnggota()->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])->where('satuan', 'Racana Soetan Koemala Pontas')->count(),
            'racana_rasuna' => User::query()->withoutCalonAnggota()->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])->where('satuan', 'Racana Rasuna Said')->count(),
            'ambalan_soetan' => User::query()->withoutCalonAnggota()->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])->where('satuan', 'Ambalan Soetan Koemala Pontas')->count(),
            'ambalan_rasuna' => User::query()->withoutCalonAnggota()->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])->where('satuan', 'Ambalan Rasuna Said')->count(),
            'calon_anggota' => User::query()->calonAnggota()->count(),
            'attendance' => Attendance::query()->where('user_id', $user?->id)->count(),
            'upcoming_agendas' => EventAgenda::query()->published()->upcoming()->count(),
            'own_news' => NewsPost::query()->where('author_id', $user?->id)->count(),
        ]);

        return [
            Stat::make('Jumlah Anggota Mabigus dan LPK', $counts['mabigus_lpk'])
                ->color('primary'),
            Stat::make('Jumlah User Aktif', $counts['active_users'])
                ->color('success'),
            Stat::make('Jumlah Pembina 08-137', $counts['pembina_08_137'])
                ->color('primary'),
            Stat::make('Jumlah Pembina 08-138', $counts['pembina_08_138'])
                ->color('primary'),
            Stat::make('Jumlah Anggota Racana Soetan Koemala Pontas', $counts['racana_soetan'])
                ->color('secondary'),
            Stat::make('Jumlah Anggota Racana Rasuna Said', $counts['racana_rasuna'])
                ->color('secondary'),
            Stat::make('Jumlah Anggota Ambalan Soetan Koemala Pontas', $counts['ambalan_soetan'])
                ->color('secondary'),
            Stat::make('Jumlah Anggota Ambalan Rasuna Said', $counts['ambalan_rasuna'])
                ->color('secondary'),
            Stat::make('Jumlah Calon Anggota', $counts['calon_anggota'])
                ->color('danger'),
            Stat::make('Presensi', $counts['attendance'])
                ->description('Total riwayat kehadiran Anda')
                ->color('success')
                ->url(url('/user/presensi')),
            Stat::make('Agenda Mendatang', $counts['upcoming_agendas'])
                ->description('Agenda yang akan datang')
                ->color('warning')
                ->url(url('/user/agenda')),
            Stat::make('Berita Saya', $counts['own_news'])
                ->description('Jumlah berita yang Anda buat')
                ->color('primary')
                ->url(url('/user/berita-terkirim')),
        ];
    }
}

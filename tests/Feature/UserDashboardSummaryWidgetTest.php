<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\User\Widgets\UserStatsOverviewWidget;
use App\Models\MabigusMember;
use App\Models\User;
use App\Services\MemberQrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserDashboardSummaryWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_dashboard_renders_profile_summary_widget(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.test',
            'avatar_path' => 'profiles/test-user.png',
            'nta' => '08-137-001',
            'jabatan' => 'Pradana',
            'satuan' => 'Racana Soetan Koemala Pontas',
            'golongan' => 'Penegak',
            'tingkatan' => 'Bantara',
            'is_active' => true,
        ]);

        Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);
        $user->assignRole(RoleName::User->value);

        foreach (range(1, 2) as $index) {
            MabigusMember::query()->create([
                'name' => 'Anggota Mabigus '.$index,
                'jabatan' => 'Anggota',
                'nta' => '08-137-00'.$index,
            ]);
        }
        Cache::forget('dashboard.user.stats.'.$user->id);

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->once()
            ->with($user)
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/test-user.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $this->actingAs($user)
            ->get(route('filament.user.pages.dashboard'))
            ->assertOk()
            ->assertDontSee('Jumlah Purna')
            ->assertSee('Ringkasan Profil Anda')
            ->assertSee('Kehadiran Internal')
            ->assertSee('Kehadiran Eksternal')
            ->assertSee('Keaktifan keseluruhan')
            ->assertSee('Tidak Aktif')
            ->assertSee('Nomor Tanda Anggota')
            ->assertSee('wire:name="App\\Filament\\Admin\\Widgets\\WebsiteVisitChartWidget"', false)
            ->assertSee('wire:name="App\\Filament\\Admin\\Widgets\\AttendanceChartWidget"', false)
            ->assertSee('wire:name="App\\Filament\\User\\Widgets\\UserPersonalAttendanceChartWidget"', false)
            ->assertSee('wire:name="App\\Filament\\Admin\\Widgets\\NewsMonthlyChartWidget"', false)
            ->assertSee('--cols-default: repeat(1, minmax(0, 1fr));', false)
            ->assertSee('--col-span-lg: 1 / -1;', false)
            ->assertSee('grid-template-areas: "profile internal external";', false)
            ->assertSee('height: fit-content;', false)
            ->assertSee('grid-template-columns: minmax(0, 1fr) 128px;', false)
            ->assertSee('width: 4.125rem;', false)
            ->assertSee('height: 5.5rem;', false)
            ->assertSee('max-width: 128px;', false)
            ->assertSee('src="'.asset('storage/profiles/test-user.png').'" alt="Foto profil Test User"', false)
            ->assertSee('src="'.asset('storage/qr_profil/test-user.svg').'" alt="QR Code profil Test User"', false)
            ->assertSee('08-137-001')
            ->assertSee('Pradana')
            ->assertSee('Racana Soetan Koemala Pontas')
            ->assertSee('Bantara');
    }

    public function test_user_dashboard_stats_show_mabigus_and_lpk_member_count(): void
    {
        $user = User::factory()->create();

        MabigusMember::query()->create([
            'name' => 'Anggota Mabigus 1',
            'jabatan' => 'Anggota',
            'nta' => '08-137-001',
        ]);
        MabigusMember::query()->create([
            'name' => 'Anggota Mabigus 2',
            'jabatan' => 'Anggota',
            'nta' => '08-137-002',
        ]);
        Cache::forget('dashboard.user.stats.'.$user->id);

        Livewire::actingAs($user)
            ->test(UserStatsOverviewWidget::class)
            ->assertSee('Jumlah Anggota Mabigus dan LPK')
            ->assertSee('2');
    }

    public function test_user_dashboard_counts_prospective_members_by_jabatan(): void
    {
        $user = User::factory()->create();
        User::factory()->create([
            'jenis_user' => 'peserta_didik',
            'jabatan' => 'Tamu Ambalan',
            'satuan' => 'Ambalan Soetan Koemala Pontas',
        ]);
        User::factory()->create([
            'jenis_user' => 'pembina',
            'jabatan' => 'Calon Anggota Racana',
        ]);
        User::factory()->create([
            'jenis_user' => 'tamu',
            'jabatan' => 'Tamu',
        ]);
        Cache::forget('dashboard.user.stats.'.$user->id);

        Livewire::actingAs($user)
            ->test(UserStatsOverviewWidget::class)
            ->assertSeeInOrder(['Jumlah Calon Anggota', '2'])
            ->assertDontSee('Jumlah Tamu');
    }
}

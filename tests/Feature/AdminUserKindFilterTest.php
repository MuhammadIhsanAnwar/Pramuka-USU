<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\MabigusMemberResource\Pages\CreateMabigusMember;
use App\Filament\Admin\Resources\UserDataResource\Pages\ListUserData;
use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Filament\Admin\Widgets\AdminStatsOverview;
use App\Models\MabigusMember;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminUserKindFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole(RoleName::Admin->value);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_users_table_can_filter_to_pembina_and_peserta_didik(): void
    {
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);
        $pesertaDidik = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);

        Livewire::test(ListUsers::class)
            ->assertTableFilterExists('jenis_user')
            ->filterTable('jenis_user', UserKind::Pembina->value)
            ->assertCanSeeTableRecords([$pembina])
            ->assertCanNotSeeTableRecords([$pesertaDidik]);
    }

    public function test_all_caps_user_name_is_saved_in_title_case_without_changing_mixed_case(): void
    {
        $normalizedName = User::factory()->create(['name' => 'BUDI AZIZ']);
        $mixedCaseName = User::factory()->create(['name' => 'van der Sar']);

        $this->assertSame('Budi Aziz', $normalizedName->name);
        $this->assertSame('van der Sar', $mixedCaseName->name);
    }

    public function test_legacy_purna_accounts_are_labeled_alumni_in_the_users_table(): void
    {
        $alumni = User::factory()->create(['jenis_user' => UserKind::Purna->value]);

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$alumni])
            ->assertSee('Alumni')
            ->assertDontSee('Purna');
    }

    public function test_user_table_images_open_their_source_files_in_new_tabs(): void
    {
        $user = User::factory()->create([
            'avatar_path' => 'foto_profil/anggota-uji.jpg',
            'qr_code_path' => 'qr_profil/anggota-uji.svg',
        ]);

        $html = Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$user])
            ->html();

        $this->assertStringContainsString('href="'.$user->avatar_url.'"', $html);
        $this->assertStringContainsString('href="'.$user->qr_code_url.'"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
        $this->assertStringContainsString('height: 120px', $html);
        $this->assertStringContainsString('width: 90px', $html);
        $this->assertStringContainsString('object-fit: cover', $html);
    }

    public function test_admin_user_tables_show_the_about_page_placeholder_when_a_profile_photo_is_missing(): void
    {
        $user = User::factory()->create([
            'avatar_path' => null,
            'is_active' => true,
        ]);
        $placeholderUrl = asset('images/default-avatar.svg');

        $this->assertSame($placeholderUrl, $user->avatar_url);
        $this->assertFileExists(public_path('images/default-avatar.svg'));

        $usersTableHtml = Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$user])
            ->html();

        $userDataTableHtml = Livewire::test(ListUserData::class)
            ->assertCanSeeTableRecords([$user])
            ->html();

        $this->assertStringContainsString('src="'.$placeholderUrl.'"', $usersTableHtml);
        $this->assertStringContainsString('src="'.$placeholderUrl.'"', $userDataTableHtml);
    }

    public function test_admin_stats_show_the_mabigus_lpk_count_without_a_purna_count(): void
    {
        foreach (range(1, 2) as $index) {
            MabigusMember::query()->create([
                'name' => 'Anggota Mabigus '.$index,
                'jabatan' => 'Anggota',
                'nta' => '08-137-00'.$index,
            ]);
        }
        Cache::forget('dashboard.admin.stats');

        Livewire::test(AdminStatsOverview::class)
            ->assertSee('Anggota Mabigus dan LPK')
            ->assertSee('2')
            ->assertDontSee('Purna');
    }

    public function test_admin_stats_count_prospective_members_by_jabatan(): void
    {
        User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'jabatan' => 'Anggota Tamu Ambalan',
            'satuan' => 'Ambalan Soetan Koemala Pontas',
        ]);
        User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'jabatan' => 'Calon Anggota Racana',
        ]);
        User::factory()->create([
            'jenis_user' => UserKind::Tamu->value,
            'jabatan' => 'Tamu',
        ]);
        Cache::forget('dashboard.admin.stats');

        Livewire::test(AdminStatsOverview::class)
            ->assertSeeInOrder(['Calon Anggota', '2'])
            ->assertDontSee('Tamu');
    }

    public function test_user_data_table_can_filter_to_pembina_and_peserta_didik(): void
    {
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);
        $pesertaDidik = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);

        Livewire::test(ListUserData::class)
            ->assertTableFilterExists('jenis_user')
            ->filterTable('jenis_user', UserKind::PesertaDidik->value)
            ->assertCanSeeTableRecords([$pesertaDidik])
            ->assertCanNotSeeTableRecords([$pembina]);
    }

    public function test_user_data_biodata_table_displays_nickname(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'nickname' => 'Budi',
        ]);

        Livewire::test(ListUserData::class)
            ->set('activeTab', 'biodata')
            ->assertTableColumnExists('nickname')
            ->assertCanSeeTableRecords([$user])
            ->assertSee('Budi')
            ->assertDontSee('Nomor Telepon');
    }

    public function test_user_data_table_images_open_their_source_files_in_new_tabs(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'avatar_path' => 'foto_profil/anggota-data-uji.jpg',
            'qr_code_path' => 'qr_profil/anggota-data-uji.svg',
        ]);

        $html = Livewire::test(ListUserData::class)
            ->assertCanSeeTableRecords([$user])
            ->html();

        $this->assertStringContainsString('href="'.$user->avatar_url.'"', $html);
        $this->assertStringContainsString('href="'.$user->qr_code_url.'"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
        $this->assertStringContainsString('height: 120px', $html);
        $this->assertStringContainsString('width: 90px', $html);
        $this->assertStringContainsString('object-fit: cover', $html);
    }

    public function test_users_table_can_filter_active_and_inactive_accounts(): void
    {
        $activeUser = User::factory()->create(['is_active' => true]);
        $inactiveUser = User::factory()->create(['is_active' => false]);

        Livewire::test(ListUsers::class)
            ->assertTableFilterExists('is_active')
            ->filterTable('is_active', '0')
            ->assertCanSeeTableRecords([$inactiveUser])
            ->assertCanNotSeeTableRecords([$activeUser]);
    }

    public function test_successful_login_records_the_last_login_timestamp(): void
    {
        $user = User::factory()->create();

        Auth::guard('web')->login($user);

        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_users_table_displays_last_login_time_or_never_logged_in_placeholder(): void
    {
        $lastLoginAt = now()->subHour()->startOfSecond();
        $user = User::factory()->create();
        $user->forceFill(['last_login_at' => $lastLoginAt])->saveQuietly();
        $neverLoggedInUser = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->assertTableColumnExists('last_login_at')
            ->assertCanSeeTableRecords([$user, $neverLoggedInUser])
            ->assertSee($user->fresh()->last_login_at->translatedFormat('d F Y H:i:s'))
            ->assertSee('Belum pernah login');
    }

    public function test_user_data_table_only_shows_active_accounts(): void
    {
        $activeUser = User::factory()->create(['is_active' => true]);
        $inactiveUser = User::factory()->create(['is_active' => false]);

        Livewire::test(ListUserData::class)
            ->assertCanSeeTableRecords([$activeUser])
            ->assertCanNotSeeTableRecords([$inactiveUser]);
    }

    public function test_user_data_table_displays_kta_link_in_pramuka_data(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'kta_path' => 'kta/kta-pramuka.pdf',
        ]);

        Livewire::test(ListUserData::class)
            ->set('activeTab', 'data-pramuka')
            ->assertCanSeeTableRecords([$user])
            ->assertSee('KTA Pramuka')
            ->assertSee('Lihat KTA')
            ->assertSee('/storage/kta/kta-pramuka.pdf');
    }

    public function test_admin_can_add_mabigus_profile_with_photo_and_nta(): void
    {
        Storage::fake('public_storage');

        Livewire::test(CreateMabigusMember::class)
            ->fillForm([
                'name' => 'Pembina Mabigus',
                'jabatan' => 'Ketua Mabigus',
                'nta' => '08-137-001',
                'photo_path' => UploadedFile::fake()->image('profile.jpg'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $member = MabigusMember::query()
            ->where('name', 'Pembina Mabigus')
            ->firstOrFail();

        $this->assertSame('Ketua Mabigus', $member->jabatan);
        $this->assertSame('08-137-001', $member->nta);
        $this->assertSame('foto_profil/pembina-mabigus.jpg', $member->photo_path);
        Storage::disk('public_storage')->assertExists($member->photo_path);
    }

    public function test_admin_can_add_mabigus_profile_without_a_photo(): void
    {
        Livewire::test(CreateMabigusMember::class)
            ->fillForm([
                'name' => 'Pembina Tanpa Foto',
                'jabatan' => 'Anggota',
                'nta' => '08-137-002',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('mabigus_members', [
            'name' => 'Pembina Tanpa Foto',
            'photo_path' => null,
        ]);
    }
}

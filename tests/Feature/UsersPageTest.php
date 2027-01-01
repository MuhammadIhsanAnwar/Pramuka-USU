<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\User\Pages\UsersPage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UsersPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);
        Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);

        $currentUser = User::factory()->create(['is_active' => true]);
        $currentUser->assignRole(RoleName::User->value);

        $this->actingAs($currentUser);
        Filament::setCurrentPanel(Filament::getPanel('user'));
    }

    public function test_users_page_has_a_large_title_and_excludes_admin_accounts(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Akun']);
        $admin->assignRole(RoleName::Admin->value);
        $member = User::factory()->create([
            'name' => 'Anggota Akun',
            'qr_code_path' => 'qr_profil/anggota.svg',
        ]);

        Livewire::test(UsersPage::class)
            ->assertSee('Pengguna')
            ->assertSee('rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm', false)
            ->assertDontSee('Lihat QR dan informasi dasar anggota lainnya.')
            ->assertCanSeeTableRecords([$member])
            ->assertCanNotSeeTableRecords([$admin]);
    }

    public function test_users_page_can_filter_by_user_kind_and_unit(): void
    {
        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'satuan' => 'Gugus Depan 08-137',
            'qr_code_path' => 'qr_profil/pembina.svg',
        ]);
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'satuan' => 'Racana Rasuna Said',
            'qr_code_path' => 'qr_profil/peserta-didik.svg',
        ]);

        Livewire::test(UsersPage::class)
            ->assertTableFilterExists('jenis_user')
            ->assertTableFilterExists('satuan')
            ->filterTable('jenis_user', UserKind::Pembina->value)
            ->assertCanSeeTableRecords([$pembina])
            ->assertCanNotSeeTableRecords([$student])
            ->removeTableFilter('jenis_user')
            ->filterTable('satuan', 'Racana Rasuna Said')
            ->assertCanSeeTableRecords([$student])
            ->assertCanNotSeeTableRecords([$pembina]);
    }

    public function test_users_page_displays_larger_qr_and_profile_images(): void
    {
        $member = User::factory()->create([
            'qr_code_path' => 'qr_profil/member.svg',
            'avatar_path' => 'foto_profil/member.jpg',
        ]);

        $html = Livewire::test(UsersPage::class)
            ->assertCanSeeTableRecords([$member])
            ->html();

        $this->assertStringContainsString('height: 8rem; width: 8rem', $html);
        $this->assertStringContainsString('height: 120px', $html);
        $this->assertStringContainsString('width: 90px', $html);
    }

    public function test_users_page_sorts_members_by_unit_then_name(): void
    {
        $laterUnit = User::factory()->create([
            'name' => 'A Anggota',
            'satuan' => 'Racana',
            'qr_code_path' => 'qr_profil/a-anggota.svg',
        ]);
        $earlierUnit = User::factory()->create([
            'name' => 'Z Anggota',
            'satuan' => 'Ambalan',
            'qr_code_path' => 'qr_profil/z-anggota.svg',
        ]);

        Livewire::test(UsersPage::class)
            ->assertTableColumnExists('satuan')
            ->assertCanSeeTableRecords([$earlierUnit, $laterUnit], inOrder: true);
    }
}

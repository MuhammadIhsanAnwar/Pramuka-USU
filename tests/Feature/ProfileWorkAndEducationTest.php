<?php

namespace Tests\Feature;

use App\Filament\User\Pages\EditProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfileWorkAndEducationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate([
            'name' => 'User',
            'guard_name' => 'web',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('user'));
    }

    public function test_user_can_save_work_and_workplace_in_the_work_profile_section(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'job' => 'Mahasiswa',
                    'workplace' => 'Universitas Sumatera Utara',
                ],
            ], 'form')
            ->call('saveSection', 'data-pekerjaan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->getKey(),
            'job' => 'Mahasiswa',
            'workplace' => 'Universitas Sumatera Utara',
        ]);
    }

    public function test_user_can_save_a_distinct_education_level(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'education_status' => 'Mahasiswa',
                    'education_level' => 'Magister',
                    'nim' => '123456789',
                    'kampus' => 'Universitas Sumatera Utara',
                    'fakultas' => 'Ilmu Sosial dan Ilmu Politik',
                    'program_studi' => 'Administrasi Publik',
                ],
            ], 'form')
            ->call('saveSection', 'riwayat-pendidikan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->getKey(),
            'education_status' => 'Mahasiswa',
            'education_level' => 'Magister',
        ]);
    }

    public function test_profile_tabs_show_work_and_education_fields(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'data-pekerjaan')
            ->assertSee('Pekerjaan')
            ->assertSee('Instansi Tempat Bekerja')
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->assertSee('Jenjang Pendidikan')
            ->assertSee('Sarjana (S1)')
            ->assertSee('Magister (S2)')
            ->assertSee('Doktor (S3)')
            ->assertSee('Profesi');
    }
}

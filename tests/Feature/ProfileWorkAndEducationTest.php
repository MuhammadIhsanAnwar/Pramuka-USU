<?php

namespace Tests\Feature;

use App\Filament\User\Pages\EditProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

    public function test_user_can_save_nickname_in_biodata(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'nickname' => 'BUDI AZIZ',
                    'birth_place' => 'KOTA MEDAN',
                    'birth_date' => '2000-01-01',
                    'gender' => 'Laki-laki',
                    'religion' => 'Islam',
                    'blood_type' => 'O',
                    'hobby' => 'Membaca Novel',
                    'siblings_count' => 2,
                    'whatsapp_number' => '081234567890',
                    'marital_status' => 'Belum Kawin',
                ],
            ], 'form')
            ->call('saveSection', 'biodata')
            ->assertHasNoErrors();

        $this->assertSame('Budi Aziz', $user->fresh()->nickname);
        $this->assertSame('Kota Medan', $user->fresh()->birth_place);
        $this->assertSame('Membaca Novel', $user->fresh()->hobby);
    }

    public function test_user_can_edit_name_without_changing_other_profile_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Sebelumnya',
            'nickname' => 'Panggilan',
            'birth_place' => 'Medan',
            'birth_date' => '2000-01-01',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'blood_type' => 'O',
            'hobby' => 'Membaca',
            'siblings_count' => 2,
            'whatsapp_number' => '081234567890',
            'marital_status' => 'Belum Kawin',
            'avatar_path' => 'foto_profil/nama-sebelumnya.jpg',
            'satuan' => 'Ambalan Soetan Koemala Pontas',
        ]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->assertSee('Nama dan Gelar')
            ->fillForm([
                'data' => [
                    'name' => 'Prof. Dr. Nama Baru',
                ],
            ], 'form')
            ->call('saveSection', 'biodata')
            ->assertHasNoErrors();

        $user = $user->fresh();

        $this->assertSame('Prof. Dr. Nama Baru', $user->name);
        $this->assertSame('Panggilan', $user->nickname);
        $this->assertSame('Medan', $user->birth_place);
        $this->assertSame('081234567890', $user->whatsapp_number);
        $this->assertSame('foto_profil/nama-sebelumnya.jpg', $user->avatar_path);
        $this->assertSame('Ambalan Soetan Koemala Pontas', $user->satuan);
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

    public function test_user_can_select_lpk_as_their_unit(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'satuan' => 'Lembaga Pemeriksa Keuangan Gugus Depan',
                    'jabatan' => 'Anggota LPK',
                    'nta' => '08-137-004',
                    'tahun_masuk_pramuka_usu' => 2026,
                    'nama_omantaru' => 'Widantara',
                    'golongan' => 'Pembina',
                    'tingkatan' => 'KMD',
                ],
            ], 'form')
            ->call('saveSection', 'data-pramuka')
            ->assertHasNoErrors();

        $this->assertSame('Lembaga Pemeriksa Keuangan Gugus Depan', $user->fresh()->satuan);
    }

    public function test_user_can_save_multiple_education_histories_by_level(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'education_status' => 'Mahasiswa',
                    'education_sarjana' => [
                        [
                            'nim' => '123456789',
                            'kampus' => 'UNIVERSITAS SUMATERA UTARA',
                            'fakultas' => 'ILMU SOSIAL DAN ILMU POLITIK',
                            'program_studi' => 'Sosiologi',
                        ],
                    ],
                    'education_magister' => [
                        [
                            'nim' => '987654321',
                            'kampus' => 'Universitas Sumatera Utara',
                            'fakultas' => 'Ilmu Sosial dan Ilmu Politik',
                            'program_studi' => 'Administrasi Publik',
                        ],
                    ],
                ],
            ], 'form')
            ->call('saveSection', 'riwayat-pendidikan')
            ->assertHasNoErrors();

        $this->assertSame('Mahasiswa', $user->fresh()->education_status);
        $this->assertDatabaseHas('user_educations', [
            'user_id' => $user->getKey(),
            'education_level' => 'Sarjana',
            'nim' => '123456789',
            'kampus' => 'Universitas Sumatera Utara',
            'program_studi' => 'Sosiologi',
        ]);
        $this->assertDatabaseHas('user_educations', [
            'user_id' => $user->getKey(),
            'education_level' => 'Magister',
            'nim' => '987654321',
            'program_studi' => 'Administrasi Publik',
        ]);
        $this->assertSame(2, $user->educations()->count());
    }

    public function test_student_status_requires_at_least_one_education_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'education_status' => 'Mahasiswa',
                ],
            ], 'form')
            ->call('saveSection', 'riwayat-pendidikan')
            ->assertHasNoErrors();

        $this->assertNull($user->fresh()->education_status);
        $this->assertDatabaseCount('user_educations', 0);
    }

    public function test_profile_tabs_show_work_and_education_fields(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        $profileHtml = Livewire::test(EditProfile::class)->html();
        $scoutDataTabPosition = strpos($profileHtml, 'Data Pramuka');
        $workDataTabPosition = strpos($profileHtml, 'Data Pekerjaan');

        $this->assertNotFalse($scoutDataTabPosition);
        $this->assertNotFalse($workDataTabPosition);
        $this->assertLessThan($workDataTabPosition, $scoutDataTabPosition);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'data-pekerjaan')
            ->assertSee('Pekerjaan')
            ->assertSee('Instansi Tempat Bekerja')
            ->set('activeProfileTab', 'biodata')
            ->assertDontSee('Nomor Telepon')
            ->assertSee('Nomor WhatsApp')
            ->set('activeProfileTab', 'data-pramuka')
            ->assertSee('Lembaga Pemeriksa Keuangan Gugus Depan')
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->assertSee('Pendidikan Sarjana')
            ->assertSee('Pendidikan Magister')
            ->assertSee('Pendidikan Doktor')
            ->assertSee('Pendidikan Profesi')
            ->assertSee('Tambah Riwayat Sarjana')
            ->assertDontSee('Jenjang Pendidikan');
    }

    public function test_education_history_repeater_displays_move_and_remove_actions(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        $profileHtml = Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'education_sarjana' => [
                        [
                            'nim' => '251402044',
                            'kampus' => 'Universitas Sumatera Utara',
                            'fakultas' => 'Ilmu Komputer',
                            'program_studi' => 'Teknologi Informasi',
                        ],
                    ],
                ],
            ], 'form')
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->html();

        $this->assertStringContainsString('Pindahkan riwayat pendidikan', $profileHtml);
        $this->assertStringContainsString('Hapus riwayat pendidikan', $profileHtml);
        $this->assertStringContainsString('M3 7.5 7.5 3', $profileHtml);
        $this->assertStringContainsString('M6 18 18 6M6 6l12 12', $profileHtml);
    }

    public function test_legacy_education_data_is_backfilled_into_education_histories(): void
    {
        $user = User::factory()->create();
        if (! Schema::hasColumn('users', 'education_level')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('education_level', 50)->nullable();
            });
        }

        DB::table('users')->where('id', $user->getKey())->update([
            'education_level' => 'Doktor',
            'nim' => '123456789',
            'kampus' => 'Universitas Sumatera Utara',
            'fakultas' => 'Ilmu Sosial dan Ilmu Politik',
            'program_studi' => 'Sosiologi',
        ]);
        Schema::dropIfExists('user_educations');

        $migration = require base_path('database/migrations/2026_12_31_195800_create_user_educations_table.php');
        $migration->up();

        $this->assertDatabaseHas('user_educations', [
            'user_id' => $user->getKey(),
            'education_level' => 'Doktor',
            'nim' => '123456789',
        ]);
    }
}

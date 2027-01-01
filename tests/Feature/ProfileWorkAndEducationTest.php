<?php

namespace Tests\Feature;

use App\Filament\User\Pages\EditProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
                'avatar_path' => ['foto_profil/profil.jpg'],
                'data' => [
                    'name' => 'Nama User',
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

    public function test_parent_details_without_address_rules_preserve_existing_addresses(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $user->guardians()->createMany([
            [
                'guardian_type' => 'father',
                'name' => 'Nama Ayah Lama',
                'status' => 'Hidup',
                'address' => 'Alamat Ayah Lama',
                'phone' => '081111111111',
            ],
            [
                'guardian_type' => 'mother',
                'name' => 'Nama Ibu Lama',
                'status' => 'Hidup',
                'address' => 'Alamat Ibu Lama',
                'phone' => '082222222222',
            ],
        ]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'orang-tua')
            ->assertDontSee('Alamat Lengkap')
            ->fillForm([
                'data' => [
                    'father_name' => 'Nama Ayah Baru',
                    'father_status' => 'Hidup',
                    'father_phone' => '081111111111',
                    'mother_name' => 'Nama Ibu Baru',
                    'mother_status' => 'Hidup',
                    'mother_phone' => '082222222222',
                    'guardian_name' => 'Nama Wali',
                    'guardian_status' => 'Kakek',
                    'guardian_phone' => '083333333333',
                ],
            ], 'form')
            ->call('saveSection', 'orang-tua')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('user_guardians', [
            'user_id' => $user->getKey(),
            'guardian_type' => 'father',
            'name' => 'Nama Ayah Baru',
            'address' => 'Alamat Ayah Lama',
        ]);
        $this->assertDatabaseHas('user_guardians', [
            'user_id' => $user->getKey(),
            'guardian_type' => 'mother',
            'name' => 'Nama Ibu Baru',
            'address' => 'Alamat Ibu Lama',
        ]);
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
            ->set('activeProfileTab', 'data-pekerjaan')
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

    public function test_kta_image_upload_is_saved_to_public_storage_with_the_users_name(): void
    {
        Storage::fake('public_storage');

        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'data-pramuka')
            ->fillForm([
                'data' => [
                    'kta_path' => UploadedFile::fake()->image('kta.jpg'),
                ],
            ], 'form');

        $path = 'kta/'.Str::slug($user->name).'-'.$user->getKey().'.jpg';

        $this->assertSame($path, $user->fresh()->kta_path);
        Storage::disk('public_storage')->assertExists($path);
    }

    public function test_user_can_select_lpk_as_their_unit(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'data-pramuka')
            ->fillForm([
                'data' => [
                    'satuan' => 'Lembaga Pemeriksa Keuangan Gugus Depan',
                    'jabatan' => 'Anggota LPK',
                    'nta' => '08-137-004',
                    'tahun_masuk_pramuka_usu' => 2026,
                    'nama_omantaru' => 'Widantara',
                    'golongan' => 'Pembina',
                    'tingkatan' => 'KMD',
                    'kta_path' => ['kta/anggota.pdf'],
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
            ->set('activeProfileTab', 'riwayat-pendidikan')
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

    public function test_student_status_requires_sarjana_or_diploma_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->fillForm([
                'data' => [
                    'education_status' => 'Mahasiswa',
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
            ->assertHasErrors(['data.data.education_sarjana']);

        $this->assertNull($user->fresh()->education_status);
        $this->assertDatabaseCount('user_educations', 0);
    }

    public function test_non_student_can_save_education_status_without_histories(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->fillForm([
                'data' => [
                    'education_status' => 'Bukan Mahasiswa',
                ],
            ], 'form')
            ->call('saveSection', 'riwayat-pendidikan')
            ->assertHasNoErrors();

        $this->assertSame('Bukan Mahasiswa', $user->fresh()->education_status);
        $this->assertDatabaseCount('user_educations', 0);
    }

    public function test_alumni_cannot_add_education_history(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->fillForm([
                'data' => [
                    'education_status' => 'Alumni',
                    'education_sarjana' => [
                        [
                            'nim' => '123456789',
                            'kampus' => 'Universitas Sumatera Utara',
                            'fakultas' => 'Ilmu Sosial dan Ilmu Politik',
                            'program_studi' => 'Sosiologi',
                        ],
                    ],
                ],
            ], 'form')
            ->call('saveSection', 'riwayat-pendidikan')
            ->assertHasNoErrors();

        $this->assertSame('Alumni', $user->fresh()->education_status);
        $this->assertSame(0, $user->educations()->count());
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
            ->fillForm([
                'data' => ['education_status' => 'Mahasiswa'],
            ], 'form')
            ->set('activeProfileTab', 'data-pekerjaan')
            ->assertSee('Pekerjaan')
            ->assertSee('Instansi Tempat Bekerja')
            ->set('activeProfileTab', 'biodata')
            ->assertDontSee('Nomor Telepon')
            ->assertSee('Nomor WhatsApp')
            ->set('activeProfileTab', 'data-pramuka')
            ->assertSee('Lembaga Pemeriksa Keuangan Gugus Depan')
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->assertSee('Pendidikan Sarjana/ Diploma')
            ->assertSee('Pendidikan Magister')
            ->assertSee('Pendidikan Doktor')
            ->assertSee('Pendidikan Profesi')
            ->assertSee('Tambah Riwayat Sarjana/ Diploma')
            ->assertDontSee('Jenjang Pendidikan');
    }

    public function test_non_student_does_not_see_education_history_repeaters(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('activeProfileTab', 'riwayat-pendidikan')
            ->fillForm([
                'data' => ['education_status' => 'Bukan Mahasiswa'],
            ], 'form')
            ->assertDontSee('Tambah Riwayat Sarjana/ Diploma')
            ->assertDontSee('Tambah Riwayat Magister')
            ->assertDontSee('Tambah Riwayat Doktor')
            ->assertDontSee('Tambah Riwayat Profesi');
    }

    public function test_education_history_repeater_displays_move_and_remove_actions(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        $profileHtml = Livewire::test(EditProfile::class)
            ->fillForm([
                'data' => [
                    'education_status' => 'Mahasiswa',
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
        $this->assertStringContainsString('M12 4v16m0-16-4 4m4-4 4 4m-4 12-4-4m4 4 4-4', $profileHtml);
        $this->assertStringContainsString('m6 6 12 12M18 6 6 18', $profileHtml);
        $this->assertStringContainsString('stroke="#fff"', $profileHtml);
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

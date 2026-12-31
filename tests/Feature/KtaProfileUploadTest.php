<?php

namespace Tests\Feature;

use App\Filament\User\Pages\EditProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KtaProfileUploadTest extends TestCase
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

    public function test_user_can_upload_required_kta_to_public_storage_kta_directory(): void
    {
        Storage::fake('public_storage');

        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');
        $this->actingAs($user);

        $profile = Livewire::test(EditProfile::class);
        Storage::disk('public_storage')->put('kta/kta-lama.pdf', 'berkas lama');
        $user->forceFill(['kta_path' => 'kta/kta-lama.pdf'])->save();

        $profile->set('activeProfileTab', 'data-pramuka')
            ->fillForm([
                'data' => [
                    'satuan' => 'Racana Soetan Koemala Pontas',
                    'jabatan' => 'Anggota',
                    'nta' => '08-137-001',
                    'tahun_masuk_pramuka_usu' => 2024,
                    'nama_omantaru' => 'Omantaru 2024',
                    'golongan' => 'Penegak',
                    'tingkatan' => 'Penegak Bantara',
                    'kta_path' => UploadedFile::fake()->image('kta.jpg'),
                ],
            ], 'form')
            ->call('saveSection', 'data-pramuka')
            ->assertHasNoErrors();

        $path = $user->fresh()->kta_path;

        $this->assertIsString($path);
        $this->assertStringStartsWith('kta/', $path);
        Storage::disk('public_storage')->assertExists($path);
        Storage::disk('public_storage')->assertMissing('kta/kta-lama.pdf');
    }

    public function test_user_profile_photo_uses_the_user_name_in_public_storage(): void
    {
        Storage::fake('public_storage');
        Storage::disk('public_storage')->put('foto_profil/foto-lama.jpg', 'foto lama');

        $user = User::factory()->create([
            'name' => 'Dewi Anggraini',
            'is_active' => true,
        ]);
        $user->assignRole('User');
        $this->actingAs($user);

        $profile = Livewire::test(EditProfile::class);
        $user->forceFill(['avatar_path' => 'foto_profil/foto-lama.jpg'])->save();

        $profile->fillForm([
            'avatar_path' => UploadedFile::fake()->image('profile.jpg', 300, 400),
            'data' => [
                'birth_place' => 'Medan',
                'nickname' => 'Dewi',
                'birth_date' => '2000-01-01',
                'gender' => 'Perempuan',
                'religion' => 'Islam',
                'blood_type' => 'O',
                'hobby' => 'Membaca',
                'siblings_count' => 1,
                'whatsapp_number' => '081234567890',
                'marital_status' => 'Belum Kawin',
            ],
        ], 'form')
            ->call('saveSection', 'biodata')
            ->assertHasNoErrors();

        $path = $user->fresh()->avatar_path;

        $this->assertSame('foto_profil/dewi-anggraini.jpg', $path);
        Storage::disk('public_storage')->assertExists($path);
        Storage::disk('public_storage')->assertMissing('foto_profil/foto-lama.jpg');
    }

    public function test_profile_page_renders_fields_for_the_active_tab_on_initial_load(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');

        $response = $this->actingAs($user)->get(route('filament.user.auth.profile'));

        $response->assertOk()
            ->assertSee('Tempat Lahir')
            ->assertSee('Upload Pas Foto');

        $this->assertMatchesRegularExpression(
            '/<div\b(?=[^>]*class="(?=[^"]*\bfi-sc-tabs-tab\b)(?=[^"]*\bfi-active\b)[^"]*")[^>]*>.*?Tempat Lahir/s',
            $response->getContent(),
        );
    }
}

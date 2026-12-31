<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages\CreateHeregistrationCampaign;
use App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages\ListHeregistrationCampaigns;
use App\Filament\User\Pages\HeregistrationPage;
use App\Models\HeregistrationCampaign;
use App\Models\HeregistrationSubmission;
use App\Models\User;
use App\Services\HeregistrationService;
use DateTimeInterface;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class HeregistrationTest extends TestCase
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

    public function test_only_an_active_targeted_student_with_an_open_campaign_has_pending_heregistration(): void
    {
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value, 'is_active' => true]);
        $untargetedStudent = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value, 'is_active' => true]);
        $campaign = $this->createCampaign();
        $campaign->targetUsers()->attach($student->getKey());

        $this->assertTrue($student->is_active);
        $this->assertSame(UserKind::PesertaDidik, $student->jenis_user);
        $this->assertDatabaseHas('heregistration_campaign_user', [
            'campaign_id' => $campaign->getKey(),
            'user_id' => $student->getKey(),
        ]);
        $this->assertTrue($campaign->targetUsers()->whereKey($student->getKey())->exists());

        $service = app(HeregistrationService::class);

        $this->assertSame($campaign->getKey(), $service->pendingCampaignFor($student)?->getKey());
        $this->assertNull($service->pendingCampaignFor($untargetedStudent));

        HeregistrationSubmission::query()->create([
            'campaign_id' => $campaign->getKey(),
            'user_id' => $student->getKey(),
            'submitted_at' => now(),
        ]);

        $this->assertNull($service->pendingCampaignFor($student->fresh()));
    }

    public function test_campaign_target_toggle_explains_all_students_and_selected_students_modes(): void
    {
        Role::query()->firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole('Admin');

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateHeregistrationCampaign::class)
            ->assertSee('Sasaran untuk seluruh Peserta Didik')
            ->assertSee('Aktif: semua Peserta Didik aktif menjadi sasaran. Nonaktif: pilih akun Peserta Didik tertentu.');

        Livewire::test(ListHeregistrationCampaigns::class)
            ->assertSee('Buat Jadwal Heregistrasi');
    }

    public function test_expired_campaign_deactivates_only_targeted_students_who_did_not_submit(): void
    {
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value, 'is_active' => true]);
        $submittedStudent = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value, 'is_active' => true]);
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value, 'is_active' => true]);
        $campaign = $this->createCampaign(deadline: now()->subMinute());
        $campaign->targetUsers()->attach([$student->getKey(), $submittedStudent->getKey(), $pembina->getKey()]);

        HeregistrationSubmission::query()->create([
            'campaign_id' => $campaign->getKey(),
            'user_id' => $submittedStudent->getKey(),
            'submitted_at' => now()->subMinutes(5),
        ]);

        $this->assertSame(1, app(HeregistrationService::class)->deactivateOverdueUsers());
        $this->assertFalse($student->fresh()->is_active);
        $this->assertTrue($submittedStudent->fresh()->is_active);
        $this->assertTrue($pembina->fresh()->is_active);
    }

    public function test_targeted_student_is_redirected_to_heregistration_until_submission(): void
    {
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $student->assignRole('User');
        $campaign = $this->createCampaign();
        $campaign->targetUsers()->attach($student->getKey());

        $this->actingAs($student)
            ->get('/user')
            ->assertRedirect('/user/heregistrasi');

        $this->get('/user/heregistrasi')
            ->assertOk()
            ->assertSee('Heregistrasi Wajib');
    }

    public function test_overdue_student_is_deactivated_and_logged_out_on_the_next_panel_request(): void
    {
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $student->assignRole('User');
        $campaign = $this->createCampaign(deadline: now()->subMinute());
        $campaign->targetUsers()->attach($student->getKey());

        $this->actingAs($student)
            ->get('/user')
            ->assertRedirect(route('login'));

        $this->assertFalse($student->fresh()->is_active);
        $this->assertGuest();
    }

    public function test_student_can_submit_all_required_profile_sections_for_an_open_campaign(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/20153' => Http::response(['data' => []]),
        ]);

        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
            'avatar_path' => 'foto_profil/student.jpg',
        ]);
        $student->assignRole('User');
        $campaign = $this->createCampaign();
        $campaign->targetUsers()->attach($student->getKey());
        $this->actingAs($student);

        Livewire::test(HeregistrationPage::class)
            ->fillForm([
                'data' => [
                    'birth_place' => 'Medan',
                    'birth_date' => '2002-05-10',
                    'gender' => 'Laki-laki',
                    'religion' => 'Islam',
                    'blood_type' => 'O',
                    'hobby' => 'Membaca',
                    'siblings_count' => 2,
                    'phone' => '081234567890',
                    'whatsapp_number' => '081234567891',
                    'marital_status' => 'Belum Kawin',
                    'job' => 'Mahasiswa',
                    'workplace' => 'Universitas Sumatera Utara',
                    'domisili_country' => 'Indonesia',
                    'domisili_province' => 'Sumatera Utara',
                    'domisili_city' => 'Medan',
                    'domisili_district' => 'Medan Baru',
                    'domisili_village' => 'Merdeka',
                    'domisili_rt' => '001',
                    'domisili_rw' => '002',
                    'domisili_postal_code' => '20153',
                    'domisili_street' => 'Jalan Suka Baru',
                    'asal_country' => 'Indonesia',
                    'asal_province' => 'Sumatera Utara',
                    'asal_city' => 'Medan',
                    'asal_district' => 'Medan Baru',
                    'asal_village' => 'Merdeka',
                    'asal_rt' => '001',
                    'asal_rw' => '002',
                    'asal_postal_code' => '20153',
                    'asal_street' => 'Jalan Suka Baru',
                    'education_status' => 'Mahasiswa',
                    'education_sarjana' => [
                        [
                            'nim' => '251402044',
                            'kampus' => 'Universitas Sumatera Utara',
                            'fakultas' => 'Ilmu Sosial dan Ilmu Politik',
                            'program_studi' => 'Sosiologi',
                        ],
                    ],
                    'father_name' => 'Nama Ayah',
                    'father_status' => 'Hidup',
                    'father_address' => 'Alamat Ayah',
                    'father_phone' => '081111111111',
                    'mother_name' => 'Nama Ibu',
                    'mother_status' => 'Hidup',
                    'mother_address' => 'Alamat Ibu',
                    'mother_phone' => '082222222222',
                    'satuan' => 'Racana Soetan Koemala Pontas',
                    'jabatan' => 'Anggota',
                    'nta' => '08-137-001',
                    'tahun_masuk_pramuka_usu' => 2020,
                    'nama_omantaru' => 'Omantaru 2020',
                    'golongan' => 'Penegak',
                    'tingkatan' => 'Penegak Bantara',
                ],
            ], 'form')
            ->call('submitHeregistration')
            ->assertHasNoFormErrors(form: 'form');

        $this->assertDatabaseHas('heregistration_submissions', [
            'campaign_id' => $campaign->getKey(),
            'user_id' => $student->getKey(),
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $student->getKey(),
            'phone' => '081234567890',
            'nta' => '08-137-001',
            'workplace' => 'Universitas Sumatera Utara',
        ]);
        $this->assertDatabaseHas('user_educations', [
            'user_id' => $student->getKey(),
            'education_level' => 'Sarjana',
            'nim' => '251402044',
            'program_studi' => 'Sosiologi',
        ]);
        $this->assertDatabaseHas('user_addresses', [
            'user_id' => $student->getKey(),
            'address_type' => 'residence',
            'city' => 'Medan',
        ]);
        $this->assertDatabaseHas('user_guardians', [
            'user_id' => $student->getKey(),
            'guardian_type' => 'father',
            'name' => 'Nama Ayah',
        ]);
    }

    private function createCampaign(?DateTimeInterface $deadline = null): HeregistrationCampaign
    {
        return HeregistrationCampaign::query()->create([
            'name' => 'Heregistrasi 2026',
            'opens_at' => now()->subHour(),
            'deadline_at' => $deadline ?? now()->addHour(),
        ]);
    }
}

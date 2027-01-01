<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\GoogleForms\Pages\CreateGoogleForm;
use App\Filament\Admin\Resources\GoogleForms\Pages\EditGoogleForm;
use App\Filament\Admin\Resources\GoogleForms\Pages\ListGoogleForms;
use App\Models\GoogleForm;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use App\Rules\GoogleFormsUrl;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GoogleFormsFeatureTest extends TestCase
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

    public function test_admin_can_create_update_list_and_delete_a_google_form(): void
    {
        Notification::fake();
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);

        Livewire::test(CreateGoogleForm::class)
            ->fillForm([
                'name' => 'Pendaftaran Kemah Bakti',
                'description' => 'Form pendaftaran peserta kemah bakti.',
                'google_forms_url' => 'https://docs.google.com/forms/d/e/exampleForm123/viewform',
                'starts_at' => now('Asia/Jakarta')->addDay()->format('Y-m-d H:i:s'),
                'ends_at' => now('Asia/Jakarta')->addDays(7)->format('Y-m-d H:i:s'),
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertSentTo($pembina, AdminContentCreated::class);

        $googleForm = GoogleForm::query()->where('name', 'Pendaftaran Kemah Bakti')->firstOrFail();
        $this->assertSame('https://docs.google.com/forms/d/e/exampleForm123/viewform', $googleForm->google_forms_url);

        Livewire::test(EditGoogleForm::class, ['record' => $googleForm->getRouteKey()])
            ->fillForm(['name' => 'Pendaftaran Kemah Bakti 2027'])
            ->call('save')
            ->assertHasNoFormErrors();

        $googleForm->refresh();
        $this->assertSame('Pendaftaran Kemah Bakti 2027', $googleForm->name);

        Livewire::test(ListGoogleForms::class)
            ->assertCanSeeTableRecords([$googleForm])
            ->assertSee('Pendaftaran Kemah Bakti 2027')
            ->callAction(TestAction::make('delete')->table($googleForm));

        $this->assertDatabaseMissing('google_forms', ['id' => $googleForm->id]);
    }

    public function test_google_forms_url_rejects_a_non_google_destination_in_admin_form(): void
    {
        Livewire::test(CreateGoogleForm::class)
            ->fillForm([
                'name' => 'Tautan bukan Google Forms',
                'description' => '',
                'google_forms_url' => 'https://docs.google.com.evil.test/forms/d/e/example/viewform',
                'starts_at' => now('Asia/Jakarta')->addDay()->format('Y-m-d H:i:s'),
                'ends_at' => now('Asia/Jakarta')->addDays(2)->format('Y-m-d H:i:s'),
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['google_forms_url']);

        $this->assertDatabaseCount('google_forms', 0);
    }

    public function test_google_forms_url_rule_accepts_official_forms_links_only(): void
    {
        foreach ([
            'https://docs.google.com/forms/d/e/exampleForm123/viewform',
            'https://forms.gle/exampleShortId',
        ] as $url) {
            $validator = Validator::make(['url' => $url], ['url' => [new GoogleFormsUrl]]);
            $this->assertTrue($validator->passes(), $url);
        }

        foreach ([
            'https://docs.google.com.evil.test/forms/d/e/example/viewform',
            'http://docs.google.com/forms/d/e/example/viewform',
            'https://docs.google.com/forms/d/example/edit',
            'javascript:alert(1)',
        ] as $url) {
            $validator = Validator::make(['url' => $url], ['url' => [new GoogleFormsUrl]]);
            $this->assertFalse($validator->passes(), $url);
        }
    }

    public function test_public_forms_page_only_shows_enabled_forms_within_their_jakarta_period(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 31)->setTime(12, 0));

        $startsNow = GoogleForm::factory()->create([
            'name' => 'Mulai tepat waktu',
            'description' => '<script>alert(1)</script>',
            'starts_at' => now('Asia/Jakarta'),
            'ends_at' => now('Asia/Jakarta')->addHour(),
        ]);
        GoogleForm::factory()->create([
            'name' => 'Berakhir tepat waktu',
            'starts_at' => now('Asia/Jakarta')->subHour(),
            'ends_at' => now('Asia/Jakarta'),
        ]);
        GoogleForm::factory()->create([
            'name' => 'Belum dimulai',
            'starts_at' => now('Asia/Jakarta')->addMinute(),
            'ends_at' => now('Asia/Jakarta')->addDay(),
        ]);
        GoogleForm::factory()->create([
            'name' => 'Sudah berakhir',
            'starts_at' => now('Asia/Jakarta')->subDay(),
            'ends_at' => now('Asia/Jakarta')->subMinute(),
        ]);
        GoogleForm::factory()->create([
            'name' => 'Dinonaktifkan manual',
            'is_active' => false,
        ]);

        $response = $this->get(route('forms.index'));

        $response->assertOk()
            ->assertSee($startsNow->name)
            ->assertDontSee('Berakhir tepat waktu')
            ->assertDontSee('Belum dimulai')
            ->assertDontSee('Sudah berakhir')
            ->assertDontSee('Dinonaktifkan manual')
            ->assertDontSee('Daftar formulir yang sedang dibuka untuk anggota dan masyarakat.')
            ->assertSee('Waktu Forms')
            ->assertDontSee('Periode pendaftaran')
            ->assertSee('Buka Forms')
            ->assertSee('href="'.route('forms.index').'"', false)
            ->assertSee('href="'.route('forms.show', $startsNow).'"', false)
            ->assertDontSee('href="'.$startsNow->google_forms_url.'"', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_available_google_form_opens_embedded_on_the_pramuka_site(): void
    {
        $googleForm = GoogleForm::factory()->create([
            'name' => 'Pendaftaran Peserta',
            'google_forms_url' => 'https://docs.google.com/forms/d/e/exampleForm123/viewform?usp=sf_link',
            'starts_at' => now('Asia/Jakarta')->subDay(),
            'ends_at' => now('Asia/Jakarta')->addDay(),
        ]);

        $this->get(route('forms.show', $googleForm))
            ->assertOk()
            ->assertSee('Pendaftaran Peserta')
            ->assertSee('<iframe', false)
            ->assertSee('title="Google Forms: Pendaftaran Peserta"', false)
            ->assertSee('src="https://docs.google.com/forms/d/e/exampleForm123/viewform?usp=sf_link&amp;embedded=true"', false)
            ->assertSee('Buka Form di Google Forms')
            ->assertSee('class="mt-8 rounded-3xl border border-[#5D4037]/10 bg-[#F5F5DC]/50 p-5 sm:p-6 md:hidden"', false)
            ->assertSee('href="https://docs.google.com/forms/d/e/exampleForm123/viewform?usp=sf_link"', false)
            ->assertSee('Kembali ke Forms');
    }

    public function test_unavailable_google_form_cannot_be_opened_directly(): void
    {
        $expiredForm = GoogleForm::factory()->create([
            'starts_at' => now('Asia/Jakarta')->subDays(2),
            'ends_at' => now('Asia/Jakarta')->subDay(),
        ]);

        $this->get(route('forms.show', $expiredForm))
            ->assertNotFound();
    }

    public function test_expired_forms_are_deactivated_by_the_scheduled_command(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 31)->setTime(12, 0));

        $expiredForm = GoogleForm::factory()->create([
            'starts_at' => now('Asia/Jakarta')->subDay(),
            'ends_at' => now('Asia/Jakarta')->subSecond(),
            'is_active' => true,
        ]);
        $openForm = GoogleForm::factory()->create([
            'starts_at' => now('Asia/Jakarta')->subDay(),
            'ends_at' => now('Asia/Jakarta')->addHour(),
            'is_active' => true,
        ]);

        $this->artisan('forms:deactivate-expired')
            ->expectsOutput('1 formulir kedaluwarsa dinonaktifkan.')
            ->assertExitCode(0);

        $this->assertDatabaseHas('google_forms', [
            'id' => $expiredForm->getKey(),
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('google_forms', [
            'id' => $openForm->getKey(),
            'is_active' => true,
        ]);
    }

    public function test_public_forms_page_shows_an_informative_empty_state(): void
    {
        $this->get(route('forms.index'))
            ->assertOk()
            ->assertSee('Belum ada formulir yang tersedia saat ini.');
    }

    public function test_only_administrators_are_authorized_to_manage_google_forms(): void
    {
        $googleForm = GoogleForm::factory()->create();
        $userRole = Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);
        $user = User::factory()->create();
        $user->assignRole($userRole);

        foreach (['viewAny', 'create'] as $ability) {
            $this->assertFalse(Gate::forUser($user)->allows($ability, GoogleForm::class));
        }

        foreach (['view', 'update', 'delete'] as $ability) {
            $this->assertFalse(Gate::forUser($user)->allows($ability, $googleForm));
        }

        $this->actingAs($user)
            ->get('/admin/google-forms')
            ->assertForbidden();
    }
}

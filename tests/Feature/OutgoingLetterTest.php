<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\OutgoingLetterResource\Pages\CreateOutgoingLetter;
use App\Filament\Admin\Resources\OutgoingLetterResource\Pages\EditOutgoingLetter;
use App\Filament\Admin\Resources\OutgoingLetterResource\Pages\ListOutgoingLetters;
use App\Filament\User\Pages\OutgoingLettersPage;
use App\Models\OutgoingLetter;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OutgoingLetterTest extends TestCase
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

    public function test_admin_can_create_and_edit_outgoing_letter_data_and_type(): void
    {
        Notification::fake();
        Storage::fake('local');

        Livewire::test(CreateOutgoingLetter::class)
            ->fillForm([
                'issued_at' => '2026-12-15',
                'letter_type' => 'surat_dinas',
                'number' => 'SD/001/2026',
                'classification' => 'Penting',
                'attachment' => '1 berkas',
                'subject' => 'Perihal surat dinas',
                'destination' => 'Kwartir Cabang',
                'notes' => 'Keterangan surat',
                'file_path' => UploadedFile::fake()->create('surat-dinas.pdf', 100, 'application/pdf'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $letter = OutgoingLetter::query()->where('number', 'SD/001/2026')->firstOrFail();
        $originalPath = $letter->file_path;

        $this->assertSame('perihal surat dinas', strtolower($letter->subject));
        Storage::disk('local')->assertExists($originalPath);
        Notification::assertNothingSent();

        Livewire::test(EditOutgoingLetter::class, ['record' => $letter->getRouteKey()])
            ->fillForm([
                'letter_type' => 'surat_keputusan',
                'number' => 'SK/001/2026',
                'about' => 'Pengangkatan Pengurus',
                'file_path' => [UploadedFile::fake()->create('surat-keputusan.pdf', 100, 'application/pdf')],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $letter->refresh();

        $this->assertSame('surat_keputusan', $letter->letter_type);
        $this->assertSame('Pengangkatan Pengurus', $letter->about);
        $this->assertNull($letter->classification);
        $this->assertNull($letter->attachment);
        $this->assertNull($letter->subject);
        $this->assertNull($letter->destination);
        $this->assertNotSame($originalPath, $letter->file_path);
        Storage::disk('local')->assertExists($letter->file_path);
    }

    public function test_new_outgoing_letters_notify_active_students_and_pembina(): void
    {
        Notification::fake();
        Storage::fake('local');

        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $pesertaDidik = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $specificRecipient = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);
        $unselectedRecipient = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);

        $letter = $this->createLetter('SD/002/2026', 'none');

        Notification::assertSentTo($pembina, AdminContentCreated::class);
        Notification::assertSentTo($pesertaDidik, AdminContentCreated::class);
        Notification::assertNotSentTo($specificRecipient, AdminContentCreated::class);
        Notification::assertNotSentTo($unselectedRecipient, AdminContentCreated::class);

        $this->assertSame('all', $letter->notification_audience);
        $this->assertFalse($letter->isAccessibleBy($specificRecipient));
        $this->assertTrue($letter->isAccessibleBy($pesertaDidik));

        Storage::disk('local')->put($letter->file_path, 'private outgoing letter');

        $this->actingAs($pesertaDidik)
            ->get(route('surat-keluar.file', $letter))
            ->assertOk()
            ->assertDownload(basename($letter->file_path));

        $this->actingAs($unselectedRecipient)
            ->get(route('surat-keluar.file', $letter))
            ->assertForbidden();
    }

    public function test_admin_can_notify_all_active_users(): void
    {
        Notification::fake();
        Storage::fake('local');

        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $pesertaDidik = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $purna = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);
        $inactiveUser = User::factory()->create([
            'is_active' => false,
        ]);

        $this->createLetter('SD/005/2026', 'all');

        Notification::assertSentTo($pembina, AdminContentCreated::class);
        Notification::assertSentTo($pesertaDidik, AdminContentCreated::class);
        Notification::assertNotSentTo($purna, AdminContentCreated::class);
        Notification::assertNotSentTo($inactiveUser, AdminContentCreated::class);
    }

    public function test_user_panel_shows_only_outgoing_letters_for_the_current_user(): void
    {
        $user = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $otherUser = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);

        $allUsersLetter = $this->createStoredLetter('SD/006/2026', 'all');
        $pembinaLetter = $this->createStoredLetter('SD/007/2026', 'pembina');
        $selectedUserLetter = $this->createStoredLetter('SD/008/2026', 'specific', [$user->getKey()]);
        $otherUserLetter = $this->createStoredLetter('SD/009/2026', 'specific', [$otherUser->getKey()]);
        $pesertaDidikLetter = $this->createStoredLetter('SD/010/2026', 'peserta_didik');
        $inactiveUserLetter = $this->createStoredLetter('SD/011/2026', 'all');

        $userRole = Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);
        $user->assignRole($userRole);
        $inactiveUser = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => false,
        ]);

        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('user'));

        $this->get('/user/surat-keluar')
            ->assertOk()
            ->assertSee('Surat Keluar');

        Livewire::test(OutgoingLettersPage::class)
            ->assertCanSeeTableRecords([$allUsersLetter, $pembinaLetter, $selectedUserLetter])
            ->assertCanNotSeeTableRecords([$otherUserLetter, $pesertaDidikLetter]);

        $this->assertFalse(
            OutgoingLetter::query()
                ->accessibleBy($inactiveUser)
                ->whereKey($inactiveUserLetter->getKey())
                ->exists(),
        );
    }

    public function test_admin_and_user_can_filter_outgoing_letters_by_year(): void
    {
        $letter2025 = $this->createStoredLetter('SD/2025/001', 'all', [], '2025-12-15');
        $letter2026 = $this->createStoredLetter('SD/2026/001', 'all', [], '2026-12-15');

        Livewire::test(ListOutgoingLetters::class)
            ->assertSee('id="year-filter"', false)
            ->assertCanSeeTableRecords([$letter2025, $letter2026])
            ->set('year', 2025)
            ->assertCanSeeTableRecords([$letter2025])
            ->assertCanNotSeeTableRecords([$letter2026]);

        $userRole = Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);
        $user = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $user->assignRole($userRole);

        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('user'));

        Livewire::test(OutgoingLettersPage::class)
            ->assertSee('id="year-filter"', false)
            ->assertCanSeeTableRecords([$letter2025, $letter2026])
            ->set('year', 2025)
            ->assertCanSeeTableRecords([$letter2025])
            ->assertCanNotSeeTableRecords([$letter2026]);
    }

    public function test_year_filter_starts_at_2027_and_adds_each_new_year_automatically(): void
    {
        $this->travelTo(now()->setDate(2027, 1, 1)->startOfDay());

        Livewire::test(ListOutgoingLetters::class)
            ->assertSee('value="2027"', false)
            ->assertDontSee('value="2026"', false)
            ->assertDontSee('value="2028"', false);

        $this->travelTo(now()->setDate(2028, 1, 1)->startOfDay());

        Livewire::test(ListOutgoingLetters::class)
            ->assertSee('value="2027"', false)
            ->assertSee('value="2028"', false)
            ->assertDontSee('value="2026"', false);
    }

    public function test_authenticated_public_navigation_does_not_show_letter_links(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Surat Masuk')
            ->assertDontSee('Surat Keluar')
            ->assertDontSee(route('surat-masuk'), false)
            ->assertDontSee(url('/admin/outgoing-letters'), false);
    }

    /**
     * @param  array<int, string>  $recipientIds
     */
    private function createLetter(string $number, string $audience, array $recipientIds = []): OutgoingLetter
    {
        $form = [
            'issued_at' => '2026-12-15',
            'letter_type' => 'surat_dinas',
            'number' => $number,
            'classification' => 'Penting',
            'attachment' => '1 berkas',
            'subject' => 'Pemberitahuan',
            'destination' => 'Anggota',
            'notes' => 'Informasi surat',
            'file_path' => UploadedFile::fake()->create('surat-keluar.pdf', 100, 'application/pdf'),
            'notification_audience' => $audience,
        ];

        if ($audience === 'specific') {
            $form['notification_user_ids'] = $recipientIds;
        }

        Livewire::test(CreateOutgoingLetter::class)
            ->fillForm($form)
            ->call('create')
            ->assertHasNoFormErrors();

        return OutgoingLetter::query()->where('number', $number)->firstOrFail();
    }

    /**
     * @param  array<int, int|string>  $recipientIds
     */
    private function createStoredLetter(
        string $number,
        string $audience,
        array $recipientIds = [],
        string $issuedAt = '2026-12-15',
    ): OutgoingLetter {
        return OutgoingLetter::create([
            'issued_at' => $issuedAt,
            'letter_type' => 'surat_dinas',
            'number' => $number,
            'classification' => 'Penting',
            'attachment' => '1 berkas',
            'subject' => 'Pemberitahuan',
            'destination' => 'Anggota',
            'notes' => 'Informasi surat',
            'file_path' => 'surat_keluar/'.str_replace('/', '-', $number).'.pdf',
            'notification_audience' => $audience,
            'notification_user_ids' => $audience === 'specific' ? $recipientIds : null,
        ]);
    }
}

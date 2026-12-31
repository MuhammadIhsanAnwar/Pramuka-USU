<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\OutgoingLetterResource\Pages\CreateOutgoingLetter;
use App\Filament\Admin\Resources\OutgoingLetterResource\Pages\EditOutgoingLetter;
use App\Models\OutgoingLetter;
use App\Models\User;
use App\Notifications\OutgoingLetterAdded;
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
                'notification_audience' => 'none',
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

    public function test_admin_can_notify_specific_user_groups_or_selected_users(): void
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

        $this->createLetter('SD/002/2026', 'pembina');
        $this->createLetter('SD/003/2026', 'peserta_didik');
        $specificLetter = $this->createLetter('SD/004/2026', 'specific', [$specificRecipient->getKey()]);

        Notification::assertSentTo($pembina, OutgoingLetterAdded::class);
        Notification::assertSentTo($pesertaDidik, OutgoingLetterAdded::class);
        Notification::assertSentTo($specificRecipient, OutgoingLetterAdded::class);
        Notification::assertNotSentTo($unselectedRecipient, OutgoingLetterAdded::class);

        $this->assertTrue($specificRecipient->is_active);
        $this->assertContains((string) $specificRecipient->getKey(), array_map('strval', $specificLetter->notification_user_ids));
        $this->assertTrue($specificLetter->isAccessibleBy($specificRecipient));

        Storage::disk('local')->put($specificLetter->file_path, 'private outgoing letter');

        $this->actingAs($specificRecipient)
            ->get(route('surat-keluar.file', $specificLetter))
            ->assertOk()
            ->assertDownload(basename($specificLetter->file_path));

        $this->actingAs($unselectedRecipient)
            ->get(route('surat-keluar.file', $specificLetter))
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

        Notification::assertSentTo($pembina, OutgoingLetterAdded::class);
        Notification::assertSentTo($pesertaDidik, OutgoingLetterAdded::class);
        Notification::assertSentTo($purna, OutgoingLetterAdded::class);
        Notification::assertNotSentTo($inactiveUser, OutgoingLetterAdded::class);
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
}

<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\IncomingLetterResource\Pages\CreateIncomingLetter;
use App\Models\IncomingLetter;
use App\Models\User;
use App\Notifications\IncomingLetterAdded;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class IncomingLetterTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_incoming_letters_and_file_downloads(): void
    {
        $letter = IncomingLetter::create([
            'letter_date' => '2026-07-15',
            'received_date' => '2026-07-16',
            'sender' => 'Kwartir Daerah Sumatera Utara',
            'letter_number' => 'SM/001/2026',
            'classification' => 'Penting',
            'attachment' => '1 lembar',
            'subject' => 'Rapat Koordinasi',
            'follow_up' => 'Diteruskan kepada pengurus',
            'file_path' => 'surat_masuk/sample.pdf',
        ]);

        $this->get(route('surat-masuk'))
            ->assertRedirect(route('login'));
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('surat-masuk'));
        $this->get(route('surat-masuk.file', $letter))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_letter_details_and_download_private_file(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('surat_masuk/sample.pdf', 'private letter contents');

        $letter = IncomingLetter::create([
            'letter_date' => '2026-07-15',
            'received_date' => '2026-07-16',
            'sender' => 'Kwartir Daerah Sumatera Utara',
            'letter_number' => 'SM/001/2026',
            'classification' => 'Penting',
            'attachment' => '1 lembar',
            'subject' => 'Rapat Koordinasi',
            'follow_up' => 'Diteruskan kepada pengurus',
            'file_path' => 'surat_masuk/sample.pdf',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('surat-masuk'))
            ->assertOk()
            ->assertSee('Tanggal Diterima')
            ->assertSee('Diteruskan kepada pengurus')
            ->assertSee(route('surat-masuk.file', $letter));

        $this->get(route('surat-masuk.file', $letter))
            ->assertOk()
            ->assertDownload('sample.pdf');
    }

    public function test_creating_letter_stores_file_privately_and_notifies_active_pembina_and_peserta_didik(): void
    {
        Notification::fake();
        Storage::fake('local');

        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole(RoleName::Admin->value);
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
        ]);
        $pesertaDidik = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
        ]);
        $purna = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
        ]);
        $inactivePembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => false,
        ]);

        Livewire::test(CreateIncomingLetter::class)
            ->fillForm([
                'letter_date' => '2026-07-15',
                'received_date' => '2026-07-16',
                'sender' => 'Kwartir Daerah Sumatera Utara',
                'letter_number' => 'SM/001/2026',
                'classification' => 'Penting',
                'attachment' => '1 lembar',
                'subject' => 'Rapat Koordinasi',
                'follow_up' => 'Diteruskan kepada pengurus',
                'file_path' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $letter = IncomingLetter::query()->where('letter_number', 'SM/001/2026')->firstOrFail();

        $this->assertTrue(Storage::disk('local')->exists($letter->file_path));
        Notification::assertSentTo($pembina, IncomingLetterAdded::class);
        Notification::assertSentTo($pesertaDidik, IncomingLetterAdded::class);
        Notification::assertNotSentTo($purna, IncomingLetterAdded::class);
        Notification::assertNotSentTo($inactivePembina, IncomingLetterAdded::class);
    }
}

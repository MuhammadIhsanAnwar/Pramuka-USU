<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\ArchiveLinkResource\Pages\CreateArchiveLink;
use App\Filament\Admin\Resources\ArchiveLinkResource\Pages\ListArchiveLinks;
use App\Models\ArchiveLink;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArchiveLinkResourceTest extends TestCase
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

    public function test_admin_can_create_and_list_an_archive_link(): void
    {
        Notification::fake();
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);

        Livewire::test(CreateArchiveLink::class)
            ->fillForm([
                'title' => 'Dokumentasi Kegiatan',
                'url' => 'https://drive.google.com/drive/folders/example',
                'description' => 'Arsip foto dan laporan kegiatan.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertSentTo($pembina, AdminContentCreated::class);

        $archive = ArchiveLink::query()->where('title', 'Dokumentasi Kegiatan')->firstOrFail();

        $this->assertSame('https://drive.google.com/drive/folders/example', $archive->url);
        $this->assertSame('Arsip foto dan laporan kegiatan.', $archive->description);

        Livewire::test(ListArchiveLinks::class)
            ->assertCanSeeTableRecords([$archive])
            ->assertSee('Dokumentasi Kegiatan')
            ->assertSee('drive.google.com');

        $this->get(route('archive.index'))
            ->assertOk()
            ->assertSee('Dokumentasi Kegiatan')
            ->assertSee('https://drive.google.com/drive/folders/example', false)
            ->assertSee('Arsip foto dan laporan kegiatan.');
    }

    public function test_archive_link_requires_a_http_or_https_url(): void
    {
        Livewire::test(CreateArchiveLink::class)
            ->fillForm([
                'title' => 'Tautan Tidak Valid',
                'url' => 'javascript:alert(1)',
                'description' => '',
            ])
            ->call('create')
            ->assertHasFormErrors(['url']);

        $this->assertDatabaseCount('archive_links', 0);
    }
}

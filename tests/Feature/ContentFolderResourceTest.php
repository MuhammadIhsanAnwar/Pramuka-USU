<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\ArchiveFolderResource\Pages\CreateArchiveFolder;
use App\Filament\Admin\Resources\ArchiveFolderResource\Pages\EditArchiveFolder;
use App\Filament\Admin\Resources\GalleryFolderResource\Pages\ListGalleryFolders;
use App\Filament\Admin\Resources\GalleryResource\Pages\CreateGallery;
use App\Models\ArchiveFolder;
use App\Models\Gallery;
use App\Models\GalleryFolder;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ContentFolderResourceTest extends TestCase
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

    public function test_admin_can_create_an_archive_folder_with_multiple_files(): void
    {
        Notification::fake();
        Storage::fake('public_storage');
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);

        Livewire::test(CreateArchiveFolder::class)
            ->fillForm([
                'name' => 'Laporan Kegiatan',
                'description' => 'Dokumen kegiatan pramuka.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertSentTo($pembina, AdminContentCreated::class);

        $folder = ArchiveFolder::query()->where('name', 'Laporan Kegiatan')->firstOrFail();

        Livewire::test(EditArchiveFolder::class, ['record' => $folder->getRouteKey()])
            ->fillForm([
                'files' => [
                    UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf'),
                    UploadedFile::fake()->image('dokumentasi.png'),
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $folder->refresh();

        $this->assertCount(2, $folder->files);

        foreach ($folder->files as $path) {
            $this->assertStringStartsWith('arsip/laporan-kegiatan/', $path);
            Storage::disk('public_storage')->assertExists($path);
        }
    }

    public function test_admin_can_upload_multiple_photos_directly_into_a_gallery_folder(): void
    {
        Notification::fake();
        Storage::fake('public_storage');
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);

        $folder = GalleryFolder::query()->create([
            'name' => 'Perkemahan',
            'description' => 'Dokumentasi perkemahan.',
        ]);

        Livewire::test(ListGalleryFolders::class)
            ->callAction(TestAction::make('uploadImages')->table($folder), [
                'images' => [
                    UploadedFile::fake()->image('api-unggul-1.jpg'),
                    UploadedFile::fake()->image('api-unggul-2.jpg'),
                ],
                'description' => 'Foto kegiatan api unggun.',
            ])
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertSentTo($pembina, AdminContentCreated::class);

        $images = Gallery::query()->where('gallery_folder_id', $folder->id)->get();

        $this->assertCount(2, $images);

        foreach ($images as $image) {
            $this->assertSame('Perkemahan', $image->album);
            $this->assertSame('Foto kegiatan api unggun.', $image->description);
            $this->assertStringStartsWith('galeri/perkemahan/', $image->image_path);
            Storage::disk('public_storage')->assertExists($image->image_path);
        }

        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('Perkemahan 1')
            ->assertSee($images->first()->image_url, false);

        $folder->update(['name' => 'Kemah Pramuka']);

        $this->get(route('gallery.show', $images->first()))
            ->assertOk()
            ->assertSee('Kemah Pramuka')
            ->assertSee($images->first()->title);
    }

    public function test_admin_can_upload_a_gallery_resource_photo_into_its_named_folder(): void
    {
        Notification::fake();
        Storage::fake('public_storage');
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);
        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);

        Livewire::test(CreateGallery::class)
            ->fillForm([
                'title' => 'Api Unggun',
                'album' => 'Kemah Bersama',
                'image_path' => UploadedFile::fake()->image('api-unggul.jpg'),
                'description' => 'Dokumentasi kegiatan.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertSentTo($pembina, AdminContentCreated::class);

        $image = Gallery::query()->where('title', 'Api Unggun')->firstOrFail();

        $this->assertStringStartsWith('galeri/kemah-bersama/', $image->image_path);
        Storage::disk('public_storage')->assertExists($image->image_path);
    }
}

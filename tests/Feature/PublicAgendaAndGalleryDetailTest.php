<?php

namespace Tests\Feature;

use App\Models\EventAgenda;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicAgendaAndGalleryDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_agenda_detail_page_renders(): void
    {
        $agenda = EventAgenda::query()->create([
            'name' => 'Kemah Pramuka',
            'slug' => 'kemah-pramuka',
            'location' => 'Lapangan',
            'description' => 'Kemah gabungan anggota.',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $response = $this->get(route('agenda.show', $agenda));

        $response->assertOk();
        $response->assertSee('Kemah Pramuka', false);
        $response->assertSee('Lapangan', false);
    }

    public function test_gallery_detail_page_renders(): void
    {
        $gallery = Gallery::query()->create([
            'title' => 'Dokumentasi Kebersamaan',
            'album' => 'Kegiatan',
            'image_path' => 'photos/sample.jpg',
            'description' => 'Foto kegiatan bersama.',
        ]);

        $response = $this->get(route('gallery.show', $gallery));

        $response->assertOk();
        $response->assertSee('Dokumentasi Kebersamaan', false);
        $response->assertSee('Kegiatan', false);
    }

    public function test_gallery_image_can_be_downloaded_from_its_detail_page(): void
    {
        Storage::fake('public_storage');
        UploadedFile::fake()
            ->image('kegiatan.jpg')
            ->storeAs('galeri/kegiatan', 'kegiatan.jpg', 'public_storage');

        $gallery = Gallery::query()->create([
            'title' => 'Foto Kegiatan',
            'image_path' => 'galeri/kegiatan/kegiatan.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('gallery.show', $gallery))
            ->assertOk()
            ->assertSee('Unduh Foto')
            ->assertSee(route('gallery.download', $gallery), false);

        $this->get(route('gallery.download', $gallery))
            ->assertOk()
            ->assertDownload('kegiatan.jpg');
    }

    public function test_legacy_gallery_image_can_still_be_downloaded_from_the_public_disk(): void
    {
        Storage::fake('public_storage');
        Storage::fake('public');
        UploadedFile::fake()
            ->image('kegiatan.jpg')
            ->storeAs('galeri/kegiatan', 'kegiatan.jpg', 'public');

        $gallery = Gallery::query()->create([
            'title' => 'Foto Kegiatan',
            'image_path' => 'galeri/kegiatan/kegiatan.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('gallery.download', $gallery))
            ->assertOk()
            ->assertDownload('kegiatan.jpg');
    }
}

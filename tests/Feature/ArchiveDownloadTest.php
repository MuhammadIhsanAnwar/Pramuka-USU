<?php

namespace Tests\Feature;

use App\Models\ArchiveFolder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArchiveDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_download_files_from_archive_folders(): void
    {
        Storage::fake('public_storage');
        Storage::disk('public_storage')->put('arsip/pedoman/pedoman.pdf', 'archive contents');

        $folder = ArchiveFolder::query()->create([
            'name' => 'Pedoman',
            'files' => ['arsip/pedoman/pedoman.pdf'],
        ]);

        $this->get(route('archive.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('archive.index'))
            ->assertOk()
            ->assertSee('Pedoman')
            ->assertSee('pedoman.pdf')
            ->assertDontSee('Unduh berkas arsip atau buka tautan dokumen yang tersedia.')
            ->assertSee(route('archive.download', [$folder, 0]), false);

        $this->get(route('archive.download', [$folder, 0]))
            ->assertOk()
            ->assertDownload('pedoman.pdf');
    }

    public function test_archive_download_returns_not_found_for_missing_file_index_or_file(): void
    {
        Storage::fake('public_storage');
        Storage::fake('public');

        $folder = ArchiveFolder::query()->create([
            'name' => 'Kosong',
            'files' => ['arsip/kosong/tidak-ada.pdf'],
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('archive.download', [$folder, 1]))
            ->assertNotFound();

        $this->get(route('archive.download', [$folder, 0]))
            ->assertNotFound();
    }

    public function test_archive_download_can_read_files_from_the_legacy_public_disk(): void
    {
        Storage::fake('public_storage');
        Storage::fake('public');
        Storage::disk('public')->put('arsip/pedoman.pdf', 'archive contents');

        $folder = ArchiveFolder::query()->create([
            'name' => 'Pedoman',
            'files' => ['arsip/pedoman.pdf'],
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('archive.download', [$folder, 0]))
            ->assertOk()
            ->assertDownload('pedoman.pdf');
    }

    public function test_deleting_an_archive_folder_removes_its_files_from_public_storage(): void
    {
        Storage::fake('public_storage');
        Storage::fake('public');
        Storage::disk('public_storage')->put('arsip/pedoman/pedoman.pdf', 'archive contents');
        Storage::disk('public')->put('arsip/pedoman-legacy.pdf', 'legacy archive contents');

        $folder = ArchiveFolder::query()->create([
            'name' => 'Pedoman',
            'files' => ['arsip/pedoman/pedoman.pdf', 'arsip/pedoman-legacy.pdf'],
        ]);

        $folder->delete();

        Storage::disk('public_storage')->assertMissing('arsip/pedoman/pedoman.pdf');
        Storage::disk('public')->assertMissing('arsip/pedoman-legacy.pdf');
    }
}

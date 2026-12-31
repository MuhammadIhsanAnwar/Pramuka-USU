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
        Storage::fake('public');
        Storage::disk('public')->put('arsip/pedoman.pdf', 'archive contents');

        $folder = ArchiveFolder::query()->create([
            'name' => 'Pedoman',
            'files' => ['arsip/pedoman.pdf'],
        ]);

        $this->get(route('archive.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('archive.index'))
            ->assertOk()
            ->assertSee('Pedoman')
            ->assertSee('pedoman.pdf')
            ->assertSee(route('archive.download', [$folder, 0]), false);

        $this->get(route('archive.download', [$folder, 0]))
            ->assertOk()
            ->assertDownload('pedoman.pdf');
    }

    public function test_archive_download_returns_not_found_for_missing_file_index_or_file(): void
    {
        Storage::fake('public');

        $folder = ArchiveFolder::query()->create([
            'name' => 'Kosong',
            'files' => ['arsip/tidak-ada.pdf'],
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('archive.download', [$folder, 1]))
            ->assertNotFound();

        $this->get(route('archive.download', [$folder, 0]))
            ->assertNotFound();
    }
}

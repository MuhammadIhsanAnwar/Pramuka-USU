<?php

namespace App\Http\Controllers;

use App\Models\ArchiveFolder;
use App\Models\ArchiveLink;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArchiveController extends Controller
{
    public function index(): View
    {
        return view('public.archive.index', [
            'folders' => ArchiveFolder::query()
                ->with('links')
                ->latest()
                ->get(),
            'unfiledLinks' => ArchiveLink::query()
                ->whereNull('archive_folder_id')
                ->latest()
                ->get(),
        ]);
    }

    public function download(ArchiveFolder $archiveFolder, int $fileIndex): StreamedResponse
    {
        $filePath = $archiveFolder->files[$fileIndex] ?? null;
        abort_unless(is_string($filePath) && filled($filePath), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public_storage');

        if (! $disk->exists($filePath)) {
            $disk = Storage::disk('public');
        }

        abort_unless($disk->exists($filePath), 404);

        return $disk->download($filePath, basename($filePath));
    }
}

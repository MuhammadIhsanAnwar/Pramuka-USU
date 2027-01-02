<?php

namespace App\Http\Controllers;

use App\Models\ArchiveFolder;
use App\Models\ArchiveLink;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArchiveController extends Controller
{
    public function index(): View
    {
        $this->ensureArchivePageIsEnabled();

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
        $this->ensureArchivePageIsEnabled();

        $filePath = $archiveFolder->files[$fileIndex] ?? null;
        abort_unless(is_string($filePath) && filled($filePath), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public_storage');

        if (! $disk->exists($filePath)) {
            $disk = Storage::disk('public');
        }

        abort_unless($disk->exists($filePath), 404);

        $downloadName = trim((string) ($archiveFolder->file_names[$filePath] ?? basename($filePath))) ?: basename($filePath);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);

        if ($extension !== '' && pathinfo($downloadName, PATHINFO_EXTENSION) === '') {
            $downloadName .= '.'.$extension;
        }

        return $disk->download($filePath, $downloadName);
    }

    private function ensureArchivePageIsEnabled(): void
    {
        $value = SiteSetting::query()
            ->where('setting_key', 'archive_page_enabled')
            ->first()?->value;

        if (is_array($value)) {
            $value = $value[0] ?? true;
        }

        abort_unless(filter_var($value ?? true, FILTER_VALIDATE_BOOLEAN), 404);
    }
}

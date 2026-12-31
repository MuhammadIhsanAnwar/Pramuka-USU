<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GalleryDownloadController extends Controller
{
    public function __invoke(Gallery $gallery): StreamedResponse
    {
        abort_if(blank($gallery->image_path), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public_storage');

        if (! $disk->exists($gallery->image_path)) {
            $disk = Storage::disk('public');
        }

        abort_unless($disk->exists($gallery->image_path), 404);

        return $disk->download($gallery->image_path, basename($gallery->image_path));
    }
}

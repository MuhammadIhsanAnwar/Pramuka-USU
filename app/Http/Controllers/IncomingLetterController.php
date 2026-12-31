<?php

namespace App\Http\Controllers;

use App\Models\IncomingLetter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IncomingLetterController extends Controller
{
    public function download(IncomingLetter $incomingLetter): StreamedResponse
    {
        abort_if(blank($incomingLetter->file_path), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        if (! $disk->exists($incomingLetter->file_path)) {
            $disk = Storage::disk('public');
        }

        abort_unless($disk->exists($incomingLetter->file_path), 404);

        return $disk->download(
            $incomingLetter->file_path,
            basename($incomingLetter->file_path),
        );
    }
}

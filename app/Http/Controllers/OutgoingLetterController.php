<?php

namespace App\Http\Controllers;

use App\Models\OutgoingLetter;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OutgoingLetterController extends Controller
{
    public function download(Request $request, OutgoingLetter $outgoingLetter): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $outgoingLetter->isAccessibleBy($user), 403);
        abort_if(blank($outgoingLetter->file_path), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($disk->exists($outgoingLetter->file_path), 404);

        return $disk->download(
            $outgoingLetter->file_path,
            basename($outgoingLetter->file_path),
        );
    }
}

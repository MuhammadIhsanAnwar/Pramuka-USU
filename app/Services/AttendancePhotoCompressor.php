<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use RuntimeException;

class AttendancePhotoCompressor
{
    public function compressAndStore(UploadedFile $photo, string $directory, string $filename): string
    {
        $image = ImageManager::usingDriver(GdDriver::class)
            ->decodePath($photo->getRealPath());
        $image->scaleDown(width: 1400, height: 1400);

        $encoded = $image->encodeUsingFormat(Format::JPEG, quality: 72);
        $path = trim($directory, '/').'/'.$filename;

        if (! Storage::disk('public_storage')->put($path, (string) $encoded)) {
            throw new RuntimeException('Bukti presensi gagal disimpan.');
        }

        return $path;
    }
}

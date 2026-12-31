<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class MediaImageService
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function resizePublicImage(string $relativePath, int $width, int $height): void
    {
        $this->resizeOnDisk($relativePath, $width, $height, 'public');
    }

    public function resizePublicStorageImage(string $relativePath, int $width, int $height): void
    {
        $this->resizeOnDisk($relativePath, $width, $height, 'public_storage');
    }

    private function resizeOnDisk(string $relativePath, int $width, int $height, string $diskName): void
    {
        $disk = Storage::disk($diskName);

        if (! $disk->exists($relativePath)) {
            return;
        }

        $absolutePath = $disk->path($relativePath);

        $this->manager->decodePath($absolutePath)
            ->cover($width, $height)
            ->save($absolutePath);
    }
}
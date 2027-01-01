<?php

namespace App\Filament\Admin\Resources\GalleryResource\Pages;

use App\Filament\Admin\Resources\GalleryResource;
use App\Models\Gallery;
use App\Services\EmailNotificationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;

    protected static ?string $title = 'Buat Galeri';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['uploaded_by'] = Auth::id();

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var Gallery $gallery */
        $gallery = $this->record;

        app(EmailNotificationService::class)->notifyMembers(
            'Galeri',
            $gallery->title,
            [$gallery->description ?? 'Dokumentasi galeri baru telah ditambahkan.'],
            route('gallery.show', ['gallery' => $gallery->getKey()]),
        );
    }
}

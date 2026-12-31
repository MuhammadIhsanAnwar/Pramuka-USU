<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $title
 * @property string|null $album
 * @property string $image_path
 * @property string|null $description
 * @property-read string $image_url
 */
class Gallery extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'title',
        'album',
        'gallery_folder_id',
        'image_path',
        'description',
        'uploaded_by',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by')->withTrashed();
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(GalleryFolder::class, 'gallery_folder_id');
    }

    public function scopeAlbum($query, string $album)
    {
        return $query->where('album', $album);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => blank($attributes['image_path'] ?? null)
                ? asset('images/gallery-placeholder.jpg')
                : asset('storage/'.$attributes['image_path']),
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * @property string $name
 * @property array<int, string>|null $files
 */
class ArchiveFolder extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'description',
        'files',
        'file_names',
    ];

    protected $casts = [
        'files' => 'array',
        'file_names' => 'array',
    ];

    public function links(): HasMany
    {
        return $this->hasMany(ArchiveLink::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (ArchiveFolder $folder): void {
            foreach (['public_storage', 'public'] as $disk) {
                Storage::disk($disk)->delete($folder->files ?? []);
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $title
 * @property string $url
 * @property string|null $description
 */
class ArchiveLink extends Model
{
    use HasUuids;

    protected $fillable = [
        'title',
        'url',
        'description',
        'archive_folder_id',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(ArchiveFolder::class, 'archive_folder_id');
    }
}

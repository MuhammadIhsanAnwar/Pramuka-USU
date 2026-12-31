<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $name
 * @property string|null $description
 */
class GalleryFolder extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'description',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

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
    ];
}

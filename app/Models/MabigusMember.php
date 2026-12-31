<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class MabigusMember extends Model
{
    protected $fillable = [
        'name',
        'jabatan',
        'nta',
        'photo_path',
    ];

    protected function qrCodeUrl(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): ?string => blank($attributes['qr_code_path'] ?? null)
                ? null
                : asset('storage/'.$attributes['qr_code_path']),
        );
    }
}

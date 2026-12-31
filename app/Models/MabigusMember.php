<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MabigusMember extends Model
{
    protected $fillable = [
        'name',
        'jabatan',
        'nta',
        'photo_path',
    ];
}

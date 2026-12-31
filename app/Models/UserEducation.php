<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEducation extends Model
{
    protected $table = 'user_educations';

    protected $fillable = [
        'education_level',
        'nim',
        'kampus',
        'fakultas',
        'program_studi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivityStatusHistory extends Model
{
    protected $fillable = [
        'user_id',
        'membership_stage',
        'is_active',
        'effective_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'effective_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

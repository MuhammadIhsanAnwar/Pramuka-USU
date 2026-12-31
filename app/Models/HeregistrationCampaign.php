<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property \Illuminate\Support\Carbon $opens_at
 * @property \Illuminate\Support\Carbon $deadline_at
 * @property bool $target_all
 */
class HeregistrationCampaign extends Model
{
    protected $fillable = [
        'name',
        'opens_at',
        'deadline_at',
        'target_all',
        'created_by',
    ];

    protected $casts = [
        'opens_at' => 'datetime',
        'deadline_at' => 'datetime',
        'target_all' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function targetUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'heregistration_campaign_user', 'campaign_id', 'user_id')
            ->withTimestamps()
            ->withTrashed();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(HeregistrationSubmission::class, 'campaign_id');
    }
}

<?php

namespace App\Models;

use App\Enums\UserKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $name
 * @property Carbon $opens_at
 * @property Carbon $deadline_at
 * @property bool $target_all
 * @property string $target_type
 */
class HeregistrationCampaign extends Model
{
    protected $fillable = [
        'name',
        'opens_at',
        'deadline_at',
        'target_all',
        'target_type',
        'created_by',
    ];

    protected $casts = [
        'opens_at' => 'datetime',
        'deadline_at' => 'datetime',
        'target_all' => 'boolean',
    ];

    public function targetTypeLabel(): string
    {
        return match ($this->target_type) {
            UserKind::Pembina->value => 'Pembina',
            default => 'Peserta Didik',
        };
    }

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

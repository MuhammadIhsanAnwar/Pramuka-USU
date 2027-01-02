<?php

namespace App\Models;

use App\Enums\UserKind;
use App\Support\DashboardAttendanceChartCache;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property string|null $name
 * @property string|null $location
 * @property Carbon|null $starts_at
 * @property Carbon|null $ends_at
 */
class PresensiSession extends Model
{
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $fillable = [
        'event_agenda_id',
        'name',
        'target_type',
        'description',
        'location',
        'latitude',
        'longitude',
        'radius',
        'qr_token',
        'qr_code_path',
        'starts_at',
        'ends_at',
        'created_by',
        'status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'radius' => 'integer',
    ];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(EventAgenda::class, 'event_agenda_id')->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function records(): HasMany
    {
        return $this->hasMany(PresensiRecord::class, 'presensi_session_id');
    }

    /** @return array<int, string> */
    public function targetUserKinds(): array
    {
        return match ($this->target_type) {
            UserKind::Pembina->value => [UserKind::Pembina->value],
            UserKind::PesertaDidik->value => [UserKind::PesertaDidik->value],
            default => [UserKind::PesertaDidik->value, UserKind::Pembina->value],
        };
    }

    public function targets(User $user): bool
    {
        $userKind = $user->jenis_user?->value;

        return is_string($userKind) && in_array($userKind, $this->targetUserKinds(), true);
    }

    public function targetTypeLabel(): string
    {
        return match ($this->target_type) {
            UserKind::Pembina->value => 'Pembina',
            UserKind::PesertaDidik->value => 'Peserta Didik',
            default => 'Peserta Didik dan Pembina',
        };
    }

    public function isActive(): bool
    {
        return $this->starts_at && $this->ends_at && now()->between($this->starts_at, $this->ends_at) && $this->status === 'published';
    }

    protected static function booted(): void
    {
        static::deleting(function (PresensiSession $session): void {
            if ($session->isForceDeleting()) {
                $session->records()->withTrashed()->forceDelete();
            } else {
                $session->records()->delete();
                $session->forceFill(['status' => 'draft'])->saveQuietly();
            }

            $agenda = $session->agenda;

            if (! $session->isForceDeleting() && $agenda && ! $agenda->trashed()) {
                $agenda->forceFill(['status' => 'draft'])->saveQuietly();
                $agenda->delete();
            }
        });

        static::deleted(function (): void {
            DashboardAttendanceChartCache::invalidate();
        });

        static::creating(function (PresensiSession $session): void {
            if (blank($session->qr_token)) {
                $session->qr_token = (string) Str::uuid();
            }
        });
    }

    public function calculateDistance(float $latitude, float $longitude): int
    {
        if (! isset($this->latitude, $this->longitude)) {
            return 0;
        }

        $earthRadius = 6371000;
        $latFrom = deg2rad($this->latitude);
        $lngFrom = deg2rad($this->longitude);
        $latTo = deg2rad($latitude);
        $lngTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;

        $a = sin($latDelta / 2) ** 2 + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadius * $c);
    }
}

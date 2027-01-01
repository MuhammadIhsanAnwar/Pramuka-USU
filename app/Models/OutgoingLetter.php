<?php

namespace App\Models;

use App\Enums\RoleName;
use App\Enums\UserKind;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property Carbon $issued_at
 * @property string $letter_type
 * @property string $number
 * @property string|null $classification
 * @property string|null $attachment
 * @property string|null $subject
 * @property string|null $destination
 * @property string|null $notes
 * @property string|null $about
 * @property string $file_path
 * @property string $notification_audience
 * @property array<int, int|string>|null $notification_user_ids
 */
class OutgoingLetter extends Model
{
    public const array TYPES = [
        'surat_dinas' => 'Surat Dinas',
        'surat_keputusan' => 'Surat Keputusan',
        'nota_dinas' => 'Nota Dinas',
        'surat_ukm' => 'Surat UKM',
    ];

    public const array NOTIFICATION_AUDIENCES = [
        'none' => 'Tidak mengirim pemberitahuan',
        'all' => 'Semua pengguna',
        'pembina' => 'Pembina',
        'peserta_didik' => 'Peserta Didik',
        'specific' => 'Pengguna tertentu',
    ];

    protected $fillable = [
        'issued_at',
        'letter_type',
        'number',
        'classification',
        'attachment',
        'subject',
        'destination',
        'notes',
        'about',
        'file_path',
        'notification_audience',
        'notification_user_ids',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'notification_user_ids' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (OutgoingLetter $letter): void {
            if ($letter->letter_type === 'surat_keputusan') {
                $letter->classification = null;
                $letter->attachment = null;
                $letter->subject = null;
                $letter->destination = null;
                $letter->notes = null;
            } else {
                $letter->about = null;
            }

            if ($letter->notification_audience !== 'specific') {
                $letter->notification_user_ids = null;
            }
        });
    }

    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return $query;
        }

        if (! $user->is_active || blank($user->email)) {
            return $query->whereRaw('0 = 1');
        }

        return $query->where(function (Builder $query) use ($user): void {
            if (\in_array($user->jenis_user, [UserKind::PesertaDidik, UserKind::Pembina], true)) {
                $query->where('notification_audience', 'all');
            }

            $query->orWhere(function (Builder $query) use ($user): void {
                $query->where('notification_audience', 'specific')
                    ->whereJsonContains('notification_user_ids', $user->getKey());
            });

            if ($user->jenis_user === UserKind::Pembina) {
                $query->orWhere('notification_audience', 'pembina');
            }

            if ($user->jenis_user === UserKind::PesertaDidik) {
                $query->orWhere('notification_audience', 'peserta_didik');
            }
        });
    }

    public function isAccessibleBy(User $user): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if (! $user->is_active || blank($user->email)) {
            return false;
        }

        return match ($this->notification_audience) {
            'all' => \in_array($user->jenis_user, [UserKind::PesertaDidik, UserKind::Pembina], true),
            'pembina' => $user->jenis_user === UserKind::Pembina,
            'peserta_didik' => $user->jenis_user === UserKind::PesertaDidik,
            'specific' => \in_array(
                (string) $user->getKey(),
                array_map(static fn (int|string $id): string => (string) $id, $this->notification_user_ids ?? []),
                true,
            ),
            default => false,
        };
    }
}

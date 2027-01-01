<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $name
 * @property string $email
 * @property string $status
 * @property Carbon $birth_date
 */
class MembershipApplication extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const APPLICANT_USU_STUDENT = 'usu_student';

    public const APPLICANT_OTHER_STUDENT = 'other_student';

    public const APPLICANT_NON_STUDENT = 'non_student';

    protected $fillable = [
        'name',
        'email',
        'birth_place',
        'birth_date',
        'phone',
        'applicant_type',
        'other_college',
        'status',
        'rejection_reason',
        'reviewed_by',
        'user_id',
        'reviewed_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function applicantTypeLabel(): string
    {
        return match ($this->applicant_type) {
            self::APPLICANT_USU_STUDENT => 'Mahasiswa USU',
            self::APPLICANT_OTHER_STUDENT => 'Mahasiswa perguruan tinggi lain',
            self::APPLICANT_NON_STUDENT => 'Bukan mahasiswa',
            default => 'Tidak diketahui',
        };
    }
}

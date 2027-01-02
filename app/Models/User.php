<?php

namespace App\Models;

use App\Enums\RoleName;
use App\Enums\UserKind;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRoles;
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nickname',
        'email',
        'password',
        'jenis_user',
        'birth_place',
        'birth_date',
        'gender',
        'religion',
        'blood_type',
        'hobby',
        'siblings_count',
        'phone',
        'whatsapp_number',
        'marital_status',
        'job',
        'workplace',
        'avatar_path',
        'address',
        'education_status',
        'nim',
        'kampus',
        'fakultas',
        'program_studi',
        'satuan',
        'jabatan',
        'nta',
        'tahun_masuk_pramuka_usu',
        'nama_omantaru',
        'golongan',
        'tingkatan',
        'kta_path',
        'is_active',
        'uuid',
        'qr_code_path',
    ];

    protected $appends = [
        'qr_code_url',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'jenis_user' => UserKind::class,
        'birth_date' => 'date',
        'is_active' => 'boolean',
        'password' => 'hashed',
        'siblings_count' => 'integer',
        'tahun_masuk_pramuka_usu' => 'integer',
    ];

    public function newsPosts(): HasMany
    {
        return $this->hasMany(NewsPost::class, 'author_id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class, 'uploaded_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function presensiRecords(): HasMany
    {
        return $this->hasMany(PresensiRecord::class);
    }

    public function memberMessageDeliveries(): HasMany
    {
        return $this->hasMany(AdminMemberMessageDelivery::class);
    }

    public function activityStatusHistory(): HasMany
    {
        return $this->hasMany(UserActivityStatusHistory::class)->orderBy('effective_at');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function guardians(): HasMany
    {
        return $this->hasMany(UserGuardian::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(UserEducation::class);
    }

    public function heregistrationSubmissions(): HasMany
    {
        return $this->hasMany(HeregistrationSubmission::class);
    }

    public function heregistrationCampaigns(): BelongsToMany
    {
        return $this->belongsToMany(
            HeregistrationCampaign::class,
            'heregistration_campaign_user',
            'user_id',
            'campaign_id',
        )->withTimestamps();
    }

    public function residentialAddress(): HasOne
    {
        return $this->hasOne(UserAddress::class)->where('address_type', 'residence');
    }

    public function originAddress(): HasOne
    {
        return $this->hasOne(UserAddress::class)->where('address_type', 'origin');
    }

    public function father(): HasOne
    {
        return $this->hasOne(UserGuardian::class)->where('guardian_type', 'father');
    }

    public function mother(): HasOne
    {
        return $this->hasOne(UserGuardian::class)->where('guardian_type', 'mother');
    }

    public function guardianContact(): HasOne
    {
        return $this->hasOne(UserGuardian::class)->where('guardian_type', 'guardian');
    }

    public function eventAgendas(): HasMany
    {
        return $this->hasMany(EventAgenda::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCalonAnggota(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->whereRaw("LOWER(COALESCE(jabatan, '')) LIKE ?", ['%tamu ambalan%'])
                ->orWhereRaw("LOWER(COALESCE(jabatan, '')) LIKE ?", ['%calon anggota%']);
        });
    }

    public function isCalonAnggota(): bool
    {
        $position = mb_strtolower((string) $this->jabatan);

        return str_contains($position, 'tamu ambalan') || str_contains($position, 'calon anggota');
    }

    public function scopeWithoutCalonAnggota(Builder $query): Builder
    {
        return $query
            ->whereRaw("LOWER(COALESCE(jabatan, '')) NOT LIKE ?", ['%tamu ambalan%'])
            ->whereRaw("LOWER(COALESCE(jabatan, '')) NOT LIKE ?", ['%calon anggota%']);
    }

    public function scopePembina($query)
    {
        return $query->where('jenis_user', UserKind::Pembina->value);
    }

    public function scopePesertaDidik($query)
    {
        return $query->where('jenis_user', UserKind::PesertaDidik->value);
    }

    public function needsProfileCompletion(): bool
    {
        if ($this->hasRole(RoleName::Admin->value)) {
            return false;
        }

        $requiredFields = [
            'jenis_user',
            'birth_place',
            'birth_date',
            'gender',
            'religion',
            'blood_type',
            'hobby',
            'siblings_count',
            'phone',
            'whatsapp_number',
            'marital_status',
            'job',
            'workplace',
            'avatar_path',
            'education_status',
            'satuan',
            'jabatan',
            'nta',
            'tahun_masuk_pramuka_usu',
            'nama_omantaru',
            'golongan',
            'tingkatan',
        ];

        foreach ($requiredFields as $field) {
            if (! filled($this->{$field})) {
                return true;
            }
        }

        if (\in_array($this->getAttribute('education_status'), ['Mahasiswa', 'Alumni'], true)) {
            $hasCompleteEducationHistory = $this->educations()->get()->contains(
                fn (UserEducation $education): bool => collect([
                    $education->getAttribute('education_level'),
                    $education->getAttribute('nim'),
                    $education->getAttribute('kampus'),
                    $education->getAttribute('fakultas'),
                    $education->getAttribute('program_studi'),
                ])->every(fn (mixed $value): bool => filled($value)),
            );

            if (! $hasCompleteEducationHistory) {
                return true;
            }
        } elseif (! filled($this->getAttribute('education_status'))) {
            return true;
        }

        foreach ([
            [$this->residentialAddress, ['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street']],
            [$this->originAddress, ['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street']],
            [$this->father, ['name', 'status', 'address', 'phone']],
            [$this->mother, ['name', 'status', 'address', 'phone']],
        ] as [$record, $fields]) {
            if ($record === null) {
                return true;
            }

            foreach ($fields as $field) {
                if (! filled($record->{$field})) {
                    return true;
                }
            }
        }

        return false;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $hasAdminRole = method_exists($this, 'hasRole') && $this->hasRole(RoleName::Admin->value);
        $hasUserRole = method_exists($this, 'hasRole') && $this->hasRole(RoleName::User->value);

        return match ($panel->getId()) {
            'admin' => $hasAdminRole,
            'user' => $hasUserRole && ! $hasAdminRole,
            default => false,
        };
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            set: static fn (string $value): string => Str::lower(trim($value)),
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: static function (string $value): string {
                $value = trim($value);
                $lowercaseValue = Str::lower($value);

                return $value === Str::upper($value) && $value !== $lowercaseValue
                    ? Str::title($lowercaseValue)
                    : $value;
            },
        );
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => blank($attributes['avatar_path'] ?? null)
                ? asset('images/default-avatar.svg?v=2')
                : asset('storage/'.$attributes['avatar_path']),
        );
    }

    protected function qrCodeUrl(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): ?string => blank($attributes['qr_code_path'] ?? null)
                ? null
                : asset('storage/'.$attributes['qr_code_path']),
        );
    }

    public function getJenisUserLabelAttribute(): string
    {
        return match ($this->jenis_user?->value ?? null) {
            UserKind::Pembina->value => 'Pembina',
            UserKind::PesertaDidik->value => 'Peserta Didik',
            UserKind::Purna->value => 'Alumni',
            UserKind::Tamu->value => 'Tamu',
            default => '-',
        };
    }

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if (blank($user->uuid)) {
                $user->uuid = (string) Str::uuid();
            }
        });
    }
}

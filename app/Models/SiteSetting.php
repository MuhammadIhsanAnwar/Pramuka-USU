<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SiteSetting extends Model
{
    use HasFactory;

    public const ATTENDANCE_ACTIVITY_THRESHOLD_SETTINGS = [
        'attendance_activity_very_active_min' => [
            'name' => 'very_active',
            'label' => 'Ambang Sangat Aktif',
            'default' => 65,
        ],
        'attendance_activity_active_min' => [
            'name' => 'active',
            'label' => 'Ambang Aktif',
            'default' => 50,
        ],
        'attendance_activity_less_active_min' => [
            'name' => 'less_active',
            'label' => 'Ambang Kurang Aktif',
            'default' => 35,
        ],
    ];

    public static function ensureDefaultSettings(): void
    {
        $defaults = [
            'archive_page_enabled' => [
                'setting_group' => 'general',
                'label' => 'Halaman Arsip',
                'setting_type' => 'toggle',
                'setting_value' => [true],
                'is_public' => false,
            ],
            'home_background_image' => [
                'setting_group' => 'home',
                'label' => 'Gambar Latar Beranda',
                'setting_type' => 'image',
                'setting_value' => ['/storage/beranda/Beranda.png'],
                'is_public' => true,
            ],
            'intro_video' => [
                'setting_group' => 'home',
                'label' => 'Video Intro Beranda',
                'setting_type' => 'video',
                'setting_value' => ['/storage/beranda/Intro.mp4'],
                'is_public' => true,
            ],
            'home_brand_logos' => [
                'setting_group' => 'home',
                'label' => 'Logo Beranda Bawah Video',
                'setting_type' => 'image',
                'setting_value' => [],
                'is_public' => true,
            ],
            'home_quote_text' => [
                'setting_group' => 'home',
                'label' => 'Kutipan Beranda',
                'setting_type' => 'textarea',
                'setting_value' => ['We never fail when we try to do our duty, we always fail when we neglect to do it.'],
                'is_public' => true,
            ],
            'home_quote_author' => [
                'setting_group' => 'home',
                'label' => 'Penulis Kutipan Beranda',
                'setting_type' => 'text',
                'setting_value' => ['Lord Baden Powell'],
                'is_public' => true,
            ],
            'about_vision' => [
                'setting_group' => 'about',
                'label' => 'Visi Halaman Tentang',
                'setting_type' => 'textarea',
                'setting_value' => ['Menjadi wadah Pramuka kampus yang unggul, beretika, dan berpengaruh dalam pembangunan karakter bangsa.'],
                'is_public' => true,
            ],
            'about_mission' => [
                'setting_group' => 'about',
                'label' => 'Misi Halaman Tentang',
                'setting_type' => 'textarea',
                'setting_value' => ['Membina kader berjiwa luhur, disiplin, mandiri, dan berbakti kepada masyarakat.'],
                'is_public' => true,
            ],
            'contact_email' => [
                'setting_group' => 'contact',
                'label' => 'Email Kontak',
                'setting_type' => 'text',
                'setting_value' => ['pramuka@usu.ac.id'],
                'is_public' => true,
            ],
            'registration_success_message' => [
                'setting_group' => 'registration',
                'label' => 'Pesan Berhasil Pendaftaran',
                'setting_type' => 'textarea',
                'setting_value' => ['Pendaftaran Anda berhasil dikirim. Admin akan meninjau data dan menghubungi Anda melalui email.'],
                'is_public' => true,
            ],
            'registration_admin_name' => [
                'setting_group' => 'registration',
                'label' => 'Nama Kontak Admin Pendaftaran',
                'setting_type' => 'text',
                'setting_value' => ['Admin Pendaftaran'],
                'is_public' => true,
            ],
            'registration_admin_email' => [
                'setting_group' => 'registration',
                'label' => 'Email Kontak Admin Pendaftaran',
                'setting_type' => 'text',
                'setting_value' => ['pramuka@usu.ac.id'],
                'is_public' => true,
            ],
            'registration_admin_phone' => [
                'setting_group' => 'registration',
                'label' => 'Nomor Kontak Admin Pendaftaran',
                'setting_type' => 'text',
                'setting_value' => [''],
                'is_public' => true,
            ],
            'footer_social_links' => [
                'setting_group' => 'footer',
                'label' => 'Tautan Media Sosial Footer',
                'setting_type' => 'repeater',
                'setting_value' => [
                    ['label' => 'Linktree', 'url' => 'https://linktr.ee/PramukaUSU'],
                    ['label' => 'Instagram', 'url' => 'https://instagram.com/pramuka_usu'],
                    ['label' => 'Facebook', 'url' => 'https://facebook.com/pramukausu1974'],
                    ['label' => 'Threads', 'url' => 'https://threads.com/@pramuka_usu'],
                    ['label' => 'TikTok', 'url' => 'https://tiktok.com/@pramuka_usu'],
                    ['label' => 'YouTube', 'url' => 'https://youtube.com/@pramuka_usu'],
                ],
                'is_public' => true,
            ],
        ];

        foreach ($defaults as $key => $data) {
            static::query()->firstOrCreate(
                ['setting_key' => $key],
                array_merge(['setting_key' => $key], $data),
            );
        }

        static::ensureAttendanceActivityThresholdSettings();
    }

    public static function ensureAttendanceActivityThresholdSettings(): void
    {
        foreach (self::ATTENDANCE_ACTIVITY_THRESHOLD_SETTINGS as $key => $threshold) {
            static::query()->firstOrCreate(
                ['setting_key' => $key],
                [
                    'setting_group' => 'attendance',
                    'label' => $threshold['label'],
                    'setting_type' => 'number',
                    'setting_value' => [$threshold['default']],
                    'is_public' => false,
                ],
            );
        }
    }

    /**
     * @return array{very_active: int, active: int, less_active: int}
     */
    public static function attendanceActivityThresholds(): array
    {
        $settings = static::query()
            ->whereIn('setting_key', array_keys(self::ATTENDANCE_ACTIVITY_THRESHOLD_SETTINGS))
            ->get()
            ->keyBy('setting_key');

        $thresholds = [];

        foreach (self::ATTENDANCE_ACTIVITY_THRESHOLD_SETTINGS as $key => $definition) {
            $setting = $settings->get($key);
            $value = $setting?->setting_value;
            $value = \is_array($value) ? ($value[0] ?? null) : $value;

            if ($setting === null) {
                $value = $definition['default'];
            } elseif (! is_numeric($value) || (int) $value < 0 || (int) $value > 100 || (float) $value !== (float) (int) $value) {
                throw new \UnexpectedValueException("Pengaturan {$key} harus berupa bilangan bulat antara 0 dan 100.");
            }

            $thresholds[$definition['name']] = (int) $value;
        }

        if (! self::hasValidAttendanceActivityThresholds($thresholds)) {
            throw new \UnexpectedValueException('Ambang keaktifan harus berurutan: Sangat Aktif > Aktif > Kurang Aktif.');
        }

        return $thresholds;
    }

    /**
     * @param  array{very_active: int, active: int, less_active: int}  $thresholds
     */
    public static function hasValidAttendanceActivityThresholds(array $thresholds): bool
    {
        return $thresholds['very_active'] >= 0
            && $thresholds['very_active'] <= 100
            && $thresholds['active'] >= 0
            && $thresholds['active'] <= 100
            && $thresholds['less_active'] >= 0
            && $thresholds['less_active'] <= 100
            && $thresholds['very_active'] > $thresholds['active']
            && $thresholds['active'] > $thresholds['less_active'];
    }

    protected $fillable = [
        'setting_key',
        'setting_group',
        'label',
        'setting_type',
        'setting_value',
        'is_public',
    ];

    protected $casts = [
        'setting_value' => 'array',
        'is_public' => 'boolean',
    ];

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    protected function value(): Attribute
    {
        return Attribute::make(
            get: static function ($value, array $attributes) {
                $raw = $attributes['setting_value'] ?? null;

                if ($raw === null) {
                    return null;
                }

                if (is_string($raw)) {
                    $decoded = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $raw = $decoded;
                    } else {
                        return $raw;
                    }
                }

                if (($attributes['setting_key'] ?? null) === 'home_brand_logos') {
                    return collect($raw ?? [])
                        ->map(function ($item) {
                            if (is_array($item)) {
                                if (array_key_exists('path', $item)) {
                                    return $item['path'];
                                }

                                if (array_key_exists('file', $item)) {
                                    return $item['file'];
                                }

                                return $item[0] ?? null;
                            }

                            return $item;
                        })
                        ->filter(fn ($item) => filled($item))
                        ->map(function ($item) {
                            if (is_string($item)) {
                                return self::normalizeValuePath($item);
                            }

                            return $item;
                        })
                        ->values()
                        ->all();
                }

                return $raw;
            },
            set: static function ($value, array $attributes) {
                $value = self::decodeJsonValue($value);

                if (($attributes['setting_key'] ?? null) === 'home_brand_logos') {
                    $normalized = collect(is_array($value) ? $value : ($value === null ? [] : [$value]))
                        ->map(function ($item) {
                            if (is_array($item)) {
                                if (array_key_exists('path', $item)) {
                                    return $item['path'];
                                }

                                if (array_key_exists('file', $item)) {
                                    return $item['file'];
                                }

                                return $item[0] ?? null;
                            }

                            return $item;
                        })
                        ->filter(fn ($item) => filled($item))
                        ->map(function ($item) {
                            if (is_string($item)) {
                                return self::normalizeValuePath($item);
                            }

                            return $item;
                        })
                        ->values()
                        ->all();

                    return ['setting_value' => $normalized];
                }

                if (in_array($attributes['setting_key'] ?? null, ['home_background_image', 'intro_video'], true)) {
                    $normalized = collect(is_array($value) ? $value : ($value === null ? [] : [$value]))
                        ->filter(fn ($item) => filled($item))
                        ->map(function ($item) {
                            if (is_string($item)) {
                                return self::normalizeValuePath($item);
                            }

                            return null;
                        })
                        ->filter(fn ($item) => filled($item))
                        ->values()
                        ->all();

                    return ['setting_value' => $normalized];
                }

                return ['setting_value' => is_array($value) || $value === null ? $value : [$value]];
            },
        );
    }

    protected static function normalizeValuePath(string $path): string
    {
        $normalizedPath = str_replace('\\', '/', trim($path));
        $normalizedPath = preg_replace('#^(?:public/)?storage/(?:app/public/)?#', '', $normalizedPath) ?? $normalizedPath;
        $normalizedPath = ltrim($normalizedPath, '/');

        if (Str::startsWith($normalizedPath, 'home_brand_logo/')) {
            $normalizedPath = preg_replace('#^home_brand_logo/#', 'home_brand_logos/', $normalizedPath);
        }

        if (Str::startsWith($normalizedPath, 'logo/')) {
            $normalizedPath = preg_replace('#^logo/#', 'home_brand_logos/', $normalizedPath);
        }

        if (Str::startsWith($normalizedPath, 'home_brand_logos/')) {
            return $normalizedPath;
        }

        if (Str::startsWith($normalizedPath, 'beranda/')) {
            return $normalizedPath;
        }

        return $normalizedPath;
    }

    protected static function decodeJsonValue(mixed $value): mixed
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return $value;
    }

    protected static function booted(): void
    {
        static::creating(function (self $setting): void {
            if (empty($setting->setting_key) && filled($setting->label)) {
                $setting->setting_key = Str::slug($setting->label);
            }
        });

        static::saving(function (self $setting): void {
            if (($setting->setting_key ?? null) === 'home_brand_logos') {
                $setting->setting_value = collect(self::decodeJsonValue($setting->setting_value))
                    ->map(function ($item) {
                        if (is_array($item)) {
                            if (array_key_exists('path', $item)) {
                                return $item['path'];
                            }

                            if (array_key_exists('file', $item)) {
                                return $item['file'];
                            }

                            return $item[0] ?? null;
                        }

                        return $item;
                    })
                    ->filter(fn ($item) => filled($item))
                    ->map(function ($item) {
                        if (is_string($item)) {
                            return self::normalizeValuePath($item);
                        }

                        return $item;
                    })
                    ->values()
                    ->all();
            }
        });

        static::saved(function (self $setting): void {
            Cache::forget('public.layout.settings');

            if (Str::startsWith($setting->setting_key ?? '', 'home_')) {
                Cache::forget('public.home.data');
            }
        });

        static::deleted(static function (): void {
            Cache::forget('public.layout.settings');
            Cache::forget('public.home.data');
        });
    }
}

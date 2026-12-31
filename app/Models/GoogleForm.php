<?php

namespace App\Models;

use Database\Factories\GoogleFormFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoogleForm extends Model
{
    /** @use HasFactory<GoogleFormFactory> */
    use HasFactory;

    use HasUuids;

    protected $fillable = [
        'name',
        'description',
        'google_forms_url',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function embeddedUrl(): string
    {
        $parts = parse_url($this->google_forms_url);

        if ($parts === false || ! isset($parts['scheme'], $parts['host'])) {
            throw new \UnexpectedValueException('Stored Google Forms URL is invalid.');
        }

        parse_str($parts['query'] ?? '', $query);
        $query['embedded'] = 'true';

        $host = $parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
        $path = $parts['path'] ?? '';

        return $parts['scheme'].'://'.$host.$path.'?'.http_build_query($query);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        $now = now('Asia/Jakarta');

        return $query
            ->where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>', $now);
    }
}

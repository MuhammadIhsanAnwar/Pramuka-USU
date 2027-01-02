<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class AdminMemberMessage extends Model
{
    protected $fillable = [
        'sent_by',
        'recipient_type',
        'subject',
        'body',
        'recipients',
        'attachments',
        'stored_files',
        'recipient_count',
        'sent_at',
    ];

    protected $casts = [
        'recipients' => 'array',
        'attachments' => 'array',
        'stored_files' => 'array',
        'recipient_count' => 'integer',
        'sent_at' => 'datetime',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by')->withTrashed();
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(AdminMemberMessageDelivery::class, 'admin_member_message_id');
    }

    protected static function booted(): void
    {
        static::deleting(function (AdminMemberMessage $message): void {
            foreach ($message->stored_files ?? [] as $file) {
                if (! is_array($file) || blank($file['disk'] ?? null) || blank($file['path'] ?? null)) {
                    continue;
                }

                Storage::disk($file['disk'])->delete($file['path']);
            }
        });
    }
}

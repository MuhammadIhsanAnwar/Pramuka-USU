<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon $letter_date
 * @property \Illuminate\Support\Carbon|null $received_date
 * @property string $sender
 * @property string $letter_number
 * @property string $classification
 * @property string $attachment
 * @property string $subject
 * @property string|null $follow_up
 * @property string|null $file_path
 */
class IncomingLetter extends Model
{
    protected $fillable = [
        'letter_date',
        'received_date',
        'sender',
        'letter_number',
        'classification',
        'attachment',
        'subject',
        'follow_up',
        'file_path',
    ];

    protected $casts = [
        'letter_date' => 'date',
        'received_date' => 'date',
    ];
}

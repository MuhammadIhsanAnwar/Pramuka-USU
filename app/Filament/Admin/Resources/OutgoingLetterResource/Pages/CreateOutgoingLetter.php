<?php

namespace App\Filament\Admin\Resources\OutgoingLetterResource\Pages;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\OutgoingLetterResource;
use App\Models\OutgoingLetter;
use App\Models\User;
use App\Notifications\OutgoingLetterAdded;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Notification;

class CreateOutgoingLetter extends CreateRecord
{
    protected static string $resource = OutgoingLetterResource::class;

    protected function afterCreate(): void
    {
        /** @var OutgoingLetter $letter */
        $letter = $this->record;

        $recipients = match ($letter->notification_audience) {
            'all' => $this->activeEmailUsers()->get(),
            'pembina' => $this->activeEmailUsers()->where('jenis_user', UserKind::Pembina->value)->get(),
            'peserta_didik' => $this->activeEmailUsers()->where('jenis_user', UserKind::PesertaDidik->value)->get(),
            'specific' => $this->activeEmailUsers()->whereIn('id', $letter->notification_user_ids ?? [])->get(),
            default => collect(),
        };

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new OutgoingLetterAdded($letter));
        }
    }

    private function activeEmailUsers(): Builder
    {
        return User::query()
            ->active()
            ->whereNotNull('email')
            ->where('email', '!=', '');
    }
}

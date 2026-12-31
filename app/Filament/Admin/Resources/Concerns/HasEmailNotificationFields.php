<?php

namespace App\Filament\Admin\Resources\Concerns;

use App\Models\User;
use App\Services\EmailNotificationService;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;

trait HasEmailNotificationFields
{
    protected static function emailNotificationFields(): array
    {
        return [
            Select::make('notification_audience')
                ->label('Kirim Email Pemberitahuan Kepada')
                ->options(EmailNotificationService::AUDIENCES)
                ->default('none')
                ->live()
                ->dehydrated(fn (string $operation): bool => $operation === 'create')
                ->helperText('Email dikirim setelah data berhasil dibuat.')
                ->visible(fn (string $operation): bool => $operation === 'create')
                ->columnSpanFull(),
            Select::make('notification_user_ids')
                ->label('Pilih Pengguna Penerima')
                ->multiple()
                ->searchable()
                ->preload()
                ->options(fn (): array => User::query()
                    ->active()
                    ->whereNotNull('email')
                    ->where('email', '!=', '')
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all())
                ->visible(fn (Get $get, string $operation): bool => $operation === 'create'
                    && $get('notification_audience') === 'specific')
                ->required(fn (Get $get, string $operation): bool => $operation === 'create'
                    && $get('notification_audience') === 'specific')
                ->dehydrated(fn (Get $get, string $operation): bool => $operation === 'create'
                    && $get('notification_audience') === 'specific')
                ->helperText('Pilih satu atau beberapa pengguna aktif yang memiliki alamat email.')
                ->columnSpanFull(),
        ];
    }
}

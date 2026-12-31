<?php

namespace App\Filament\User\Pages;

use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use UnitEnum;

class UsersPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Pengguna';

    protected static ?string $slug = 'pengguna';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static string | UnitEnum | null $navigationGroup = 'User';

    protected string $view = 'filament.user.pages.users';

    protected function getTableQuery(): Builder
    {
        return User::query()
            ->select(['id', 'uuid', 'qr_code_path', 'avatar_path', 'name', 'email', 'satuan', 'jabatan', 'nta'])
            ->where('id', '!=', Filament::auth()->id())
            ->orderBy('name');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('qr_code_path')
                ->label('QR')
                ->getStateUsing(function (User $record): string {
                    if (filled($record->qr_code_url)) {
                        return '<img src="'.e($record->qr_code_url).'" alt="QR pengguna '.e($record->name).'" style="height: 5rem; width: 5rem; object-fit: contain;">';
                    }

                    return QrCode::size(80)->margin(1)->generate((string) $record->uuid);
                })
                ->html()
                ->alignCenter(),
            ImageColumn::make('avatar_url')
                ->label('Foto Profil')
                ->height(80)
                ->width(64)
                ->defaultImageUrl(fn (): string => asset('images/default-avatar.png'))
                ->extraImgAttributes(['style' => 'object-fit: cover; border-radius: 0.75rem']),
            TextColumn::make('name')
                ->label('Nama')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->label('Email')
                ->searchable(),
            TextColumn::make('satuan')
                ->label('Satuan')
                ->searchable(),
            TextColumn::make('jabatan')
                ->label('Jabatan')
                ->searchable(),
            TextColumn::make('nta')
                ->label('NTA')
                ->searchable(),
        ];
    }
}

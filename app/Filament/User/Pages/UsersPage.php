<?php

namespace App\Filament\User\Pages;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use UnitEnum;

class UsersPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Pengguna';

    protected static ?string $slug = 'pengguna';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static string|UnitEnum|null $navigationGroup = 'Kegiatan';

    protected string $view = 'filament.user.pages.users';

    protected function getTableQuery(): Builder
    {
        return User::query()
            ->select(['id', 'uuid', 'qr_code_path', 'avatar_path', 'name', 'email', 'satuan', 'jabatan', 'nta'])
            ->where('id', '!=', Filament::auth()->id())
            ->whereDoesntHave('roles', fn (Builder $query): Builder => $query->where('name', RoleName::Admin->value));
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('satuan', 'asc')
            ->filtersTriggerAction(fn (Action $action): Action => $action
                ->iconButton()
                ->label('Filter')
                ->tooltip('Filter')
                ->icon('heroicon-o-funnel')
                ->color('gray'));
    }

    protected function getTableColumns(): array
    {
        return [
            ImageColumn::make('qr_display')
                ->label('QR')
                ->state(function (User $record): string {
                    if (filled($record->qr_code_url)) {
                        return $record->qr_code_url;
                    }

                    $svg = QrCode::format('svg')->size(256)->margin(1)->generate((string) $record->uuid);

                    return 'data:image/svg+xml;base64,'.base64_encode($svg);
                })
                ->height(80)
                ->width(80)
                ->extraImgAttributes(['style' => 'object-fit: contain', 'loading' => 'lazy', 'decoding' => 'async']),
            ImageColumn::make('avatar_url')
                ->label('Foto Profil')
                ->height(120)
                ->width(90)
                ->defaultImageUrl(fn (): string => asset('images/default-avatar.svg?v=2'))
                ->extraImgAttributes(['style' => 'object-fit: cover; border-radius: 0', 'loading' => 'lazy', 'decoding' => 'async']),
            TextColumn::make('name')
                ->label('Nama')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->label('Email')
                ->searchable(),
            TextColumn::make('satuan')
                ->label('Satuan')
                ->searchable()
                ->sortable(),
            TextColumn::make('jabatan')
                ->label('Jabatan')
                ->searchable(),
            TextColumn::make('nta')
                ->label('NTA')
                ->searchable(),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            SelectFilter::make('jenis_user')
                ->label('Jenis Pengguna')
                ->options([
                    UserKind::Pembina->value => 'Pembina',
                    UserKind::PesertaDidik->value => 'Peserta Didik',
                    UserKind::Purna->value => 'Alumni',
                    UserKind::Tamu->value => 'Tamu',
                ]),
            SelectFilter::make('satuan')
                ->label('Satuan')
                ->options(fn (): array => User::query()
                    ->whereNotNull('satuan')
                    ->distinct()
                    ->orderBy('satuan')
                    ->pluck('satuan', 'satuan')
                    ->all()),
        ];
    }
}

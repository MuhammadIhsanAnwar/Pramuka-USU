<?php

namespace App\Filament\Admin\Resources;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use App\Services\MemberQrCodeService;
use BackedEnum;
use Filament\Actions\Action as TableAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?string $navigationLabel = 'Pengguna';

    public static function getPluralModelLabel(): string
    {
        return 'Pengguna';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Pengguna';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('role_name')
                    ->label('Role')
                    ->options(collect(RoleName::cases())->mapWithKeys(fn (RoleName $role): array => [$role->value => $role->value])->all())
                    ->default(RoleName::User->value)
                    ->required()
                    ->reactive()
                    ->disabled(fn (callable $get): bool => $get('role_name') === RoleName::Admin->value),
                Select::make('jenis_user')
                    ->label('Jenis Pengguna')
                    ->options([
                        'pembina' => 'Pembina',
                        'peserta_didik' => 'Peserta Didik',
                    ])
                    ->required(fn (callable $get): bool => $get('role_name') !== RoleName::Admin->value)
                    ->hidden(fn (callable $get): bool => $get('role_name') === RoleName::Admin->value),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->minLength(8)
                    ->dehydrated(fn (?string $state): bool => filled($state)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('qr_code_url')
                    ->label('Kode QR')
                    ->height(80)
                    ->width(80)
                    ->extraImgAttributes(['loading' => 'lazy', 'decoding' => 'async'])
                    ->toggleable(false)
                    ->url(fn (?string $state, $record): ?string => $record?->qr_code_url)
                    ->openUrlInNewTab(),
                ImageColumn::make('avatar_url')
                    ->label('Foto')
                    ->imageHeight(120)
                    ->imageWidth(90)
                    ->defaultImageUrl(fn (): string => asset('images/default-avatar.svg?v=2'))
                    ->extraImgAttributes(['style' => 'object-fit: cover', 'loading' => 'lazy', 'decoding' => 'async'])
                    ->url(fn (?string $state): ?string => $state)
                    ->openUrlInNewTab(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge(),
                TextColumn::make('jenis_user')
                    ->label('Jenis Pengguna')
                    ->badge()
                    ->formatStateUsing(function ($state): ?string {
                        if (! $state) {
                            return null;
                        }

                        $value = \is_string($state) ? $state : $state->value;

                        return $value === UserKind::Purna->value
                            ? 'Alumni'
                            : ucwords(str_replace('_', ' ', $value));
                    }),
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->disabled(fn (?User $record): bool => $record?->hasRole(RoleName::Admin->value)),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d F Y H:i:s')
                    ->sortable(),
                TextColumn::make('last_login_at')
                    ->label('Terakhir Masuk')
                    ->dateTime('d F Y H:i:s')
                    ->placeholder('Belum pernah login')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('jenis_user')
                    ->label('Jenis Pengguna')
                    ->placeholder('Semua jenis pengguna')
                    ->native(false)
                    ->options([
                        UserKind::PesertaDidik->value => 'Peserta Didik',
                        UserKind::Pembina->value => 'Pembina',
                    ]),
                SelectFilter::make('is_active')
                    ->label('Status Akun')
                    ->placeholder('Semua status akun')
                    ->native(false)
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Nonaktif',
                    ]),
            ])
            ->filtersLayout(FiltersLayout::Dropdown)
            ->filtersFormColumns(1)
            ->filtersFormWidth('md')
            ->filtersResetActionPosition(FiltersResetActionPosition::Footer)
            ->filtersResetAction(fn (TableAction $action): TableAction => $action
                ->icon('heroicon-o-x-mark'))
            ->filtersTriggerAction(fn (TableAction $action): TableAction => $action
                ->iconButton()
                ->label('Filter')
                ->tooltip('Filter')
                ->icon('heroicon-o-funnel')
                ->color('gray'))
            ->actions([
                TableAction::make('generateQr')
                    ->label('Buat QR')
                    ->color('secondary')
                    ->action(static function (User $record): void {
                        app(MemberQrCodeService::class)->generateFor($record);
                    })
                    ->successNotificationTitle('Kode QR dibuat')
                    ->visible(fn (User $record): bool => blank($record->qr_code_path)),
                TableAction::make('regenerateQr')
                    ->label('Buat Ulang QR')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Buat Ulang Kode QR')
                    ->action(static function (User $record): void {
                        app(MemberQrCodeService::class)->regenerateFor($record);
                    })
                    ->successNotificationTitle('Kode QR berhasil dibuat ulang'),
                EditAction::make()
                    ->visible(fn (User $record): bool => Filament::auth()->id() !== $record->id),
                DeleteAction::make()
                    ->modalDescription('Akun akan diarsipkan. Riwayat presensi, agenda, berita, dan data terkait tetap disimpan.')
                    ->visible(fn (User $record): bool => Filament::auth()->id() !== $record->id),
            ])
            ->bulkActions([]);
    }

    public static function canDelete(Model $record): bool
    {
        return Filament::auth()->id() !== $record->id && parent::canDelete($record);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

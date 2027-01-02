<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MabigusMemberResource\Pages;
use App\Models\MabigusMember;
use App\Services\MemberQrCodeService;
use BackedEnum;
use Filament\Actions\Action as TableAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use UnitEnum;

class MabigusMemberResource extends Resource
{
    protected static ?string $model = MabigusMember::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?string $navigationLabel = 'Anggota Mabigus dan LPK';

    protected static ?int $navigationSort = 3;

    public static function getPluralModelLabel(): string
    {
        return 'Anggota Mabigus dan LPK';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Anggota Mabigus dan LPK';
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
                TextInput::make('jabatan')
                    ->label('Jabatan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('nta')
                    ->label('NTA')
                    ->required()
                    ->maxLength(50),
                FileUpload::make('photo_path')
                    ->label('Foto Profil')
                    ->extraInputAttributes(['data-background-removal' => 'true'])
                    ->image()
                    ->directory('foto_profil')
                    ->disk('public_storage')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(10240)
                    ->getUploadedFileNameForStorageUsing(static function (FileUpload $component, $file, Get $get): string {
                        $name = $get('name') ?: $component->getRecord()?->name ?: 'anggota';

                        return sprintf('%s.%s', Str::slug((string) $name) ?: 'anggota', $file->getClientOriginalExtension());
                    }),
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
                    ->url(fn (?string $state): ?string => $state)
                    ->openUrlInNewTab(),
                ImageColumn::make('photo_path')
                    ->label('Foto Profil')
                    ->disk('public_storage')
                    ->imageHeight(120)
                    ->imageWidth(90)
                    ->extraImgAttributes(['style' => 'object-fit: cover', 'loading' => 'lazy', 'decoding' => 'async'])
                    ->url(fn (?string $state): ?string => filled($state) ? Storage::disk('public_storage')->url($state) : null)
                    ->openUrlInNewTab(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nta')
                    ->label('NTA')
                    ->searchable()
                    ->sortable(),
            ])
            ->actions([
                TableAction::make('generateQr')
                    ->label('Buat QR')
                    ->color('secondary')
                    ->action(static function (MabigusMember $record): void {
                        app(MemberQrCodeService::class)->generateFor($record);
                    })
                    ->successNotificationTitle('Kode QR dibuat')
                    ->visible(fn (MabigusMember $record): bool => blank($record->qr_code_path)),
                TableAction::make('regenerateQr')
                    ->label('Buat Ulang QR')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Buat Ulang Kode QR')
                    ->action(static function (MabigusMember $record): void {
                        app(MemberQrCodeService::class)->regenerateFor($record);
                    })
                    ->successNotificationTitle('Kode QR berhasil dibuat ulang'),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMabigusMembers::route('/'),
            'create' => Pages\CreateMabigusMember::route('/create'),
            'edit' => Pages\EditMabigusMember::route('/{record}/edit'),
        ];
    }
}

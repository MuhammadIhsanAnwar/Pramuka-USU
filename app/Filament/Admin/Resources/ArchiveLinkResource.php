<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ArchiveLinkResource\Pages;
use App\Models\ArchiveLink;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ArchiveLinkResource extends Resource
{
    protected static ?string $model = ArchiveLink::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Tautan Arsip';

    public static function getPluralModelLabel(): string
    {
        return 'Tautan Arsip';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Tautan Arsip';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->label('Nama Arsip')
                    ->required()
                    ->maxLength(255),
                Select::make('archive_folder_id')
                    ->label('Folder')
                    ->relationship('folder', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
                TextInput::make('url')
                    ->label('Tautan Arsip')
                    ->required()
                    ->rules(['url:http,https'])
                    ->maxLength(2048)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Arsip')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('folder.name')
                    ->label('Folder')
                    ->placeholder('Tanpa folder')
                    ->searchable(),
                TextColumn::make('url')
                    ->label('Tautan')
                    ->url(fn (ArchiveLink $record): string => $record->url)
                    ->openUrlInNewTab()
                    ->limit(70)
                    ->wrap(),
                TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(100)
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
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
            'index' => Pages\ListArchiveLinks::route('/'),
            'create' => Pages\CreateArchiveLink::route('/create'),
            'edit' => Pages\EditArchiveLink::route('/{record}/edit'),
        ];
    }
}

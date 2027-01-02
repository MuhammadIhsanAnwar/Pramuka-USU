<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use App\Models\GalleryFolder;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use UnitEnum;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Foto Galeri';

    public static function getPluralModelLabel(): string
    {
        return 'Foto Galeri';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Foto Galeri';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                TextInput::make('album')
                    ->label('Album')
                    ->maxLength(255),
                Select::make('gallery_folder_id')
                    ->label('Folder')
                    ->relationship('folder', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
                FileUpload::make('image_path')
                    ->label('Foto')
                    ->image()
                    ->required()
                    ->directory(static function (Get $get): string {
                        $folderName = filled($folderId = $get('gallery_folder_id'))
                            ? GalleryFolder::query()->whereKey($folderId)->value('name')
                            : null;
                        $name = $folderName ?: $get('album') ?: $get('title') ?: 'umum';

                        return 'galeri/'.(Str::slug((string) $name) ?: 'umum');
                    })
                    ->disk('public_storage')
                    ->visibility('public')
                    ->maxSize(4096),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull()
                    ->rows(4),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Foto')
                    ->extraImgAttributes(['loading' => 'lazy', 'decoding' => 'async'])
                    ->disk(static fn (Gallery $record): string => filled($record->image_path) && Storage::disk('public_storage')->exists($record->image_path)
                        ? 'public_storage'
                        : 'public')
                    ->square(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('folder.name')
                    ->label('Folder')
                    ->state(fn (Gallery $record): string => $record->folder?->name ?: ($record->album ?: 'Umum'))
                    ->badge()
                    ->searchable(),
                TextColumn::make('uploader.name')
                    ->label('Diunggah Oleh'),
                TextColumn::make('created_at')
                    ->dateTime('d F Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('gallery_folder_id')
                    ->label('Folder')
                    ->relationship('folder', 'name')
                    ->searchable()
                    ->preload(),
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}

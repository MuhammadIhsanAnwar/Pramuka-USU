<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ArchiveFolderResource\Pages;
use App\Models\ArchiveFolder;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

class ArchiveFolderResource extends Resource
{
    protected static ?string $model = ArchiveFolder::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Arsip';

    public static function getPluralModelLabel(): string
    {
        return 'Folder Arsip';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Folder Arsip';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama Folder')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('files')
                    ->label('Berkas Arsip')
                    ->multiple()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->itemPanelAspectRatio(1.25)
                    ->imagePreviewHeight('120')
                    ->helperText('Berkas ditampilkan dalam kisi agar mudah ditinjau dan diatur saat jumlahnya banyak.')
                    ->storeFileNamesIn('file_names')
                    ->deleteUploadedFileUsing(static function (mixed $file): void {
                        if (is_string($file)) {
                            Storage::disk('public_storage')->delete($file);
                        }
                    })
                    ->directory(fn (Get $get): string => 'arsip/'.(Str::slug((string) $get('name')) ?: 'arsip'))
                    ->disk('public_storage')
                    ->visibility('public')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-powerpoint',
                        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                        'application/zip',
                        'text/plain',
                        'text/csv',
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'video/mp4',
                    ])
                    ->maxSize(20480)
                    ->maxFiles(100)
                    ->columnSpanFull(),
                KeyValue::make('file_names')
                    ->label('Nama Berkas di Pratinjau')
                    ->keyLabel('Berkas')
                    ->valueLabel('Nama pratinjau')
                    ->helperText('Ubah nama di sini; nama pada kartu pratinjau akan mengikuti perubahan ini.')
                    ->editableKeys(false)
                    ->addable(false)
                    ->deletable(false)
                    ->extraAttributes(['class' => 'archive-file-names'])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Folder')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(100)
                    ->wrap(),
                TextColumn::make('files')
                    ->label('Jumlah Berkas')
                    ->state(fn (ArchiveFolder $record): int => \count($record->files ?? [])),
                TextColumn::make('links_count')
                    ->label('Tautan')
                    ->counts('links'),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArchiveFolders::route('/'),
            'create' => Pages\CreateArchiveFolder::route('/create'),
            'edit' => Pages\EditArchiveFolder::route('/{record}/edit'),
        ];
    }
}

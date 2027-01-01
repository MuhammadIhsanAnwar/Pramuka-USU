<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\GalleryFolderResource\Pages;
use App\Models\GalleryFolder;
use App\Services\EmailNotificationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class GalleryFolderResource extends Resource
{
    protected static ?string $model = GalleryFolder::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Galeri';

    public static function getPluralModelLabel(): string
    {
        return 'Folder Galeri';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Folder Galeri';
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
                TextColumn::make('images_count')
                    ->label('Jumlah Foto')
                    ->counts('images'),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Action::make('uploadImages')
                    ->label('Tambah Foto')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->schema(static function (GalleryFolder $record): array {
                        $directory = 'galeri/'.(Str::slug($record->name) ?: 'folder-'.$record->getKey());

                        return [
                            FileUpload::make('images')
                                ->label('Foto')
                                ->image()
                                ->multiple()
                                ->reorderable()
                                ->directory($directory)
                                ->disk('public_storage')
                                ->visibility('public')
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->maxSize(4096)
                                ->maxFiles(100)
                                ->required(),
                            Textarea::make('description')
                                ->label('Deskripsi')
                                ->rows(3),
                        ];
                    })
                    ->action(function (GalleryFolder $record, array $data): void {
                        $imageNumber = $record->images()->count() + 1;

                        foreach ($data['images'] as $imagePath) {
                            $record->images()->create([
                                'title' => "{$record->name} {$imageNumber}",
                                'album' => $record->name,
                                'image_path' => $imagePath,
                                'description' => $data['description'] ?? null,
                                'uploaded_by' => Filament::auth()->id(),
                            ]);

                            $imageNumber++;
                        }

                        app(EmailNotificationService::class)->notifyMembers(
                            'Galeri',
                            $record->name,
                            ['Foto baru ditambahkan: '.count($data['images'])],
                            route('gallery.index'),
                        );
                    })
                    ->successNotificationTitle('Foto galeri berhasil ditambahkan'),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryFolders::route('/'),
            'create' => Pages\CreateGalleryFolder::route('/create'),
            'edit' => Pages\EditGalleryFolder::route('/{record}/edit'),
        ];
    }
}

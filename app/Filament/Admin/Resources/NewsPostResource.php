<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\NewsPostResource\Pages;
use App\Models\NewsPost;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class NewsPostResource extends Resource
{
    protected static ?string $model = NewsPost::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Berita';

    public static function getPluralModelLabel(): string
    {
        return 'Berita';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Berita';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('news_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draf',
                        'publish' => 'Terbit',
                    ])
                    ->required()
                    ->default('draft'),
                FileUpload::make('thumbnail_path')
                    ->label('Foto Sampul')
                    ->image()
                    ->directory('berita')
                    ->disk('public')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(10240)
                    ->required(),
                FileUpload::make('image_paths')
                    ->label('Foto Tambahan')
                    ->image()
                    ->multiple()
                    ->maxFiles(4)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->directory('berita')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(10240)
                    ->helperText('Unggah hingga 4 foto tambahan. Maksimal 5 foto termasuk foto sampul.'),
                DateTimePicker::make('published_at')
                    ->label('Tanggal Terbit')
                    ->timezone('Asia/Jakarta')
                    ->seconds(false)
                    ->displayFormat('d M Y H:i'),
                TextInput::make('excerpt')
                    ->label('Ringkasan')
                    ->columnSpanFull()
                    ->maxLength(500),
                RichEditor::make('content')
                    ->label('Isi Berita')
                    ->columnSpanFull()
                    ->enableToolbarButtons(['alignJustify'])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_path')
                    ->label('Foto Sampul')
                    ->extraImgAttributes(['loading' => 'lazy', 'decoding' => 'async'])
                    ->square(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'gray' => 'draft',
                        'success' => 'publish',
                    ])
                    ->formatStateUsing(fn (?string $state): ?string => match ($state) {
                        'draft' => 'Draf',
                        'publish' => 'Terbit',
                        default => $state,
                    }),
                TextColumn::make('author.name')
                    ->label('Penulis'),
                TextColumn::make('published_at')
                    ->label('Tanggal Terbit')
                    ->dateTime('d F Y H:i:s')
                    ->sortable(),
                TextColumn::make('viewer_count')
                    ->label('Jumlah Pengunjung')
                    ->sortable(),
            ])
            ->columnManager(false)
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
            'index' => Pages\ListNewsPosts::route('/'),
            'create' => Pages\CreateNewsPost::route('/create'),
            'edit' => Pages\EditNewsPost::route('/{record}/edit'),
        ];
    }
}

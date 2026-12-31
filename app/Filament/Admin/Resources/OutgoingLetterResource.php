<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OutgoingLetterResource\Pages;
use App\Models\OutgoingLetter;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class OutgoingLetterResource extends Resource
{
    protected static ?string $model = OutgoingLetter::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Kegiatan';

    protected static ?string $navigationLabel = 'Surat Keluar';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                DatePicker::make('issued_at')
                    ->label('Tanggal Dikeluarkan')
                    ->required(),
                Select::make('letter_type')
                    ->label('Jenis Surat')
                    ->options(OutgoingLetter::TYPES)
                    ->default('surat_dinas')
                    ->live()
                    ->required(),
                TextInput::make('number')
                    ->label('Nomor')
                    ->required()
                    ->maxLength(255),
                TextInput::make('classification')
                    ->label('Klasifikasi')
                    ->maxLength(255)
                    ->visible(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan')
                    ->required(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan'),
                TextInput::make('attachment')
                    ->label('Lampiran')
                    ->maxLength(255)
                    ->visible(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan')
                    ->required(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan'),
                Textarea::make('subject')
                    ->label('Perihal')
                    ->rows(3)
                    ->visible(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan')
                    ->required(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan'),
                TextInput::make('destination')
                    ->label('Tujuan')
                    ->maxLength(255)
                    ->visible(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan')
                    ->required(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan'),
                Textarea::make('notes')
                    ->label('Keterangan')
                    ->rows(3)
                    ->visible(fn (Get $get): bool => $get('letter_type') !== 'surat_keputusan')
                    ->columnSpanFull(),
                Textarea::make('about')
                    ->label('Tentang')
                    ->rows(3)
                    ->visible(fn (Get $get): bool => $get('letter_type') === 'surat_keputusan')
                    ->required(fn (Get $get): bool => $get('letter_type') === 'surat_keputusan')
                    ->columnSpanFull(),
                FileUpload::make('file_path')
                    ->label('Upload Surat')
                    ->directory('surat_keluar')
                    ->disk('local')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->maxSize(4096)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->columnSpanFull(),
                Select::make('notification_audience')
                    ->label('Kirim Pemberitahuan')
                    ->options(OutgoingLetter::NOTIFICATION_AUDIENCES)
                    ->default('none')
                    ->live()
                    ->required(),
                Select::make('notification_user_ids')
                    ->label('Pengguna Penerima')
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
                    ->visible(fn (Get $get): bool => $get('notification_audience') === 'specific')
                    ->required(fn (Get $get): bool => $get('notification_audience') === 'specific'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('issued_at', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->sortable(),
                TextColumn::make('issued_at')
                    ->label('Tanggal Dikeluarkan')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('letter_type')
                    ->label('Jenis Surat')
                    ->formatStateUsing(fn (string $state): string => OutgoingLetter::TYPES[$state] ?? $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('number')
                    ->label('Nomor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('classification')
                    ->label('Klasifikasi'),
                TextColumn::make('attachment')
                    ->label('Lampiran'),
                TextColumn::make('subject')
                    ->label('Perihal/Tentang')
                    ->state(fn (OutgoingLetter $record): ?string => $record->letter_type === 'surat_keputusan'
                        ? $record->about
                        : $record->subject)
                    ->wrap(),
                TextColumn::make('destination')
                    ->label('Tujuan'),
                TextColumn::make('notes')
                    ->label('Keterangan')
                    ->wrap(),
                TextColumn::make('file_path')
                    ->label('File Surat')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Unduh File' : 'Tidak ada file')
                    ->url(fn (OutgoingLetter $record): ?string => filled($record->file_path)
                        ? route('surat-keluar.file', $record)
                        : null)
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListOutgoingLetters::route('/'),
            'create' => Pages\CreateOutgoingLetter::route('/create'),
            'edit' => Pages\EditOutgoingLetter::route('/{record}/edit'),
        ];
    }
}

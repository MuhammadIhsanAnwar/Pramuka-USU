<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PresensiSessionResource\Pages;
use App\Models\PresensiSession;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PresensiSessionResource extends Resource
{
    protected static ?string $model = PresensiSession::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Kegiatan';

    protected static ?string $navigationLabel = 'Presensi';

    public static function getPluralModelLabel(): string
    {
        return 'Presensi';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Presensi';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Detail Presensi')->schema([
                    TextInput::make('name')
                        ->label('Nama Kegiatan')
                        ->required()
                        ->maxLength(255),
                    Select::make('event_type')
                        ->label('Jenis Kegiatan')
                        ->options(['internal' => 'Internal', 'external' => 'Eksternal'])
                        ->default('internal')
                        ->live()
                        ->required(),
                    ToggleButtons::make('target_type')
                        ->label('Sasaran Kegiatan')
                        ->options([
                            'peserta_didik' => 'Peserta Didik',
                            'pembina' => 'Pembina',
                            'all' => 'Keduanya',
                        ])
                        ->default('all')
                        ->inline()
                        ->extraAttributes(['class' => 'presensi-target-toggle'])
                        ->required()
                        ->rules(['in:peserta_didik,pembina,all'])
                        ->helperText('Pilih jenis anggota yang dapat melakukan dan dicatat dalam presensi.'),
                    TextInput::make('organizer')
                        ->label('Penyelenggara')
                        ->maxLength(255),
                    RichEditor::make('description')
                        ->label('Deskripsi')
                        ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link'])
                        ->nullable(),
                    TextInput::make('location')
                        ->label('Lokasi Kegiatan')
                        ->maxLength(255)
                        ->nullable(),
                    DateTimePicker::make('agenda_starts_at')
                        ->label('Waktu Mulai Agenda')
                        ->timezone('Asia/Jakarta')
                        ->seconds(false)
                        ->displayFormat('d M Y H:i')
                        ->required(),
                    DateTimePicker::make('agenda_ends_at')
                        ->label('Waktu Selesai Agenda')
                        ->timezone('Asia/Jakarta')
                        ->seconds(false)
                        ->displayFormat('d M Y H:i')
                        ->nullable(),
                    DateTimePicker::make('starts_at')
                        ->label('Waktu Mulai Presensi')
                        ->timezone('Asia/Jakarta')
                        ->seconds(false)
                        ->displayFormat('d M Y H:i')
                        ->required(),
                    DateTimePicker::make('ends_at')
                        ->label('Waktu Selesai Presensi')
                        ->timezone('Asia/Jakarta')
                        ->seconds(false)
                        ->displayFormat('d M Y H:i')
                        ->required(),
                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'draft' => 'Draft',
                            'published' => 'Published',
                            'archived' => 'Archived',
                        ])
                        ->default('draft')
                        ->required(),
                ])->columnSpan(2),
                Section::make('Lokasi GPS dan Radius Presensi')->schema([
                    TextInput::make('latitude')
                        ->label('Latitude')
                        ->numeric()
                        ->minValue(-90)
                        ->maxValue(90)
                        ->extraInputAttributes(['data-presensi-location-latitude' => 'true'])
                        ->required(),
                    TextInput::make('longitude')
                        ->label('Longitude')
                        ->numeric()
                        ->minValue(-180)
                        ->maxValue(180)
                        ->extraInputAttributes(['data-presensi-location-longitude' => 'true'])
                        ->required(),
                    TextInput::make('radius')
                        ->label('Radius (meter)')
                        ->numeric()
                        ->minValue(1)
                        ->extraInputAttributes(['data-presensi-location-radius' => 'true'])
                        ->default(500)
                        ->required(),
                    Html::make(fn (): string => view('filament.admin.components.presensi-location-picker')->render())
                        ->columnSpanFull(),
                ])->columnSpan(2),
                Section::make('Token QR Presensi')->schema([
                    TextInput::make('qr_token')
                        ->label('Token QR Presensi')
                        ->disabled()
                        ->nullable(),
                    Html::make(fn (): string => view('filament.admin.presensi-session-qr-placeholder')->render())
                        ->columnSpanFull(),
                ])->columnSpan(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Kegiatan')->searchable()->sortable(),
                TextColumn::make('agenda.type')
                    ->label('Jenis Kegiatan')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'internal' => 'Internal',
                        'external' => 'Eksternal',
                        default => '-',
                    })
                    ->badge(),
                TextColumn::make('agenda.organizer')->label('Penyelenggara')->placeholder('-')->wrap(),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->state(fn (PresensiSession $record): ?string => $record->location ?: $record->agenda?->location)
                    ->placeholder('-')
                    ->wrap(),
                TextColumn::make('target_type')
                    ->label('Sasaran')
                    ->state(fn (PresensiSession $record): string => $record->targetTypeLabel()),
                TextColumn::make('waktu_kegiatan')
                    ->label('Waktu Kegiatan')
                    ->state(fn (PresensiSession $record): string => collect([
                        $record->agenda?->starts_at?->format('d/m/Y H:i'),
                        $record->agenda?->ends_at?->format('d/m/Y H:i'),
                    ])->filter()->join(' – ') ?: '-')
                    ->wrap(),
                TextColumn::make('waktu_presensi')
                    ->label('Waktu Presensi')
                    ->state(fn (PresensiSession $record): string => collect([
                        $record->starts_at?->format('d/m/Y H:i'),
                        $record->ends_at?->format('d/m/Y H:i'),
                    ])->filter()->join(' – ') ?: '-')
                    ->wrap(),
                BadgeColumn::make('status')
                    ->label('Status Presensi')
                    ->colors(['gray' => 'draft', 'success' => 'published', 'warning' => 'archived'])
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'draft' => 'Draf',
                        'published' => 'Dipublikasikan',
                        'archived' => 'Arsip',
                        default => $state ?? '-',
                    }),
                TextColumn::make('radius')->label('Radius')->suffix(' m')->numeric(),
            ])
            ->actions([
                ViewAction::make(),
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
            'index' => Pages\ListPresensiSessions::route('/'),
            'create' => Pages\CreatePresensiSession::route('/create'),
            'edit' => Pages\EditPresensiSession::route('/{record}/edit'),
            'view' => Pages\ViewPresensiSession::route('/{record}/view'),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources;

use App\Enums\UserKind;
use App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;
use App\Models\HeregistrationCampaign;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use UnitEnum;

class HeregistrationCampaignResource extends Resource
{
    protected static ?string $model = HeregistrationCampaign::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?string $navigationLabel = 'Heregistrasi';

    protected static ?int $navigationSort = 3;

    public static function getPluralModelLabel(): string
    {
        return 'Heregistrasi';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Heregistrasi';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama Heregistrasi')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                DateTimePicker::make('opens_at')
                    ->label('Mulai Heregistrasi')
                    ->timezone('Asia/Jakarta')
                    ->seconds(false)
                    ->displayFormat('d M Y H:i')
                    ->required(),
                DateTimePicker::make('deadline_at')
                    ->label('Batas Akhir')
                    ->timezone('Asia/Jakarta')
                    ->seconds(false)
                    ->displayFormat('d M Y H:i')
                    ->required()
                    ->rules(['after:opens_at']),
                ToggleButtons::make('target_type')
                    ->label('Jenis Sasaran')
                    ->options([
                        UserKind::PesertaDidik->value => 'Peserta Didik',
                        UserKind::Pembina->value => 'Pembina',
                    ])
                    ->default(UserKind::PesertaDidik->value)
                    ->inline()
                    ->live()
                    ->required()
                    ->rules(['in:peserta_didik,pembina'])
                    ->afterStateUpdated(fn (Set $set) => $set('target_user_ids', []))
                    ->helperText('Satu jadwal heregistrasi menargetkan satu jenis anggota.')
                    ->columnSpanFull(),
                Toggle::make('target_all')
                    ->label(fn (Get $get): string => 'Sasaran untuk seluruh '.self::targetTypeLabel($get('target_type')))
                    ->default(true)
                    ->live()
                    ->helperText(fn (Get $get): string => 'Aktif: semua '.self::targetTypeLabel($get('target_type')).' aktif menjadi sasaran. Nonaktif: pilih akun '.self::targetTypeLabel($get('target_type')).' tertentu.')
                    ->columnSpanFull(),
                CheckboxList::make('target_user_ids')
                    ->label(fn (Get $get): string => 'Pilih '.self::targetTypeLabel($get('target_type')))
                    ->options(fn (Get $get): array => User::query()
                        ->active()
                        ->where('jenis_user', self::targetUserKind($get('target_type')))
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->bulkToggleable()
                    ->columns(['default' => 1, 'sm' => 2])
                    ->extraAttributes(['class' => 'max-h-72 overflow-y-auto'])
                    ->visible(fn (Get $get): bool => ! $get('target_all'))
                    ->required(fn (Get $get): bool => ! $get('target_all'))
                    ->helperText(fn (Get $get): string => 'Pilih satu atau beberapa akun '.self::targetTypeLabel($get('target_type')).' yang menjadi sasaran.')
                    ->columnSpanFull(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount(['targetUsers', 'submissions']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Heregistrasi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('opens_at')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('deadline_at')
                    ->label('Batas Akhir')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('target_all')
                    ->label('Sasaran')
                    ->badge()
                    ->formatStateUsing(fn (bool $state, HeregistrationCampaign $record): string => $state
                        ? 'Semua '.$record->targetTypeLabel()
                        : 'Akun '.$record->targetTypeLabel().' tertentu'),
                TextColumn::make('target_users_count')
                    ->label('Jumlah Sasaran')
                    ->numeric(),
                TextColumn::make('submissions_count')
                    ->label('Sudah Heregistrasi')
                    ->numeric(),
            ])
            ->actions([
                Action::make('progress')
                    ->label('Lihat Status')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->modalHeading('Status Heregistrasi')
                    ->modalWidth('5xl')
                    ->modalContent(fn (HeregistrationCampaign $record) => view(
                        'filament.admin.heregistration-progress',
                        [
                            'campaign' => $record,
                            'users' => $record->targetUsers()
                                ->with([
                                    'heregistrationSubmissions' => fn (HasMany $query) => $query
                                        ->where('campaign_id', $record->getKey()),
                                ])
                                ->orderBy('name')
                                ->get(),
                        ],
                    ))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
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
            'index' => Pages\ListHeregistrationCampaigns::route('/'),
            'create' => Pages\CreateHeregistrationCampaign::route('/create'),
            'edit' => Pages\EditHeregistrationCampaign::route('/{record}/edit'),
        ];
    }

    private static function targetTypeLabel(mixed $targetType): string
    {
        return $targetType === UserKind::Pembina->value ? 'Pembina' : 'Peserta Didik';
    }

    private static function targetUserKind(mixed $targetType): string
    {
        return $targetType === UserKind::Pembina->value
            ? UserKind::Pembina->value
            : UserKind::PesertaDidik->value;
    }
}

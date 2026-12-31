<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\Concerns\HasEmailNotificationFields;
use App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages;
use App\Models\HeregistrationCampaign;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class HeregistrationCampaignResource extends Resource
{
    use HasEmailNotificationFields;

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
                    ->required(),
                DateTimePicker::make('deadline_at')
                    ->label('Batas Akhir')
                    ->required()
                    ->rules(['after:opens_at']),
                Toggle::make('target_all')
                    ->label('Sasaran untuk seluruh Peserta Didik')
                    ->default(true)
                    ->live()
                    ->helperText('Aktif: semua Peserta Didik aktif menjadi sasaran. Nonaktif: pilih akun Peserta Didik tertentu.')
                    ->columnSpanFull(),
                Select::make('target_user_ids')
                    ->label('Pilih Peserta Didik')
                    ->multiple()
                    ->searchable()
                    ->options(fn (): array => User::query()
                        ->active()
                        ->pesertaDidik()
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->visible(fn (Get $get): bool => ! $get('target_all'))
                    ->required(fn (Get $get): bool => ! $get('target_all'))
                    ->helperText('Pilih satu atau beberapa akun Peserta Didik yang menjadi sasaran.')
                    ->columnSpanFull(),
                ...static::emailNotificationFields(),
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
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Semua Peserta Didik' : 'Akun Tertentu'),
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
                    ->modalContent(fn (HeregistrationCampaign $record) => view(
                        'filament.admin.heregistration-progress',
                        [
                            'campaign' => $record,
                            'students' => $record->targetUsers()
                                ->with([
                                    'heregistrationSubmissions' => fn (Builder $query): Builder => $query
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
}

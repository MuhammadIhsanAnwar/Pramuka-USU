<?php

namespace App\Filament\Admin\Resources\GoogleForms;

use App\Filament\Admin\Resources\GoogleForms\Pages\CreateGoogleForm;
use App\Filament\Admin\Resources\GoogleForms\Pages\EditGoogleForm;
use App\Filament\Admin\Resources\GoogleForms\Pages\ListGoogleForms;
use App\Models\GoogleForm;
use App\Rules\GoogleFormsUrl;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class GoogleFormResource extends Resource
{
    protected static ?string $model = GoogleForm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Forms';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    public static function getModelLabel(): string
    {
        return 'Form';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Forms';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama Forms')
                    ->required()
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Status')
                    ->helperText('Status dapat diubah manual; Forms akan dinonaktifkan otomatis setelah waktu berakhir.')
                    ->default(true)
                    ->onColor('success')
                    ->offColor('gray'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->maxLength(500)
                    ->nullable()
                    ->columnSpanFull(),
                TextInput::make('google_forms_url')
                    ->label('Google Forms URL')
                    ->url()
                    ->required()
                    ->rules([new GoogleFormsUrl])
                    ->maxLength(2048)
                    ->columnSpanFull(),
                DateTimePicker::make('starts_at')
                    ->label('Mulai Waktu Forms')
                    ->timezone('Asia/Jakarta')
                    ->seconds(false)
                    ->displayFormat('d M Y H:i')
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->label('Akhir Waktu Forms')
                    ->timezone('Asia/Jakarta')
                    ->seconds(false)
                    ->displayFormat('d M Y H:i')
                    ->rules(['after:starts_at'])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Forms')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->placeholder('—')
                    ->limit(80)
                    ->wrap(),
                TextColumn::make('google_forms_url')
                    ->label('Google Forms URL')
                    ->limit(45)
                    ->wrap(),
                TextColumn::make('starts_at')
                    ->label('Mulai Aktif')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Berakhir')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Status'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGoogleForms::route('/'),
            'create' => CreateGoogleForm::route('/create'),
            'edit' => EditGoogleForm::route('/{record}/edit'),
        ];
    }
}

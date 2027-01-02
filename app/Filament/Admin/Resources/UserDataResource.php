<?php

namespace App\Filament\Admin\Resources;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\UserDataResource\Pages;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use UnitEnum;

class UserDataResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?string $navigationLabel = 'Data Pengguna';

    public static function getPluralModelLabel(): string
    {
        return 'Data Pengguna';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Data Pengguna';
    }

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('qr_code_url')
                    ->label('Kode QR')
                    ->height(72)
                    ->width(72)
                    ->extraImgAttributes(['loading' => 'lazy', 'decoding' => 'async'])
                    ->toggleable(false)
                    ->url(fn (?string $state, $record): ?string => $record?->qr_code_url)
                    ->openUrlInNewTab(),
                ImageColumn::make('avatar_url')
                    ->label('Foto')
                    ->imageHeight(120)
                    ->imageWidth(90)
                    ->defaultImageUrl(fn (): string => asset('images/default-avatar.svg?v=2'))
                    ->extraImgAttributes(['style' => 'object-fit: cover', 'loading' => 'lazy', 'decoding' => 'async'])
                    ->url(fn (?string $state): ?string => $state)
                    ->openUrlInNewTab(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-akun'),
                TextColumn::make('jenis_user')
                    ->label('Jenis Pengguna')
                    ->badge()
                    ->formatStateUsing(fn ($state): ?string => $state ? ucwords(str_replace('_', ' ', is_string($state) ? $state : $state->value)) : null)
                    ->sortable(),
                TextColumn::make('whatsapp_number')
                    ->label('Nomor WhatsApp')
                    ->searchable()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('nickname')
                    ->label('Nama Panggilan')
                    ->searchable()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('gender')
                    ->label('Jenis Kelamin')
                    ->sortable()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('religion')
                    ->label('Agama')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('blood_type')
                    ->label('Golongan Darah')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('hobby')
                    ->label('Hobi')
                    ->limit(20)
                    ->wrap()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('siblings_count')
                    ->label('Jumlah Saudara')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('whatsapp_number')
                    ->label('WhatsApp')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'biodata'),
                TextColumn::make('residentialAddress.country')
                    ->label('Negara Domisili')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('residentialAddress.province')
                    ->label('Provinsi Domisili')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('residentialAddress.city')
                    ->label('Kota/Kabupaten Domisili')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('residentialAddress.district')
                    ->label('Kecamatan Domisili')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('residentialAddress.village')
                    ->label('Kelurahan/Desa Domisili')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('residentialAddress.street')
                    ->label('Jalan Domisili')
                    ->limit(30)
                    ->wrap()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('originAddress.country')
                    ->label('Negara Asal')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('originAddress.province')
                    ->label('Provinsi Asal')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('originAddress.city')
                    ->label('Kota/Kabupaten Asal')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('originAddress.district')
                    ->label('Kecamatan Asal')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('originAddress.village')
                    ->label('Kelurahan/Desa Asal')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('originAddress.street')
                    ->label('Jalan Asal')
                    ->limit(30)
                    ->wrap()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'alamat'),
                TextColumn::make('education_status')
                    ->label('Status Pendidikan')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'riwayat-pendidikan'),
                TextColumn::make('education_summary')
                    ->label('Riwayat Pendidikan')
                    ->state(fn (User $record): HtmlString => new HtmlString($record->educations
                        ->sortBy(function ($education): int {
                            $order = array_search($education->education_level, ['Sarjana', 'Magister', 'Doktor', 'Profesi'], true);

                            return $order === false ? 99 : $order;
                        })
                        ->map(function ($education): string {
                            $level = match ($education->education_level) {
                                'Sarjana' => 'S1',
                                'Magister' => 'S2',
                                'Doktor' => 'S3',
                                default => $education->education_level,
                            };
                            $details = collect([$education->kampus, $education->fakultas, $education->program_studi, $education->nim])
                                ->filter()
                                ->implode(' · ');

                            return '<div><strong>'.e($level).'</strong>'.(filled($details) ? '<br>'.e($details) : '').'</div>';
                        })
                        ->implode('')))
                    ->html()
                    ->wrap()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'riwayat-pendidikan'),
                TextColumn::make('job')
                    ->label('Pekerjaan')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pekerjaan'),
                TextColumn::make('workplace')
                    ->label('Instansi Tempat Bekerja')
                    ->limit(30)
                    ->wrap()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pekerjaan'),
                TextColumn::make('father.name')
                    ->label('Nama Ayah')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('father.status')
                    ->label('Status Ayah')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('father.phone')
                    ->label('HP Ayah')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('mother.name')
                    ->label('Nama Ibu')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('mother.status')
                    ->label('Status Ibu')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('mother.phone')
                    ->label('HP Ibu')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('guardianContact.name')
                    ->label('Nama Wali')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('guardianContact.status')
                    ->label('Status Wali')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('guardianContact.phone')
                    ->label('HP Wali')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'orang-tua'),
                TextColumn::make('satuan')
                    ->label('Satuan')
                    ->sortable()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('nta')
                    ->label('NTA')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('tahun_masuk_pramuka_usu')
                    ->label('Tahun Masuk Pramuka USU')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('nama_omantaru')
                    ->label('Nama Omantaru')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('golongan')
                    ->label('Golongan')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('tingkatan')
                    ->label('Tingkatan')
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                TextColumn::make('kta_path')
                    ->label('KTA Pramuka')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Lihat KTA' : '-')
                    ->url(fn (?string $state): ?string => filled($state) ? Storage::disk('public_storage')->url($state) : null)
                    ->openUrlInNewTab()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-pramuka'),
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->hidden(fn (?User $record): bool => Filament::auth()->id() === $record?->id)
                    ->disabled(fn (?User $record): bool => $record?->hasRole(RoleName::Admin->value))
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-akun'),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d F Y H:i:s')
                    ->sortable()
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-akun'),
            ])
            ->filters([
                SelectFilter::make('jenis_user')
                    ->label('Jenis Pengguna')
                    ->placeholder('Semua jenis pengguna')
                    ->native(false)
                    ->options([
                        UserKind::PesertaDidik->value => 'Peserta Didik',
                        UserKind::Pembina->value => 'Pembina',
                    ]),
            ])
            ->filtersLayout(FiltersLayout::Dropdown)
            ->filtersFormColumns(1)
            ->filtersFormWidth('md')
            ->filtersResetActionPosition(FiltersResetActionPosition::Footer)
            ->filtersResetAction(fn (Action $action): Action => $action
                ->icon('heroicon-o-x-mark'))
            ->filtersTriggerAction(fn (Action $action): Action => $action
                ->iconButton()
                ->label('Filter')
                ->tooltip('Filter')
                ->icon('heroicon-o-funnel')
                ->color('gray'))
            ->columnManager(false)
            ->actions([
                EditAction::make()
                    ->url(fn (User $record): string => UserResource::getUrl('edit', ['record' => $record]))
                    ->visible(fn (HasTable $livewire): bool => $livewire->activeTab === 'data-akun'),
                DeleteAction::make()
                    ->modalDescription('Akun akan diarsipkan. Riwayat presensi, agenda, berita, dan data terkait tetap disimpan.')
                    ->visible(fn (HasTable $livewire, User $record): bool => $livewire->activeTab === 'data-akun' && ! $record->hasRole(RoleName::Admin->value)),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserData::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'educations',
            'residentialAddress',
            'originAddress',
            'father',
            'mother',
            'guardianContact',
        ]);
    }
}

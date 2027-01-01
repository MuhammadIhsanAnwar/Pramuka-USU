<?php

namespace App\Filament\User\Pages;

use App\Enums\UserKind;
use App\Models\User;
use App\Services\PostalCodeLookupService;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Components\TextInput\Actions\HidePasswordAction;
use Filament\Forms\Components\TextInput\Actions\ShowPasswordAction;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditProfile extends BaseEditProfile
{
    protected static ?string $title = 'Profil';

    protected string $view = 'filament.user.pages.edit-profile';

    public string $activeProfileTab = 'biodata';

    /** @var array<string, array<int, array{id: string, village: string, district: string, city: string, province: string}>> */
    public array $postalCodeResults = [];

    protected function getPasswordFormComponent(): Component
    {
        return $this->stylePasswordRevealActions(parent::getPasswordFormComponent());
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return $this->stylePasswordRevealActions(parent::getPasswordConfirmationFormComponent());
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        return $this->stylePasswordRevealActions(parent::getCurrentPasswordFormComponent());
    }

    private function stylePasswordRevealActions(Component $component): Component
    {
        if (! $component instanceof TextInput) {
            return $component;
        }

        $attributes = [
            'class' => 'rounded-full text-white shadow-sm',
            'style' => 'display:inline-flex;width:2rem;height:2rem;align-items:center;justify-content:center;padding:0;border-radius:9999px;background-color:#3E271A;color:#fff;',
        ];

        return $component
            ->revealable()
            ->suffixActions([
                ShowPasswordAction::make()
                    ->color('primary')
                    ->extraAttributes($attributes, merge: true),
                HidePasswordAction::make()
                    ->color('primary')
                    ->extraAttributes($attributes, merge: true),
            ]);
    }

    private const TITLE_CASE_PROFILE_FIELDS = [
        'name',
        'nickname',
        'birth_place',
        'hobby',
        'job',
        'workplace',
        'domisili_country',
        'domisili_province',
        'domisili_city',
        'domisili_district',
        'domisili_village',
        'domisili_street',
        'asal_country',
        'asal_province',
        'asal_city',
        'asal_district',
        'asal_village',
        'asal_street',
        'kampus',
        'fakultas',
        'program_studi',
        'father_name',
        'mother_name',
        'guardian_name',
        'guardian_status',
        'jabatan',
        'nama_omantaru',
    ];

    private const PROFILE_TAB_SECTIONS = [
        'biodata' => 'Biodata',
        'alamat' => 'Alamat',
        'riwayat-pendidikan' => 'Riwayat Pendidikan',
        'orang-tua' => 'Orang Tua',
        'data-pramuka' => 'Data Pramuka',
        'data-pekerjaan' => 'Data Pekerjaan',
        'akun' => 'Akun',
    ];

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('profile_tabs')
                    ->livewireProperty('activeProfileTab')
                    ->persistTabInQueryString(null)
                    ->tabs([
                        'biodata' => Tab::make('Biodata')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'biodata' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Data Diri')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('data.name')
                                                    ->label('Nama dan Gelar')
                                                    ->required(fn (): bool => $this->activeProfileTab === 'biodata')
                                                    ->maxLength(255),
                                                TextInput::make('data.nickname')
                                                    ->label('Nama Panggilan')
                                                    ->placeholder('Contoh: Budi')
                                                    ->required(fn (): bool => $this->activeProfileTab === 'biodata')
                                                    ->maxLength(255),
                                                TextInput::make('data.email')
                                                    ->label('Email')
                                                    ->email()
                                                    ->disabled()
                                                    ->helperText('Email hanya bisa diubah oleh admin')
                                                    ->maxLength(255),
                                                TextInput::make('data.birth_place')->label('Tempat Lahir')->placeholder('Contoh: Kisaran')->required(fn (): bool => $this->activeProfileTab === 'biodata')->maxLength(255),
                                                DatePicker::make('data.birth_date')->label('Tanggal Lahir')->required(fn (): bool => $this->activeProfileTab === 'biodata'),
                                                Select::make('data.gender')->label('Jenis Kelamin')->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'])->required(fn (): bool => $this->activeProfileTab === 'biodata'),
                                                Select::make('data.religion')->label('Agama')->options(['Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Buddha' => 'Buddha', 'Konghucu' => 'Konghucu', 'Lainnya' => 'Lainnya'])->required(fn (): bool => $this->activeProfileTab === 'biodata'),
                                                Select::make('data.blood_type')->label('Golongan Darah')->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O', '-' => 'Tidak Tahu'])->required(fn (): bool => $this->activeProfileTab === 'biodata'),
                                                TextInput::make('data.hobby')->label('Hobi')->placeholder('Contoh: Memasak')->required(fn (): bool => $this->activeProfileTab === 'biodata')->maxLength(255),
                                                TextInput::make('data.siblings_count')->label('Jumlah Saudara')->placeholder('Contoh: 5')->required(fn (): bool => $this->activeProfileTab === 'biodata')->numeric(),
                                                TextInput::make('data.whatsapp_number')->label('Nomor WhatsApp')->placeholder('Contoh: 081234567890')->required(fn (): bool => $this->activeProfileTab === 'biodata')->tel()->maxLength(30),
                                                Select::make('data.marital_status')->label('Status Perkawinan')->options(['Belum Kawin' => 'Belum Kawin', 'Kawin' => 'Kawin', 'Duda' => 'Duda', 'Janda' => 'Janda'])->required(fn (): bool => $this->activeProfileTab === 'biodata'),
                                                FileUpload::make('avatar_path')
                                                    ->label('Upload Pas Foto')
                                                    ->markAsRequired(fn (): bool => $this->activeProfileTab === 'biodata')
                                                    ->helperText('Unggah pas foto ukuran 3x4 dengan latar putih, mengenakan seragam Pramuka lengkap tanpa tutup kepala. Maksimal ukuran file 5MB.')
                                                    ->image()
                                                    ->extraAttributes(['data-background-removal-field' => 'true'])
                                                    ->extraInputAttributes(['data-background-removal' => 'true'])
                                                    ->directory('foto_profil')
                                                    ->disk('public_storage')
                                                    ->visibility('public')
                                                    ->maxSize(5120)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static function (FileUpload $component, $file): string {
                                                        $name = $component->getRecord()?->name ?? 'user';

                                                        return sprintf('%s.%s', Str::slug($name), $file->getClientOriginalExtension());
                                                    }),
                                            ]),
                                    ]),
                            ]),
                        'alamat' => Tab::make('Alamat')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'alamat' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Domisili')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('data.domisili_country')
                                                ->label('Negara')
                                                ->placeholder('Contoh: Indonesia')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(255)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_country', $state);
                                                    }
                                                }),
                                            TextInput::make('data.domisili_province')
                                                ->label('Provinsi')
                                                ->placeholder('Contoh: Sumatera Utara')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(255)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_province', $state);
                                                    }
                                                }),
                                            TextInput::make('data.domisili_city')
                                                ->label('Kota / Kabupaten')
                                                ->placeholder('Contoh: Medan')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(255)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_city', $state);
                                                    }
                                                }),
                                            TextInput::make('data.domisili_district')
                                                ->label('Kecamatan')
                                                ->placeholder('Contoh: Medan Baru')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(255)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_district', $state);
                                                    }
                                                }),
                                            TextInput::make('data.domisili_village')
                                                ->label('Kelurahan / Desa')
                                                ->placeholder('Contoh: Merdeka')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(255)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_village', $state);
                                                    }
                                                }),
                                            TextInput::make('data.domisili_rt')
                                                ->label('RT')
                                                ->placeholder('Contoh: 012/000')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(10)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_rt', $state);
                                                    }
                                                }),
                                            TextInput::make('data.domisili_rw')
                                                ->label('RW')
                                                ->placeholder('Contoh: 002/000')
                                                ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                                ->maxLength(10)
                                                ->reactive()
                                                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                    if ($get('data.same_as_domisili')) {
                                                        $set('data.asal_rw', $state);
                                                    }
                                                }),
                                            $this->postalCodeInput('domisili'),
                                            $this->postalCodeChoice('domisili'),
                                        ]),
                                        TextInput::make('data.domisili_street')
                                            ->label('Jalan')
                                            ->placeholder('Contoh: Jalan Suka Baru Nomor 18')
                                            ->required(fn (): bool => $this->activeProfileTab === 'alamat')
                                            ->maxLength(255)
                                            ->reactive()
                                            ->afterStateUpdated(function (callable $set, $state, callable $get) {
                                                if ($get('data.same_as_domisili')) {
                                                    $set('data.asal_street', $state);
                                                }
                                            }),
                                    ]),
                                Section::make('Asal')
                                    ->schema([
                                        Checkbox::make('data.same_as_domisili')
                                            ->label('Samakan dengan Domisili')
                                            ->reactive()
                                            ->extraInputAttributes(['class' => 'samakan-domisili-checkbox'])
                                            ->afterStateUpdated(function (callable $set, $state) {
                                                if ($state) {
                                                    $currentState = $this->form->getState();
                                                    foreach (['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street'] as $attr) {
                                                        $set('data.asal_'.$attr, data_get($currentState, 'data.domisili_'.$attr));
                                                    }
                                                }
                                            }),
                                        Grid::make(3)->schema([
                                            TextInput::make('data.asal_country')
                                                ->label('Negara')
                                                ->placeholder('Contoh: Indonesia')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(255)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            TextInput::make('data.asal_province')
                                                ->label('Provinsi')
                                                ->placeholder('Contoh: Sumatera Utara')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(255)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            TextInput::make('data.asal_city')
                                                ->label('Kota / Kabupaten')
                                                ->placeholder('Contoh: Medan')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(255)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            TextInput::make('data.asal_district')
                                                ->label('Kecamatan')
                                                ->placeholder('Contoh: Medan Baru')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(255)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            TextInput::make('data.asal_village')
                                                ->label('Kelurahan / Desa')
                                                ->placeholder('Contoh: Merdeka')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(255)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            TextInput::make('data.asal_rt')
                                                ->label('RT')
                                                ->placeholder('Contoh: 012/000')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(10)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            TextInput::make('data.asal_rw')
                                                ->label('RW')
                                                ->placeholder('Contoh: 002/000')
                                                ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                                ->maxLength(10)
                                                ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                            $this->postalCodeInput('asal'),
                                            $this->postalCodeChoice('asal'),
                                        ]),
                                        TextInput::make('data.asal_street')
                                            ->label('Jalan')
                                            ->placeholder('Contoh: Jalan Suka Baru Nomor 18')
                                            ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat' && ! $get('data.same_as_domisili'))
                                            ->maxLength(255)
                                            ->disabled(fn (Get $get): bool => $get('data.same_as_domisili')),
                                    ]),
                            ]),
                        'riwayat-pendidikan' => Tab::make('Riwayat Pendidikan')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'riwayat-pendidikan' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Pendidikan')
                                    ->schema([
                                        Select::make('data.education_status')->label('Status')->options(['Mahasiswa' => 'Mahasiswa', 'Alumni' => 'Alumni', 'Bukan Mahasiswa' => 'Bukan Mahasiswa'])->required(fn (): bool => $this->activeProfileTab === 'riwayat-pendidikan')->reactive(),
                                        $this->educationHistoryRepeater('data.education_sarjana', 'Sarjana/ Diploma'),
                                        $this->educationHistoryRepeater('data.education_magister', 'Magister'),
                                        $this->educationHistoryRepeater('data.education_doktor', 'Doktor'),
                                        $this->educationHistoryRepeater('data.education_profesi', 'Profesi'),
                                    ]),
                            ]),
                        'orang-tua' => Tab::make('Orang Tua')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'orang-tua' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Ayah')->schema([
                                    TextInput::make('data.father_name')->label('Nama')->required(fn (): bool => $this->activeProfileTab === 'orang-tua' && $this->requiresParentDetails())->maxLength(255),
                                    Select::make('data.father_status')->label('Status')->options(['Hidup' => 'Hidup', 'Meninggal' => 'Meninggal'])->required(fn (): bool => $this->activeProfileTab === 'orang-tua' && $this->requiresParentDetails()),
                                    TextInput::make('data.father_phone')->label('Nomor Telepon')->placeholder('Contoh: 081234567890')->required(fn (): bool => $this->activeProfileTab === 'orang-tua' && $this->requiresParentDetails())->tel()->maxLength(30),
                                ]),
                                Section::make('Ibu')->schema([
                                    TextInput::make('data.mother_name')->label('Nama')->required(fn (): bool => $this->activeProfileTab === 'orang-tua' && $this->requiresParentDetails())->maxLength(255),
                                    Select::make('data.mother_status')->label('Status')->options(['Hidup' => 'Hidup', 'Meninggal' => 'Meninggal'])->required(fn (): bool => $this->activeProfileTab === 'orang-tua' && $this->requiresParentDetails()),
                                    TextInput::make('data.mother_phone')->label('Nomor Telepon')->placeholder('Contoh: 081234567890')->required(fn (): bool => $this->activeProfileTab === 'orang-tua' && $this->requiresParentDetails())->tel()->maxLength(30),
                                ]),
                                Section::make('Wali')->schema([
                                    TextInput::make('data.guardian_name')->label('Nama')->helperText('Opsional')->maxLength(255),
                                    TextInput::make('data.guardian_status')->label('Status')->placeholder('Contoh: Kakek/Nenek')->helperText('Opsional')->maxLength(255),
                                    TextInput::make('data.guardian_phone')->label('Nomor Telepon')->placeholder('Contoh: 081234567890')->helperText('Opsional')->tel()->maxLength(30),
                                ]),
                            ]),
                        'data-pramuka' => Tab::make('Data Pramuka')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'data-pramuka' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Pramuka')->schema([
                                    Select::make('data.satuan')->label('Satuan')->options([
                                        'Majelis Pembimbing Gugus Depan Gerakan Pramuka Kota Medan 08-137 dan 08-138' => 'Majelis Pembimbing Gugus Depan Gerakan Pramuka Kota Medan 08-137 dan 08-138',
                                        'Lembaga Pemeriksa Keuangan Gugus Depan' => 'Lembaga Pemeriksa Keuangan Gugus Depan',
                                        'Gugus Depan Gerakan Pramuka Kota Medan 08-137' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137',
                                        'Gugus Depan Gerakan Pramuka Kota Medan 08-138' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-138',
                                        'Racana Soetan Koemala Pontas' => 'Racana Soetan Koemala Pontas',
                                        'Racana Rasuna Said' => 'Racana Rasuna Said',
                                        'Ambalan Soetan Koemala Pontas' => 'Ambalan Soetan Koemala Pontas',
                                        'Ambalan Rasuna Said' => 'Ambalan Rasuna Said',
                                    ])->required(fn (): bool => $this->activeProfileTab === 'data-pramuka'),
                                    TextInput::make('data.jabatan')->label('Jabatan')->placeholder('Contoh: Anggota')->required(fn (): bool => $this->activeProfileTab === 'data-pramuka')->maxLength(255),
                                    TextInput::make('data.nta')->label('NTA')->placeholder('Contoh: 02.16.08.281107.0001')->required(fn (): bool => $this->activeProfileTab === 'data-pramuka')->maxLength(50),
                                    TextInput::make('data.tahun_masuk_pramuka_usu')->label('Tahun Masuk Pramuka USU')->placeholder('Contoh: 2025')->required(fn (): bool => $this->activeProfileTab === 'data-pramuka')->numeric(),
                                    TextInput::make('data.nama_omantaru')->label('Nama OMANTARU')->placeholder('Contoh: Widantara')->required(fn (): bool => $this->activeProfileTab === 'data-pramuka')->maxLength(255),
                                    Select::make('data.golongan')->label('Golongan')->options(['Pembina' => 'Pembina', 'Pandega' => 'Pandega', 'Penegak' => 'Penegak'])->required(fn (): bool => $this->activeProfileTab === 'data-pramuka'),
                                    Select::make('data.tingkatan')->label('Tingkatan')->options(['KPD' => 'KPD', 'KPL' => 'KPL', 'KMD' => 'KMD', 'KML' => 'KML', 'Calon Pandega' => 'Calon Pandega', 'Pandega' => 'Pandega', 'Pandega Garuda' => 'Pandega Garuda', 'Calon Penegak' => 'Calon Penegak', 'Penegak Bantara' => 'Penegak Bantara', 'Penegak Laksana' => 'Penegak Laksana', 'Penegak Garuda' => 'Penegak Garuda'])->required(fn (): bool => $this->activeProfileTab === 'data-pramuka'),
                                    FileUpload::make('data.kta_path')
                                        ->label('KTA Pramuka')
                                        ->helperText('Opsional. Jika diunggah, gunakan gambar KTA maksimal 5 MB. File disimpan otomatis ke folder KTA sesuai nama akun Anda.')
                                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                        ->maxSize(5120)
                                        ->disk('public_storage')
                                        ->directory('kta')
                                        ->visibility('public')
                                        ->live()
                                        ->openable()
                                        ->downloadable()
                                        ->getUploadedFileNameForStorageUsing(static function (FileUpload $component, TemporaryUploadedFile $file): string {
                                            $user = Auth::user();
                                            $name = $user instanceof User ? $user->name : ($component->getRecord()?->name ?? 'user');
                                            $userId = $user instanceof User ? $user->getKey() : 'user';
                                            $extension = match (strtolower((string) $file->getMimeType())) {
                                                'image/jpeg' => 'jpg',
                                                'image/png' => 'png',
                                                'image/webp' => 'webp',
                                                default => 'jpg',
                                            };

                                            return (Str::slug((string) $name) ?: 'user').'-'.$userId.'.'.$extension;
                                        })
                                        ->afterStateUpdated(function (FileUpload $component, mixed $state): void {
                                            $pendingFiles = array_filter(
                                                \Illuminate\Support\Arr::wrap($state),
                                                static fn (mixed $file): bool => $file instanceof TemporaryUploadedFile,
                                            );

                                            if ($pendingFiles !== []) {
                                                $component->saveUploadedFiles();

                                                return;
                                            }

                                            $paths = array_values(array_filter(
                                                \Illuminate\Support\Arr::wrap($component->getRawState()),
                                                static fn (mixed $path): bool => is_string($path) && filled($path),
                                            ));
                                            $path = end($paths);
                                            $user = Auth::user();

                                            if (! is_string($path) || ! ($user instanceof User) || $user->kta_path === $path) {
                                                return;
                                            }

                                            $oldPath = $user->kta_path;
                                            $user->forceFill(['kta_path' => $path])->save();

                                            if (filled($oldPath)) {
                                                $stillUsed = User::query()
                                                    ->where(fn ($query) => $query
                                                        ->where('kta_path', $oldPath)
                                                        ->orWhere('avatar_path', $oldPath))
                                                    ->exists();

                                                if (! $stillUsed) {
                                                    Storage::disk('public_storage')->delete($oldPath);
                                                }
                                            }
                                        }),
                                ]),
                            ]),
                        'data-pekerjaan' => Tab::make('Data Pekerjaan')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'data-pekerjaan' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Pekerjaan')
                                    ->schema([
                                        TextInput::make('data.job')
                                            ->label('Pekerjaan')
                                            ->placeholder('Contoh: Mahasiswa, Guru, atau Belum Bekerja')
                                            ->required(fn (): bool => $this->activeProfileTab === 'data-pekerjaan')
                                            ->maxLength(255),
                                        TextInput::make('data.workplace')
                                            ->label('Instansi Tempat Bekerja')
                                            ->placeholder('Contoh: Universitas Sumatera Utara atau nama perusahaan')
                                            ->required(fn (): bool => $this->activeProfileTab === 'data-pekerjaan')
                                            ->maxLength(255),
                                    ]),
                            ]),
                        'akun' => Tab::make('Akun')
                            ->extraAttributes(fn (): array => [
                                'class' => $this->activeProfileTab === 'akun' ? 'fi-active' : null,
                            ])
                            ->schema([
                                Section::make('Ubah Password')
                                    ->schema([
                                        $this->getPasswordFormComponent(),
                                        $this->getPasswordConfirmationFormComponent(),
                                        $this->getCurrentPasswordFormComponent(),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    /**
     * Save only the fields from the active tab section.
     * Called from Alpine.js via $wire.saveSection(tabName).
     */
    private function postalCodeInput(string $prefix): TextInput
    {
        return TextInput::make("data.{$prefix}_postal_code")
            ->label('Kode Pos')
            ->placeholder('Masukkan 5 digit kode pos')
            ->minLength(5)
            ->maxLength(5)
            ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat'
                && ($prefix !== 'asal' || ! $get('data.same_as_domisili')))
            ->rule('regex:/^\\d{5}$/')
            ->helperText('Wilayah dicari otomatis setelah 5 digit. Anda juga bisa menekan tombol cari.')
            ->live(debounce: 500)
            ->suffixAction(
                Action::make('lookupPostalCode')
                    ->label('Cari wilayah')
                    ->icon(new HtmlString('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>'))
                    ->color('primary')
                    ->tooltip('Cari wilayah berdasarkan kode pos')
                    ->action(fn (Get $get, Set $set) => $this->lookupPostalCode($prefix, $get("data.{$prefix}_postal_code"), $set, $get)),
            )
            ->afterStateUpdated(function (?string $state, Get $get, Set $set) use ($prefix): void {
                $this->postalCodeResults[$prefix] = [];

                if ($prefix === 'asal' && $get('data.same_as_domisili')) {
                    return;
                }

                if ($prefix === 'domisili' && $get('data.same_as_domisili')) {
                    $set('data.asal_postal_code', $state);
                }

                if (preg_match('/^\\d{5}$/D', (string) $state) === 1) {
                    $this->lookupPostalCode($prefix, $state, $set, $get);
                }
            })
            ->disabled(fn (Get $get): bool => $prefix === 'asal' && (bool) $get('data.same_as_domisili'));
    }

    private function postalCodeChoice(string $prefix): Select
    {
        return Select::make("data.{$prefix}_postal_code_village_choice")
            ->label('Pilih Kelurahan / Desa')
            ->placeholder('Pilih wilayah yang sesuai')
            ->options(fn (): array => collect($this->postalCodeResults[$prefix] ?? [])
                ->mapWithKeys(fn (array $row): array => [
                    $row['id'] => "{$row['village']} — {$row['district']}, {$row['city']}, {$row['province']}",
                ])
                ->all())
            ->searchable()
            ->visible(fn (): bool => count($this->postalCodeResults[$prefix] ?? []) > 1)
            ->required(fn (Get $get): bool => $this->activeProfileTab === 'alamat'
                && ($prefix !== 'asal' || ! $get('data.same_as_domisili'))
                && count($this->postalCodeResults[$prefix] ?? []) > 1)
            ->disabled(fn (Get $get): bool => $prefix === 'asal' && (bool) $get('data.same_as_domisili'))
            ->live()
            ->afterStateUpdated(function (?string $state, Get $get, Set $set) use ($prefix): void {
                $match = collect($this->postalCodeResults[$prefix] ?? [])
                    ->first(fn (array $row): bool => $row['id'] === (string) $state);

                if ($match === null) {
                    return;
                }

                $this->applyPostalCodeResult($prefix, $match, $set, $get);
            });
    }

    private function lookupPostalCode(string $prefix, ?string $postalCode, Set $set, Get $get): void
    {
        if (preg_match('/^\\d{5}$/D', (string) $postalCode) !== 1) {
            Notification::make()
                ->title('Kode pos harus terdiri dari 5 digit angka.')
                ->warning()
                ->send();

            return;
        }

        $this->postalCodeResults[$prefix] = [];

        if ($prefix === 'domisili' && $get('data.same_as_domisili')) {
            $set('data.asal_postal_code', $postalCode);
        }

        $results = app(PostalCodeLookupService::class)->lookup($postalCode);

        if ($results === null) {
            Notification::make()
                ->title('Layanan pencarian kode pos sedang tidak tersedia. Silakan isi wilayah secara manual.')
                ->warning()
                ->send();

            return;
        }

        if ($results === []) {
            Notification::make()
                ->title('Kode pos tidak ditemukan. Silakan isi wilayah secara manual.')
                ->warning()
                ->send();

            return;
        }

        if (count($results) > 1) {
            $this->postalCodeResults[$prefix] = $results;

            Notification::make()
                ->title('Kode pos memiliki beberapa kelurahan/desa. Pilih wilayah yang sesuai.')
                ->info()
                ->send();

            return;
        }

        $this->applyPostalCodeResult($prefix, $results[0], $set, $get);
    }

    /** @param array{id: string, village: string, district: string, city: string, province: string} $result */
    private function applyPostalCodeResult(string $prefix, array $result, Set $set, Get $get): void
    {
        foreach ([$prefix, ...($prefix === 'domisili' && $get('data.same_as_domisili') ? ['asal'] : [])] as $target) {
            $set("data.{$target}_country", 'Indonesia');
            $set("data.{$target}_village", $result['village']);
            $set("data.{$target}_district", $result['district']);
            $set("data.{$target}_city", $result['city']);
            $set("data.{$target}_province", $result['province']);
            $set("data.{$target}_postal_code_village_choice", null);
            $this->postalCodeResults[$target] = [];
        }
    }

    public function saveSection(?string $tab = null): void
    {
        $tab = Str::slug($tab ?? $this->activeProfileTab);
        $section = self::PROFILE_TAB_SECTIONS[$tab] ?? null;

        if ($section === null) {
            Notification::make()->title('Bagian profil tidak dikenali')->danger()->send();

            return;
        }

        $user = Auth::user();
        if (! $user instanceof User) {
            Notification::make()->title('Pengguna tidak ditemukan')->danger()->send();

            return;
        }

        // ---- AKUN (password only) ----
        if ($section === 'Akun') {
            $password = data_get($this->data, 'password');
            $passwordConfirmation = data_get($this->data, 'passwordConfirmation');
            $currentPassword = data_get($this->data, 'currentPassword');

            if (! filled($password) && ! filled($passwordConfirmation) && ! filled($currentPassword)) {
                Notification::make()->title('Tidak ada perubahan kata sandi')->warning()->send();

                return;
            }

            $v = Validator::make(
                [
                    'password' => $password,
                    'password_confirmation' => $passwordConfirmation,
                    'current_password' => $currentPassword,
                ],
                [
                    'password' => ['required', 'string', Password::default(), 'same:password_confirmation'],
                    'password_confirmation' => ['required'],
                    'current_password' => ['required'],
                ],
                [
                    'password.required' => 'Kata sandi baru harus diisi',
                    'password_confirmation.required' => 'Konfirmasi kata sandi harus diisi',
                    'current_password.required' => 'Kata sandi saat ini harus diisi',
                    'password.same' => 'Konfirmasi kata sandi tidak cocok',
                ]
            );

            if ($v->fails()) {
                Notification::make()->title($v->errors()->first())->danger()->send();

                return;
            }

            if (! Hash::check($currentPassword, $user->getAuthPassword())) {
                Notification::make()->title('Kata sandi saat ini salah')->danger()->send();

                return;
            }

            $user->password = Hash::make($password);
            $user->save();

            unset($this->data['password'], $this->data['passwordConfirmation'], $this->data['currentPassword']);
            Notification::make()->title('Kata sandi berhasil diperbarui')->success()->send();

            return;
        }

        // ---- OTHER SECTIONS ----
        $map = [
            'Biodata' => ['name', 'nickname', 'email', 'birth_place', 'birth_date', 'gender', 'religion', 'blood_type', 'hobby', 'siblings_count', 'whatsapp_number', 'marital_status', 'avatar_path'],
            'Data Pekerjaan' => ['job', 'workplace'],
            'Alamat' => ['domisili_country', 'domisili_province', 'domisili_city', 'domisili_district', 'domisili_village', 'domisili_rt', 'domisili_rw', 'domisili_postal_code', 'domisili_street', 'asal_country', 'asal_province', 'asal_city', 'asal_district', 'asal_village', 'asal_rt', 'asal_rw', 'asal_postal_code', 'asal_street', 'same_as_domisili'],
            'Riwayat Pendidikan' => ['education_status', 'education_sarjana', 'education_magister', 'education_doktor', 'education_profesi'],
            'Orang Tua' => ['father_name', 'father_status', 'father_phone', 'mother_name', 'mother_status', 'mother_phone', 'guardian_name', 'guardian_status', 'guardian_phone'],
            'Data Pramuka' => ['satuan', 'jabatan', 'nta', 'tahun_masuk_pramuka_usu', 'nama_omantaru', 'golongan', 'tingkatan', 'kta_path'],
        ];

        if (! isset($map[$section])) {
            Notification::make()->title('Bagian tidak dikenali')->danger()->send();

            return;
        }

        $state = $this->form->getState();
        $allData = data_get($state, 'data.data');
        $allData = \is_array($allData) ? $allData : data_get($state, 'data', []);

        if ($section === 'Biodata') {
            $allData['avatar_path'] = data_get($state, 'data.avatar_path')
                ?? data_get($state, 'avatar_path')
                ?? $user->getAttribute('avatar_path');
        }

        if ($section === 'Data Pramuka' && blank($allData['kta_path'] ?? null)) {
            $allData['kta_path'] = $user->getAttribute('kta_path');
        }

        $allowed = $map[$section];
        $sectionData = array_intersect_key($allData, array_flip($allowed));

        if (empty($sectionData)) {
            Notification::make()->title('Tidak ada data untuk disimpan')->warning()->send();

            return;
        }

        if ($section === 'Alamat' && ! empty($sectionData['same_as_domisili'])) {
            foreach (['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street'] as $attr) {
                $sectionData['asal_'.$attr] = $allData['domisili_'.$attr] ?? $sectionData['asal_'.$attr] ?? null;
            }
        }
        unset($sectionData['same_as_domisili']);

        // Per-section validation rules (only required fields for this section)
        $sectionRules = $this->getSectionRules($section, $allData);

        $v = Validator::make($sectionData, $sectionRules);
        if ($v->fails()) {
            Notification::make()->title($v->errors()->first())->danger()->send();

            return;
        }

        $sectionData = $v->validated();

        $sectionData = $this->capitalizeAllCapsProfileText($sectionData);
        $fileCleanupFailed = false;

        if ($section === 'Alamat' || $section === 'Orang Tua') {
            DB::transaction(function () use ($section, $sectionData, $user): void {
                if ($section === 'Alamat') {
                    $this->saveAddresses($user, $sectionData);

                    return;
                }

                $this->saveGuardians($user, $sectionData);
            });
        } elseif ($section === 'Riwayat Pendidikan') {
            DB::transaction(function () use ($sectionData, $user): void {
                $user->setAttribute('education_status', $sectionData['education_status']);
                $user->save();
                $this->saveEducationHistories($user, $sectionData);
            });
        } else {
            $replacedFilePaths = [];

            foreach (['avatar_path', 'kta_path'] as $fileAttribute) {
                if (! array_key_exists($fileAttribute, $sectionData)) {
                    continue;
                }

                $oldPath = $user->getAttribute($fileAttribute);

                if (filled($oldPath) && $oldPath !== $sectionData[$fileAttribute]) {
                    $replacedFilePaths[] = $oldPath;
                }
            }

            $user->fill($sectionData);
            $user->save();

            $disk = Storage::disk('public_storage');

            foreach (array_unique($replacedFilePaths) as $oldPath) {
                $isStillUsed = User::query()
                    ->where(fn ($query) => $query
                        ->where('avatar_path', $oldPath)
                        ->orWhere('kta_path', $oldPath))
                    ->exists();

                if ($isStillUsed) {
                    continue;
                }

                if ($disk->exists($oldPath) && ! $disk->delete($oldPath)) {
                    $fileCleanupFailed = true;
                }
            }
        }

        if ($fileCleanupFailed) {
            Notification::make()
                ->title('Data berhasil disimpan, tetapi file lama tidak dapat dihapus')
                ->warning()
                ->send();

            return;
        }

        Notification::make()->title('Berhasil disimpan')->success()->send();
    }

    private function capitalizeAllCapsProfileText(array $data): array
    {
        foreach ($data as $field => $value) {
            if (is_array($value)) {
                $data[$field] = $this->capitalizeAllCapsProfileText($value);

                continue;
            }

            if (! is_string($value) || ! in_array($field, self::TITLE_CASE_PROFILE_FIELDS, true)) {
                continue;
            }

            $lowercaseValue = Str::lower($value);

            if ($value === Str::upper($value) && $value !== $lowercaseValue) {
                $data[$field] = Str::title($lowercaseValue);
            }
        }

        return $data;
    }

    protected function saveAddresses(User $user, array $data): void
    {
        $fields = ['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street'];

        foreach (['domisili' => 'residence', 'asal' => 'origin'] as $prefix => $type) {
            $attributes = [];

            foreach ($fields as $field) {
                $attributes[$field] = $data[$prefix.'_'.$field] ?? null;
            }

            if ($type === 'origin' && collect($attributes)->every(fn (mixed $value): bool => blank($value))) {
                $user->addresses()->where('address_type', $type)->delete();

                continue;
            }

            $user->addresses()->updateOrCreate(['address_type' => $type], $attributes);
        }
    }

    protected function saveEducationHistories(User $user, array $data): void
    {
        $educationLevels = [
            'education_sarjana' => 'Sarjana',
            'education_magister' => 'Magister',
            'education_doktor' => 'Doktor',
            'education_profesi' => 'Profesi',
        ];
        $fields = ['nim', 'kampus', 'fakultas', 'program_studi'];

        foreach ($educationLevels as $field => $level) {
            if (! \array_key_exists($field, $data)) {
                continue;
            }

            $user->educations()->where('education_level', $level)->delete();

            foreach ($data[$field] ?? [] as $education) {
                $attributes = array_intersect_key($education, array_flip($fields));
                $attributes['education_level'] = $level;
                $user->educations()->create($attributes);
            }
        }
    }

    private function educationHistoryRepeater(string $statePath, string $level): Repeater
    {
        return Repeater::make($statePath)
            ->label('Pendidikan '.$level)
            ->visible(fn (Get $get): bool => $get('data.education_status') === 'Mahasiswa')
            ->schema([
                TextInput::make('nim')
                    ->label('NIM')
                    ->placeholder('Contoh: 251402044')
                    ->required()
                    ->maxLength(100),
                TextInput::make('kampus')
                    ->label('Kampus')
                    ->placeholder('Contoh: Universitas Sumatera Utara')
                    ->required()
                    ->maxLength(255),
                TextInput::make('fakultas')
                    ->label('Fakultas')
                    ->placeholder('Contoh: Ilmu Sosial dan Ilmu Politik')
                    ->required()
                    ->maxLength(255),
                TextInput::make('program_studi')
                    ->label('Program Studi')
                    ->placeholder('Contoh: Sosiologi')
                    ->required()
                    ->maxLength(255),
            ])
            ->columns(2)
            ->defaultItems(0)
            ->required(fn (Get $get): bool => $this->activeProfileTab === 'riwayat-pendidikan'
                && $statePath === 'data.education_sarjana'
                && $get('data.education_status') === 'Mahasiswa')
            ->minItems(fn (Get $get): ?int => $this->activeProfileTab === 'riwayat-pendidikan'
                && $statePath === 'data.education_sarjana'
                && $get('data.education_status') === 'Mahasiswa'
                    ? 1
                    : null)
            ->addActionLabel('Tambah Riwayat '.$level)
            ->reorderAction(function (Action $action): Action {
                return $action
                    ->label('Pindahkan riwayat pendidikan')
                    ->icon(new HtmlString('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v16m0-16-4 4m4-4 4 4m-4 12-4-4m4 4 4-4"/></svg>'))
                    ->color('primary');
            })
            ->deleteAction(function (Action $action): Action {
                return $action
                    ->label('Hapus riwayat pendidikan')
                    ->icon(new HtmlString('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>'))
                    ->color('primary');
            });
    }

    protected function saveGuardians(User $user, array $data): void
    {
        foreach (['father', 'mother', 'guardian'] as $type) {
            $attributes = [
                'name' => $data[$type.'_name'] ?? null,
                'status' => $data[$type.'_status'] ?? null,
                'phone' => $data[$type.'_phone'] ?? null,
            ];
            $addressField = $type.'_address';

            if (array_key_exists($addressField, $data)) {
                $attributes['address'] = $data[$addressField];
            }

            if (collect($attributes)->every(fn (mixed $value): bool => blank($value))) {
                $user->guardians()->where('guardian_type', $type)->delete();

                continue;
            }

            $user->guardians()->updateOrCreate(['guardian_type' => $type], $attributes);
        }
    }

    /**
     * Get per-section validation rules by field name.
     */
    protected function getSectionRules(string $section, array $allData): array
    {
        $rules = [];

        switch ($section) {
            case 'Biodata':
                $rules = [
                    'name' => ['required', 'string', 'max:255'],
                    'nickname' => ['required', 'string', 'max:255'],
                    'birth_place' => ['required', 'string', 'max:255'],
                    'birth_date' => ['required', 'date'],
                    'gender' => ['required', 'string'],
                    'religion' => ['required', 'string'],
                    'blood_type' => ['required', 'string'],
                    'hobby' => ['required', 'string', 'max:255'],
                    'siblings_count' => ['required', 'numeric'],
                    'whatsapp_number' => ['required', 'string', 'max:30'],
                    'marital_status' => ['required', 'string'],
                    'avatar_path' => ['required'],
                ];
                break;

            case 'Data Pekerjaan':
                $rules = [
                    'job' => ['required', 'string', 'max:255'],
                    'workplace' => ['required', 'string', 'max:255'],
                ];
                break;

            case 'Alamat':
                $rules = [
                    'domisili_country' => ['required', 'string', 'max:255'],
                    'domisili_province' => ['required', 'string', 'max:255'],
                    'domisili_city' => ['required', 'string', 'max:255'],
                    'domisili_district' => ['required', 'string', 'max:255'],
                    'domisili_village' => ['required', 'string', 'max:255'],
                    'domisili_rt' => ['required', 'string', 'max:10'],
                    'domisili_rw' => ['required', 'string', 'max:10'],
                    'domisili_postal_code' => ['required', 'string', 'regex:/^\\d{5}$/'],
                    'domisili_street' => ['required', 'string', 'max:255'],
                    'asal_country' => ['required', 'string', 'max:255'],
                    'asal_province' => ['required', 'string', 'max:255'],
                    'asal_city' => ['required', 'string', 'max:255'],
                    'asal_district' => ['required', 'string', 'max:255'],
                    'asal_village' => ['required', 'string', 'max:255'],
                    'asal_rt' => ['required', 'string', 'max:10'],
                    'asal_rw' => ['required', 'string', 'max:10'],
                    'asal_postal_code' => ['required', 'string', 'regex:/^\\d{5}$/'],
                    'asal_street' => ['required', 'string', 'max:255'],
                ];
                break;

            case 'Riwayat Pendidikan':
                $rules = [
                    'education_status' => ['required', 'string', 'in:Mahasiswa,Alumni,Bukan Mahasiswa'],
                ];

                $educationFields = ['education_sarjana', 'education_magister', 'education_doktor', 'education_profesi'];
                $eduStatus = data_get($allData, 'education_status');

                foreach ($educationFields as $field) {
                    $rules[$field] = ['exclude_unless:education_status,Mahasiswa', 'nullable', 'array'];

                    if ($eduStatus !== 'Mahasiswa') {
                        continue;
                    }

                    if ($field === 'education_sarjana') {
                        $rules[$field] = ['required', 'array', 'min:1'];
                    }

                    foreach ([
                        'nim' => ['required', 'string', 'max:100'],
                        'kampus' => ['required', 'string', 'max:255'],
                        'fakultas' => ['required', 'string', 'max:255'],
                        'program_studi' => ['required', 'string', 'max:255'],
                    ] as $attribute => $attributeRules) {
                        $rules[$field.'.*.'.$attribute] = $attributeRules;
                    }
                }
                break;

            case 'Orang Tua':
                $parentRequired = $this->requiresParentDetails();
                $rules = [
                    'father_name' => [$parentRequired ? 'required' : 'nullable', 'string', 'max:255'],
                    'father_status' => [$parentRequired ? 'required' : 'nullable', 'string', 'in:Hidup,Meninggal'],
                    'father_phone' => [$parentRequired ? 'required' : 'nullable', 'string', 'max:30'],
                    'mother_name' => [$parentRequired ? 'required' : 'nullable', 'string', 'max:255'],
                    'mother_status' => [$parentRequired ? 'required' : 'nullable', 'string', 'in:Hidup,Meninggal'],
                    'mother_phone' => [$parentRequired ? 'required' : 'nullable', 'string', 'max:30'],
                    'guardian_name' => ['nullable', 'string', 'max:255'],
                    'guardian_status' => ['nullable', 'string', 'max:255'],
                    'guardian_phone' => ['nullable', 'string', 'max:30'],
                ];
                break;

            case 'Data Pramuka':
                $rules = [
                    'satuan' => ['required', 'string'],
                    'jabatan' => ['required', 'string', 'max:255'],
                    'nta' => ['required', 'string', 'max:50'],
                    'tahun_masuk_pramuka_usu' => ['required', 'numeric'],
                    'nama_omantaru' => ['required', 'string', 'max:255'],
                    'golongan' => ['required', 'string'],
                    'tingkatan' => ['required', 'string'],
                    'kta_path' => ['nullable', 'string', 'max:2048'],
                ];
                break;
        }

        return $rules;
    }

    private function requiresParentDetails(): bool
    {
        return Auth::user()?->jenis_user === UserKind::PesertaDidik;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (! isset($data['data']) || ! is_array($data['data'])) {
            $fields = [
                'name', 'nickname', 'email', 'birth_place', 'birth_date', 'gender', 'religion', 'blood_type',
                'hobby', 'siblings_count', 'whatsapp_number', 'marital_status', 'job', 'workplace',
                'domisili_country', 'domisili_province', 'domisili_city', 'domisili_district', 'domisili_village', 'domisili_rt', 'domisili_rw', 'domisili_postal_code', 'domisili_street',
                'asal_country', 'asal_province', 'asal_city', 'asal_district', 'asal_village', 'asal_rt', 'asal_rw', 'asal_postal_code', 'asal_street',
                'same_as_domisili', 'education_status',
                'father_name', 'father_status', 'father_phone',
                'mother_name', 'mother_status', 'mother_phone',
                'guardian_name', 'guardian_status', 'guardian_phone',
                'satuan', 'jabatan', 'nta', 'tahun_masuk_pramuka_usu', 'nama_omantaru', 'golongan', 'tingkatan', 'kta_path',
            ];

            $data['data'] = [];
            foreach ($fields as $field) {
                if (array_key_exists($field, $data)) {
                    $data['data'][$field] = $data[$field];
                }
            }
        }

        $user = Auth::user();
        if ($user instanceof User) {
            $user->loadMissing(['addresses', 'guardians']);

            foreach (['domisili' => 'residence', 'asal' => 'origin'] as $prefix => $type) {
                $address = $user->addresses->firstWhere('address_type', $type);

                foreach (['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street'] as $field) {
                    $data['data'][$prefix.'_'.$field] = $address?->{$field};
                }
            }

            foreach (['father', 'mother', 'guardian'] as $type) {
                $guardian = $user->guardians->firstWhere('guardian_type', $type);

                foreach (['name', 'status', 'phone'] as $field) {
                    $data['data'][$type.'_'.$field] = $guardian?->{$field};
                }
            }

            $user->loadMissing('educations');
            $educationFields = [
                'education_sarjana' => 'Sarjana',
                'education_magister' => 'Magister',
                'education_doktor' => 'Doktor',
                'education_profesi' => 'Profesi',
            ];

            foreach ($educationFields as $field => $level) {
                $data['data'][$field] = $user->educations
                    ->where('education_level', $level)
                    ->map(fn ($education): array => $education->only(['nim', 'kampus', 'fakultas', 'program_studi']))
                    ->values()
                    ->all();
            }

            if ($user->educations->isEmpty() && collect(['nim', 'kampus', 'fakultas', 'program_studi'])->contains(fn (string $field): bool => filled($user->getAttribute($field)))) {
                $legacyLevel = $this->legacyEducationLevel($user);
                $legacyField = 'education_'.Str::lower($legacyLevel);
                $data['data'][$legacyField] = [[
                    'nim' => $user->getAttribute('nim'),
                    'kampus' => $user->getAttribute('kampus'),
                    'fakultas' => $user->getAttribute('fakultas'),
                    'program_studi' => $user->getAttribute('program_studi'),
                ]];
            }
        }

        return $data;
    }

    private function legacyEducationLevel(User $user): string
    {
        $previousLevel = $user->getAttribute('education_level');

        if (\in_array($previousLevel, ['Sarjana', 'Magister', 'Doktor', 'Profesi'], true)) {
            return $previousLevel;
        }

        $program = (string) $user->getAttribute('program_studi');

        if (str_contains(Str::lower($program), 'profesi')) {
            return 'Profesi';
        }

        if (preg_match('/(?:^|\\W)(?:s3|doktor)(?:$|\\W)/i', $program) === 1) {
            return 'Doktor';
        }

        if (preg_match('/(?:^|\\W)(?:s2|magister)(?:$|\\W)/i', $program) === 1) {
            return 'Magister';
        }

        return 'Sarjana';
    }

    protected function getRedirectUrl(): ?string
    {
        return url('/user');
    }

    protected function getFormActions(): array
    {
        return [];
    }
}

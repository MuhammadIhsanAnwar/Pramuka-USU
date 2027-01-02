<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MembershipApplicationResource\Pages;
use App\Models\MembershipApplication;
use App\Models\SiteSetting;
use App\Services\MembershipApplicationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;
use UnitEnum;

class MembershipApplicationResource extends Resource
{
    protected static ?string $model = MembershipApplication::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?string $navigationLabel = 'Pendaftaran';

    protected static ?int $navigationSort = 1;

    public static function getPluralModelLabel(): string
    {
        return 'Pendaftaran Calon Anggota';
    }

    public static function getSingularModelLabel(): string
    {
        return 'Pendaftaran';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['reviewer', 'user']);
    }

    public static function table(Table $table): Table
    {
        SiteSetting::ensureDefaultSettings();

        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('phone')->label('Nomor HP'),
                TextColumn::make('applicant_type')
                    ->label('Status Pendidikan')
                    ->state(fn (MembershipApplication $record): string => $record->applicantTypeLabel())
                    ->description(fn (MembershipApplication $record): ?string => $record->other_college),
                TextColumn::make('created_at')->label('Tanggal Daftar')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        MembershipApplication::STATUS_APPROVED => 'Disetujui',
                        MembershipApplication::STATUS_REJECTED => 'Ditolak',
                        default => 'Menunggu',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        MembershipApplication::STATUS_APPROVED => 'success',
                        MembershipApplication::STATUS_REJECTED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('rejection_reason')->label('Alasan Ditolak')->limit(45)->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status pendaftaran')
                    ->placeholder('Semua status')
                    ->native(false)
                    ->options([
                        MembershipApplication::STATUS_PENDING => 'Menunggu ditinjau',
                        MembershipApplication::STATUS_APPROVED => 'Disetujui',
                        MembershipApplication::STATUS_REJECTED => 'Ditolak',
                    ]),
            ])
            ->filtersLayout(FiltersLayout::Dropdown)
            ->filtersFormColumns(1)
            ->filtersFormWidth('sm')
            ->filtersTriggerAction(fn (Action $action): Action => $action
                ->iconButton()
                ->label('Filter')
                ->icon('heroicon-o-funnel')
                ->color('gray')
                ->outlined())
            ->headerActions([
                Action::make('registrationSettings')
                    ->label('Kontak & Pesan Pendaftaran')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->modalHeading('Pengaturan Pendaftaran')
                    ->form([
                        Textarea::make('success_message')
                            ->label('Pesan setelah form dikirim')
                            ->required()
                            ->rows(4)
                            ->maxLength(1000),
                        TextInput::make('admin_name')->label('Nama admin')->required()->maxLength(255),
                        TextInput::make('admin_email')->label('Email admin')->required()->email()->maxLength(255),
                        TextInput::make('admin_phone')->label('Nomor HP admin')->tel()->maxLength(30),
                    ])
                    ->fillForm(fn (): array => [
                        'success_message' => self::settingValue('registration_success_message', 'Pendaftaran Anda berhasil dikirim. Admin akan meninjau data dan menghubungi Anda melalui email.'),
                        'admin_name' => self::settingValue('registration_admin_name', 'Admin Pendaftaran'),
                        'admin_email' => self::settingValue('registration_admin_email', 'pramuka@usu.ac.id'),
                        'admin_phone' => self::settingValue('registration_admin_phone', ''),
                    ])
                    ->action(function (array $data): void {
                        foreach ([
                            'registration_success_message' => ['Pesan Berhasil Pendaftaran', 'textarea', $data['success_message']],
                            'registration_admin_name' => ['Nama Kontak Admin Pendaftaran', 'text', $data['admin_name']],
                            'registration_admin_email' => ['Email Kontak Admin Pendaftaran', 'text', $data['admin_email']],
                            'registration_admin_phone' => ['Nomor Kontak Admin Pendaftaran', 'text', $data['admin_phone'] ?? ''],
                        ] as $key => [$label, $type, $value]) {
                            SiteSetting::query()->updateOrCreate(
                                ['setting_key' => $key],
                                [
                                    'setting_group' => 'registration',
                                    'label' => $label,
                                    'setting_type' => $type,
                                    'setting_value' => [$value],
                                    'is_public' => true,
                                ],
                            );
                        }

                        Notification::make()->title('Pengaturan pendaftaran disimpan.')->success()->send();
                    }),
            ])
            ->actions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui pendaftaran calon anggota')
                    ->modalDescription('Akun peserta didik aktif, password awal, dan Heregistrasi khusus akan dibuat. Email pemberitahuan dikirim ke pendaftar.')
                    ->visible(fn (MembershipApplication $record): bool => $record->status === MembershipApplication::STATUS_PENDING)
                    ->action(function (MembershipApplication $record): void {
                        try {
                            $result = app(MembershipApplicationService::class)->approve($record, auth()->user());
                        } catch (ValidationException $exception) {
                            throw $exception;
                        }

                        Notification::make()
                            ->title($result['email_sent'] ? 'Pendaftaran disetujui dan email dikirim.' : 'Pendaftaran disetujui, tetapi email gagal dikirim.')
                            ->body('Akun aktif dan Heregistrasi khusus telah dibuat.')
                            ->color($result['email_sent'] ? 'success' : 'warning')
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (MembershipApplication $record): bool => $record->status === MembershipApplication::STATUS_PENDING)
                    ->modalHeading('Tolak pendaftaran')
                    ->modalSubmitActionLabel('Tolak pendaftaran')
                    ->form([
                        Textarea::make('reason')
                            ->label('Alasan penolakan')
                            ->required()
                            ->minLength(5)
                            ->maxLength(2000)
                            ->rows(4),
                    ])
                    ->action(function (MembershipApplication $record, array $data): void {
                        $emailSent = app(MembershipApplicationService::class)->reject($record, auth()->user(), $data['reason']);

                        Notification::make()
                            ->title($emailSent ? 'Pendaftaran ditolak dan email dikirim.' : 'Pendaftaran ditolak, tetapi email gagal dikirim.')
                            ->color($emailSent ? 'success' : 'warning')
                            ->send();
                    }),
                Action::make('details')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Detail Pendaftaran')
                    ->modalWidth('2xl')
                    ->modalContent(fn (MembershipApplication $record) => view('filament.admin.membership-application-details', ['application' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->modalHeading('Hapus pendaftaran')
                    ->modalDescription('Data pendaftaran ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Ya, hapus pendaftaran')
                    ->successNotificationTitle('Pendaftaran berhasil dihapus.'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembershipApplications::route('/'),
        ];
    }

    private static function settingValue(string $key, string $fallback): string
    {
        $setting = SiteSetting::query()->where('setting_key', $key)->first();

        return (string) (data_get($setting?->setting_value, '0') ?: $fallback);
    }
}

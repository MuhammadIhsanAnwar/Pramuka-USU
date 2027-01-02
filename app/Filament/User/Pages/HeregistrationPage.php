<?php

namespace App\Filament\User\Pages;

use App\Enums\UserKind;
use App\Models\HeregistrationCampaign;
use App\Models\HeregistrationSubmission;
use App\Models\User;
use App\Services\HeregistrationService;
use App\Services\AdminPanelNotificationService;
use Filament\Notifications\Notification;
use Filament\Panel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

class HeregistrationPage extends EditProfile
{
    protected static ?string $title = 'Heregistrasi';

    protected static ?string $slug = 'heregistrasi';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.user.pages.heregistrasi';

    public ?int $campaignId = null;

    public static function getRelativeRouteName(Panel $_panel): string
    {
        return 'pages.heregistrasi';
    }

    public function mount(): void
    {
        parent::mount();

        $user = auth()->user();
        $campaign = $user instanceof User
            ? app(HeregistrationService::class)->pendingCampaignFor($user)
            : null;

        if ($campaign === null) {
            $this->redirect(url('/user'), navigate: true);

            return;
        }

        $this->campaignId = (int) $campaign->getKey();
    }

    public function getViewData(): array
    {
        return [
            'campaign' => $this->campaignId === null
                ? null
                : HeregistrationCampaign::query()->find($this->campaignId),
        ];
    }

    public function submitHeregistration(): void
    {
        $user = auth()->user();

        if (
            ! $user instanceof User ||
            ! \in_array($user->jenis_user, [UserKind::PesertaDidik, UserKind::Pembina], true)
        ) {
            abort(403);
        }

        try {
            $service = app(HeregistrationService::class);
            $service->deactivateOverdueUsers();
            $user->refresh();
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()
                ->title('Status Heregistrasi gagal diperiksa')
                ->body('Data belum dikirim karena pemeriksaan periode gagal. Coba lagi, dan hubungi admin jika masih terjadi.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        if (! $user->is_active) {
            Auth::logout();
            $this->redirect(route('login'));

            return;
        }

        try {
            $campaign = $service->pendingCampaignFor($user);
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()
                ->title('Periode Heregistrasi gagal diperiksa')
                ->body('Data belum dikirim karena jadwal Heregistrasi gagal dimuat. Coba lagi, dan hubungi admin jika masih terjadi.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        if ($campaign === null || $campaign->getKey() !== $this->campaignId) {
            Notification::make()
                ->title('Periode heregistrasi sudah berakhir atau tidak lagi tersedia.')
                ->danger()
                ->send();

            $this->redirect(url('/user/heregistrasi'), navigate: true);

            return;
        }

        try {
            $state = $this->form->getState();
        } catch (ValidationException $exception) {
            $this->notifyHeregistrationValidationErrors($exception->errors());

            return;
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()
                ->title('Form Heregistrasi gagal diproses')
                ->body('Data belum dikirim. Muat ulang halaman dan coba lagi.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        $data = data_get($state, 'data.data');
        $data = \is_array($data) ? $data : data_get($state, 'data', []);
        $data = \is_array($data) ? $data : [];
        $data['avatar_path'] = data_get($state, 'data.avatar_path')
            ?? data_get($state, 'avatar_path')
            ?? $user->getAttribute('avatar_path');
        $data['kta_path'] = data_get($state, 'data.kta_path')
            ?? data_get($state, 'kta_path')
            ?? $user->getAttribute('kta_path');

        if (! empty($data['same_as_domisili'])) {
            foreach (['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street'] as $field) {
                $data['asal_'.$field] = $data['domisili_'.$field] ?? null;
            }
        }

        $rules = [];

        foreach (['Biodata', 'Data Pekerjaan', 'Alamat', 'Riwayat Pendidikan', 'Orang Tua', 'Data Pramuka'] as $section) {
            $rules = array_merge($rules, $this->getSectionRules($section, $data));
        }

        $rules['avatar_path'] = ['required'];

        foreach (['country', 'province', 'city', 'district', 'village', 'rt', 'rw', 'postal_code', 'street'] as $field) {
            $rules['asal_'.$field] = $field === 'postal_code'
                ? ['required', 'string', 'regex:/^\\d{5}$/']
                : ['required', 'string', 'max:255'];
        }

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            $this->notifyHeregistrationValidationErrors($validator->errors()->toArray());

            return;
        }

        $validated = $validator->validated();
        unset($validated['same_as_domisili']);

        $userFields = [
            'birth_place',
            'birth_date',
            'gender',
            'religion',
            'blood_type',
            'hobby',
            'siblings_count',
            'phone',
            'whatsapp_number',
            'marital_status',
            'job',
            'workplace',
            'avatar_path',
            'education_status',
            'satuan',
            'jabatan',
            'nta',
            'tahun_masuk_pramuka_usu',
            'nama_omantaru',
            'golongan',
            'tingkatan',
            'kta_path',
        ];
        $addressFields = [
            'domisili_country', 'domisili_province', 'domisili_city', 'domisili_district',
            'domisili_village', 'domisili_rt', 'domisili_rw', 'domisili_postal_code', 'domisili_street',
            'asal_country', 'asal_province', 'asal_city', 'asal_district', 'asal_village',
            'asal_rt', 'asal_rw', 'asal_postal_code', 'asal_street',
        ];
        $guardianFields = [
            'father_name', 'father_status', 'father_phone',
            'mother_name', 'mother_status', 'mother_phone',
            'guardian_name', 'guardian_status', 'guardian_phone',
        ];

        try {
            DB::transaction(function () use ($user, $campaign, $validated, $userFields, $addressFields, $guardianFields): void {
                $user->fill(array_intersect_key($validated, array_flip($userFields)))->save();
                $this->saveEducationHistories($user, $validated);
                $this->saveAddresses($user, array_intersect_key($validated, array_flip($addressFields)));
                $this->saveGuardians($user, array_intersect_key($validated, array_flip($guardianFields)));

                HeregistrationSubmission::query()->create([
                    'campaign_id' => $campaign->getKey(),
                    'user_id' => $user->getKey(),
                    'submitted_at' => now(),
                ]);
            });
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()
                ->title('Heregistrasi gagal disimpan')
                ->body('Penyimpanan data ke database gagal. Data belum terkirim; coba lagi, dan hubungi admin jika masih terjadi.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        app(AdminPanelNotificationService::class)->notify(
            'Heregistrasi baru masuk',
            $user->name.' telah mengirim data Heregistrasi.',
            url('/admin/heregistration-campaigns'),
            ['Anggota' => $user->name, 'Kegiatan' => $campaign->name],
        );

        Notification::make()
            ->title('Heregistrasi berhasil dikirim.')
            ->success()
            ->send();

        $this->redirect(url('/user'), navigate: true);
    }

    /**
     * @param  array<string, array<int, string>>  $errors
     */
    private function notifyHeregistrationValidationErrors(array $errors): void
    {
        $field = strtolower((string) array_key_first($errors));
        $this->activeProfileTab = match (true) {
            str_contains($field, 'education_') => 'riwayat-pendidikan',
            str_contains($field, 'father_'),
            str_contains($field, 'mother_'),
            str_contains($field, 'guardian_') => 'orang-tua',
            str_contains($field, 'domisili_'),
            str_contains($field, 'asal_') => 'alamat',
            str_contains($field, 'job'),
            str_contains($field, 'workplace') => 'data-pekerjaan',
            str_contains($field, 'satuan'),
            str_contains($field, 'jabatan'),
            str_contains($field, 'nta'),
            str_contains($field, 'tahun_masuk'),
            str_contains($field, 'omantaru'),
            str_contains($field, 'golongan'),
            str_contains($field, 'tingkatan'),
            str_contains($field, 'kta_path') => 'data-pramuka',
            default => 'biodata',
        };

        $message = collect($errors)->flatten()->first() ?? 'Periksa kembali data yang wajib diisi.';

        Notification::make()
            ->title('Heregistrasi belum bisa dikirim')
            ->body($message)
            ->danger()
            ->persistent()
            ->send();
    }
}

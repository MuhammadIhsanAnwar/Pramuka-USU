<?php

namespace App\Filament\User\Pages;

use App\Enums\UserKind;
use App\Models\HeregistrationCampaign;
use App\Models\HeregistrationSubmission;
use App\Models\User;
use App\Services\HeregistrationService;
use Filament\Notifications\Notification;
use Filament\Panel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

        $service = app(HeregistrationService::class);
        $service->deactivateOverdueUsers();
        $user->refresh();

        if (! $user->is_active) {
            Auth::logout();
            $this->redirect(route('login'));

            return;
        }

        $campaign = $service->pendingCampaignFor($user);

        if ($campaign === null || $campaign->getKey() !== $this->campaignId) {
            Notification::make()
                ->title('Periode heregistrasi sudah berakhir atau tidak lagi tersedia.')
                ->danger()
                ->send();

            $this->redirect(url('/user/heregistrasi'), navigate: true);

            return;
        }

        $state = $this->form->getState();
        $data = data_get($state, 'data.data');
        $data = \is_array($data) ? $data : data_get($state, 'data', []);
        $data['avatar_path'] = data_get($state, 'data.avatar_path')
            ?? data_get($state, 'avatar_path')
            ?? $user->getAttribute('avatar_path');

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

        $validated = Validator::make($data, $rules)->validate();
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

        Notification::make()
            ->title('Heregistrasi berhasil dikirim.')
            ->success()
            ->send();

        $this->redirect(url('/user'), navigate: true);
    }
}

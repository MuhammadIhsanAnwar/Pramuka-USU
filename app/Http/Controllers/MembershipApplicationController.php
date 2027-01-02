<?php

namespace App\Http\Controllers;

use App\Models\MembershipApplication;
use App\Models\SiteSetting;
use App\Notifications\MembershipApplicationReceived;
use App\Notifications\MembershipApplicationConfirmation;
use App\Services\AdminPanelNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipApplicationController extends Controller
{
    public function create(): View
    {
        SiteSetting::ensureDefaultSettings();

        $settings = SiteSetting::query()
            ->whereIn('setting_key', [
                'registration_success_message',
                'registration_admin_name',
                'registration_admin_email',
                'registration_admin_phone',
            ])
            ->get()
            ->keyBy('setting_key');

        return view('public.registration', [
            'successMessage' => data_get($settings->get('registration_success_message')?->setting_value, '0')
                ?: 'Pendaftaran Anda berhasil dikirim. Admin akan meninjau data dan menghubungi Anda melalui email.',
            'adminName' => data_get($settings->get('registration_admin_name')?->setting_value, '0') ?: 'Admin Pendaftaran',
            'adminEmail' => data_get($settings->get('registration_admin_email')?->setting_value, '0') ?: 'pramuka@usu.ac.id',
            'adminPhone' => data_get($settings->get('registration_admin_phone')?->setting_value, '0'),
            'wasSubmitted' => (bool) session('registration_submitted'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'email_confirmation' => Str::lower(trim((string) $request->input('email_confirmation'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email'),
                Rule::unique('membership_applications', 'email')
                    ->where(fn ($query) => $query->where('status', MembershipApplication::STATUS_PENDING)),
            ],
            'email_confirmation' => ['required', 'email:rfc', 'same:email'],
            'birth_place' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'max:30'],
            'applicant_type' => [
                'required',
                Rule::in([
                    MembershipApplication::APPLICANT_USU_STUDENT,
                    MembershipApplication::APPLICANT_OTHER_STUDENT,
                    MembershipApplication::APPLICANT_NON_STUDENT,
                ]),
            ],
            'other_college' => ['required_if:applicant_type,'.MembershipApplication::APPLICANT_OTHER_STUDENT, 'nullable', 'string', 'max:255'],
        ], [
            'email_confirmation.same' => 'Konfirmasi email harus sama persis dengan email yang dimasukkan.',
            'email.unique' => 'Email ini sudah memiliki akun atau pendaftaran yang sedang ditinjau.',
            'other_college.required_if' => 'Nama perguruan tinggi wajib diisi untuk mahasiswa dari kampus lain.',
        ]);

        $application = MembershipApplication::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'birth_place' => $validated['birth_place'],
            'birth_date' => $validated['birth_date'],
            'phone' => $validated['phone'],
            'applicant_type' => $validated['applicant_type'],
            'other_college' => $validated['applicant_type'] === MembershipApplication::APPLICANT_OTHER_STUDENT
                ? $validated['other_college']
                : null,
            'status' => MembershipApplication::STATUS_PENDING,
        ]);

        SiteSetting::ensureDefaultSettings();
        $settings = SiteSetting::query()
            ->whereIn('setting_key', [
                'registration_admin_name',
                'registration_admin_email',
                'registration_admin_phone',
            ])
            ->get()
            ->keyBy('setting_key');
        $adminName = (string) (data_get($settings->get('registration_admin_name')?->setting_value, '0') ?: 'Admin Pendaftaran');
        $adminEmail = (string) (data_get($settings->get('registration_admin_email')?->setting_value, '0') ?: config('mail.from.address'));
        $adminPhone = (string) data_get($settings->get('registration_admin_phone')?->setting_value, '0');

        if ($adminEmail !== '') {
            try {
                Notification::route('mail', $adminEmail)
                    ->notify(new MembershipApplicationReceived($application));
            } catch (\Throwable $exception) {
                Log::error('Failed to send membership application notification to admin.', [
                    'application_id' => $application->id,
                    'admin_email' => $adminEmail,
                    'exception' => $exception->getMessage(),
                ]);
            }
        }

        app(AdminPanelNotificationService::class)->notify(
            'Pendaftaran baru masuk',
            $application->name.' mengirim form pendaftaran anggota.',
            url('/admin/membership-applications'),
            ['Nama pendaftar' => $application->name, 'Email' => $application->email],
        );

        try {
            Notification::route('mail', $application->email)
                ->notify(new MembershipApplicationConfirmation($application, $adminName, $adminEmail, $adminPhone));
        } catch (\Throwable $exception) {
            Log::error('Failed to send membership application confirmation to applicant.', [
                'application_id' => $application->id,
                'applicant_email' => $application->email,
                'exception' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->route('registration.create')
            ->with('registration_submitted', true);
    }
}

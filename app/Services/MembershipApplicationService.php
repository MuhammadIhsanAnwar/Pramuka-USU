<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Models\HeregistrationCampaign;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Notifications\MembershipApplicationDecision;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Throwable;

class MembershipApplicationService
{
    public const DEFAULT_PASSWORD = '@userpramukausu123';

    /** @return array{user: User, email_sent: bool, campaign: HeregistrationCampaign} */
    public function approve(MembershipApplication $application, User $reviewer): array
    {
        $result = DB::transaction(function () use ($application, $reviewer): array {
            $application = MembershipApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->getKey());

            if ($application->status !== MembershipApplication::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'application' => 'Pendaftaran ini sudah diproses sebelumnya.',
                ]);
            }

            if (User::withTrashed()->where('email', $application->email)->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'Email ini sudah terhubung dengan akun pengguna.',
                ]);
            }

            $isStudent = $application->applicant_type !== MembershipApplication::APPLICANT_NON_STUDENT;
            $user = User::query()->create([
                'name' => $application->name,
                'email' => $application->email,
                'password' => self::DEFAULT_PASSWORD,
                'jenis_user' => UserKind::PesertaDidik,
                'birth_place' => $application->birth_place,
                'birth_date' => $application->birth_date,
                'phone' => $application->phone,
                'whatsapp_number' => $application->phone,
                'education_status' => $isStudent ? 'Mahasiswa' : 'Bukan Mahasiswa',
                'kampus' => match ($application->applicant_type) {
                    MembershipApplication::APPLICANT_USU_STUDENT => 'Universitas Sumatera Utara',
                    MembershipApplication::APPLICANT_OTHER_STUDENT => $application->other_college,
                    default => null,
                },
                'jabatan' => 'Calon Anggota',
                'is_active' => true,
            ]);
            $user->assignRole(RoleName::User->value);

            $campaign = HeregistrationCampaign::query()->create([
                'name' => mb_substr('Heregistrasi Anggota Baru - '.$application->name, 0, 255),
                'opens_at' => now(),
                'deadline_at' => now()->addDays(30),
                'target_all' => false,
                'target_type' => UserKind::PesertaDidik->value,
                'created_by' => $reviewer->getKey(),
            ]);
            $campaign->targetUsers()->attach($user->getKey());

            $application->forceFill([
                'status' => MembershipApplication::STATUS_APPROVED,
                'reviewed_by' => $reviewer->getKey(),
                'reviewed_at' => now(),
                'user_id' => $user->getKey(),
                'rejection_reason' => null,
            ])->save();

            return compact('application', 'user', 'campaign');
        });

        $emailSent = $this->sendDecisionEmail(
            $result['application']->email,
            new MembershipApplicationDecision(
                approved: true,
                applicantName: $result['application']->name,
                defaultPassword: self::DEFAULT_PASSWORD,
                heregistrationDeadline: $result['campaign']->deadline_at->format('d/m/Y H:i'),
            ),
        );

        return [
            'user' => $result['user'],
            'campaign' => $result['campaign'],
            'email_sent' => $emailSent,
        ];
    }

    public function reject(MembershipApplication $application, User $reviewer, string $reason): bool
    {
        $reason = trim($reason);

        if (mb_strlen($reason) < 5) {
            throw ValidationException::withMessages([
                'reason' => 'Alasan penolakan wajib berisi minimal 5 karakter.',
            ]);
        }

        $application = DB::transaction(function () use ($application, $reviewer, $reason): MembershipApplication {
            $application = MembershipApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->getKey());

            if ($application->status !== MembershipApplication::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'application' => 'Pendaftaran ini sudah diproses sebelumnya.',
                ]);
            }

            $application->forceFill([
                'status' => MembershipApplication::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'reviewed_by' => $reviewer->getKey(),
                'reviewed_at' => now(),
            ])->save();

            return $application;
        });

        return $this->sendDecisionEmail(
            $application->email,
            new MembershipApplicationDecision(
                approved: false,
                applicantName: $application->name,
                reason: $application->rejection_reason,
            ),
        );
    }

    private function sendDecisionEmail(string $email, MembershipApplicationDecision $notification): bool
    {
        try {
            Notification::route('mail', $email)->notify($notification);

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}

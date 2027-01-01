<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\MemberAttendanceActivityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberAttendanceActivityServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_percentages_separate_types_and_use_only_completed_eligible_activities(): void
    {
        SiteSetting::ensureDefaultSettings();
        $user = User::factory()->create(['jenis_user' => 'peserta_didik']);

        $internalPresent = $this->createSessionActivity('internal');
        PresensiRecord::query()->create([
            'presensi_session_id' => $internalPresent->id,
            'user_id' => $user->id,
            'status' => 'hadir',
        ]);
        Attendance::query()->create([
            'event_agenda_id' => $internalPresent->event_agenda_id,
            'user_id' => $user->id,
            'status' => 'hadir',
        ]);

        $internalAbsent = $this->createSessionActivity('internal');
        PresensiRecord::query()->create([
            'presensi_session_id' => $internalAbsent->id,
            'user_id' => $user->id,
            'status' => 'izin',
        ]);

        $deletedInternal = $this->createLegacyActivity('internal');
        Attendance::query()->create([
            'event_agenda_id' => $deletedInternal->id,
            'user_id' => $user->id,
            'status' => 'hadir',
        ]);
        $deletedInternal->delete();

        $futureInternal = $this->createSessionActivity('internal', future: true);
        PresensiRecord::query()->create([
            'presensi_session_id' => $futureInternal->id,
            'user_id' => $user->id,
            'status' => 'hadir',
        ]);

        $externalPresent = $this->createLegacyActivity('external');
        Attendance::query()->create([
            'event_agenda_id' => $externalPresent->id,
            'user_id' => $user->id,
            'status' => 'terlambat',
        ]);

        $externalAbsent = $this->createLegacyActivity('external');
        Attendance::query()->create([
            'event_agenda_id' => $externalAbsent->id,
            'user_id' => $user->id,
            'status' => 'alpha',
        ]);
        $externalExtraPresent = $this->createLegacyActivity('external');
        Attendance::query()->create([
            'event_agenda_id' => $externalExtraPresent->id,
            'user_id' => $user->id,
            'status' => 'hadir',
        ]);

        $service = app(MemberAttendanceActivityService::class);
        $summary = $service->forUser($user);

        $this->assertSame(50, $summary['internal']['percentage']);
        $this->assertSame(1, $summary['internal']['attended']);
        $this->assertSame(2, $summary['internal']['total']);
        $this->assertSame('Aktif', $summary['internal']['label']);
        $this->assertSame(67, $summary['external']['percentage']);
        $this->assertSame(2, $summary['external']['attended']);
        $this->assertSame(3, $summary['external']['total']);
        $this->assertSame('Sangat Aktif', $summary['external']['label']);
        $this->assertSame(67, $summary['overall']['percentage']);
        $this->assertSame('Sangat Aktif', $summary['overall']['label']);

        $this->setThreshold('attendance_activity_very_active_min', 75);
        $this->setThreshold('attendance_activity_active_min', 50);
        $this->setThreshold('attendance_activity_less_active_min', 25);

        $summary = $service->forUser($user);

        $this->assertSame('Aktif', $summary['internal']['label']);
        $this->assertSame('Aktif', $summary['external']['label']);
        $this->assertSame('Aktif', $summary['overall']['label']);
    }

    public function test_overall_activity_uses_the_highest_internal_or_external_percentage(): void
    {
        SiteSetting::ensureAttendanceActivityThresholdSettings();
        $user = User::factory()->create(['jenis_user' => 'peserta_didik']);

        $internalActivity = $this->createLegacyActivity('internal');
        Attendance::query()->create([
            'event_agenda_id' => $internalActivity->id,
            'user_id' => $user->id,
            'status' => 'tidak',
        ]);

        $externalActivity = $this->createLegacyActivity('external');
        Attendance::query()->create([
            'event_agenda_id' => $externalActivity->id,
            'user_id' => $user->id,
            'status' => 'hadir',
        ]);

        $summary = app(MemberAttendanceActivityService::class)->forUser($user);

        $this->assertSame(0, $summary['internal']['percentage']);
        $this->assertSame('Tidak Aktif', $summary['internal']['label']);
        $this->assertSame(100, $summary['external']['percentage']);
        $this->assertSame('Sangat Aktif', $summary['overall']['label']);
    }

    public function test_user_without_completed_activities_is_zero_percent_and_inactive(): void
    {
        SiteSetting::ensureDefaultSettings();
        $user = User::factory()->create(['jenis_user' => 'peserta_didik']);
        $this->setThreshold('attendance_activity_less_active_min', 0);

        $summary = app(MemberAttendanceActivityService::class)->forUser($user);

        $this->assertSame(0, $summary['internal']['percentage']);
        $this->assertSame(0, $summary['internal']['total']);
        $this->assertSame('Tidak Aktif', $summary['internal']['label']);
        $this->assertSame(0, $summary['external']['percentage']);
        $this->assertSame(0, $summary['external']['total']);
        $this->assertSame('Tidak Aktif', $summary['external']['label']);
        $this->assertSame('Tidak Aktif', $summary['overall']['label']);
    }

    private function createSessionActivity(string $type, bool $future = false): PresensiSession
    {
        $startsAt = $future ? now()->addDay() : now()->subDays(3);
        $agenda = EventAgenda::query()->create([
            'name' => ucfirst($type).' session '.$startsAt->timestamp.' '.uniqid(),
            'slug' => uniqid($type.'-'),
            'location' => 'Lokasi',
            'type' => $type,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHour(),
            'status' => 'published',
        ]);

        return PresensiSession::query()->create([
            'event_agenda_id' => $agenda->id,
            'name' => $agenda->name,
            'target_type' => 'peserta_didik',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHour(),
            'status' => 'published',
        ]);
    }

    private function createLegacyActivity(string $type): EventAgenda
    {
        $startsAt = now()->subDays(3);

        return EventAgenda::query()->create([
            'name' => ucfirst($type).' legacy '.uniqid(),
            'slug' => uniqid($type.'-'),
            'location' => 'Lokasi',
            'type' => $type,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHour(),
            'status' => 'published',
        ]);
    }

    private function setThreshold(string $key, int $value): void
    {
        $setting = SiteSetting::query()->where('setting_key', $key)->firstOrFail();
        $setting->setting_value = [$value];
        $setting->save();
    }
}

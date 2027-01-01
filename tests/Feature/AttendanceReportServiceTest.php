<?php

namespace Tests\Feature;

use App\Exports\AttendanceMatrixExport;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use App\Services\AttendanceReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceReportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_summary_and_detail_use_session_time_and_exclude_deleted_records(): void
    {
        $presentMember = $this->createMember('Hadir');
        $absentMember = $this->createMember('Izin');
        $deletedRecordMember = $this->createMember('Riwayat Terhapus');
        $agenda = $this->createAgenda('Kegiatan Internal', 'internal', '2031-03-04 10:00:00');
        $session = $this->createSession($agenda, '2031-03-05 10:00:00');

        PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $presentMember->getKey(),
            'status' => 'terlambat',
            'scanned_at' => '2031-03-05 10:15:00',
        ]);
        PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $absentMember->getKey(),
            'status' => 'izin',
            'scanned_at' => '2031-03-05 10:30:00',
        ]);
        $deletedRecord = PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $deletedRecordMember->getKey(),
            'status' => 'hadir',
            'scanned_at' => '2031-03-05 10:20:00',
        ]);
        $deletedRecord->forceFill(['deleted_at' => now()])->save();

        $reports = app(AttendanceReportService::class);
        $summary = $reports->activitySummaries(2031);
        $detail = $reports->activityDetail('session', $session->getKey());
        $export = $reports->activityDetailExportData('session', $session->getKey());

        $this->assertCount(1, $summary);
        $this->assertSame('05/03/2031 10:00', $summary[0]['date']);
        $this->assertSame(1, $summary[0]['present_count']);
        $this->assertSame(2, $summary[0]['absent_count']);
        $this->assertSame('04/03/2031 10:00', $detail['activity']['activity_date']);
        $this->assertSame('05/03/2031 10:00', $detail['activity']['attendance_date']);
        $this->assertCount(1, $detail['attendees']);
        $this->assertSame('Hadir', $detail['attendees'][0]['name']);
        $this->assertCount(1, $export['rows']);
        $this->assertSame('Hadir', $export['rows'][0][7]);
    }

    public function test_monthly_matrix_builds_activity_codes_and_separate_type_totals_and_percentages(): void
    {
        $attendingMember = $this->createMember('Anggota Aktif');
        $absentMember = $this->createMember('Anggota Absen');

        $internalAgenda = $this->createAgenda('Kegiatan Internal', 'internal', '2032-01-05 09:00:00');
        $internalSession = $this->createSession($internalAgenda, '2032-01-05 09:00:00');
        PresensiRecord::query()->create([
            'presensi_session_id' => $internalSession->getKey(),
            'user_id' => $attendingMember->getKey(),
            'status' => 'hadir',
            'scanned_at' => '2032-01-05 09:05:00',
        ]);

        $secondInternalAgenda = $this->createAgenda('Kegiatan Internal Kedua', 'internal', '2032-01-06 09:00:00');
        $this->createSession($secondInternalAgenda, '2032-01-06 09:00:00');

        $externalAgenda = $this->createAgenda('Kegiatan Eksternal', 'external', '2032-01-07 09:00:00');
        Attendance::query()->create([
            'event_agenda_id' => $externalAgenda->getKey(),
            'user_id' => $attendingMember->getKey(),
            'status' => 'terlambat',
            'scanned_at' => '2032-01-07 09:15:00',
        ]);
        $this->createAgenda('Kegiatan Eksternal Kedua', 'external', '2032-01-08 09:00:00');

        $month = app(AttendanceReportService::class)->monthlyMatrix(2032)[0];

        $this->assertSame('Januari', $month['name']);
        $this->assertSame(['5i', '6i', '7e', '8e'], array_column($month['activities'], 'column_label'));

        $activeRow = collect($month['members'])->firstWhere('id', (string) $attendingMember->getKey());
        $absentRow = collect($month['members'])->firstWhere('id', (string) $absentMember->getKey());

        $this->assertSame('H', $activeRow['cells'][$month['activities'][0]['key']]);
        $this->assertSame('A', $absentRow['cells'][$month['activities'][0]['key']]);
        $this->assertSame('A', $activeRow['cells'][$month['activities'][1]['key']]);
        $this->assertSame('H', $activeRow['cells'][$month['activities'][2]['key']]);
        $this->assertSame('A', $activeRow['cells'][$month['activities'][3]['key']]);
        $this->assertSame(1, $activeRow['hi']);
        $this->assertSame(1, $activeRow['he']);
        $this->assertSame(1, $activeRow['ai']);
        $this->assertSame(1, $activeRow['ae']);
        $this->assertSame(50, $activeRow['internal_percentage']);
        $this->assertSame(50, $activeRow['external_percentage']);
        $this->assertSame(0, $absentRow['internal_percentage']);
        $this->assertSame(0, $absentRow['external_percentage']);

        $exportRows = (new AttendanceMatrixExport([$month]))->array();
        $exportMemberRow = collect(array_slice($exportRows, 2))
            ->first(static fn (array $row): bool => ($row[0] ?? null) === 'Anggota Aktif');

        $this->assertSame(['Bulan: Januari'], $exportRows[0]);
        $this->assertSame(['Nama', 'Satuan', 'Jabatan', 'NTA', '5i', '6i', '7e', '8e', 'Hi', 'He', 'Ai', 'Ae', 'Aktif Internal (%)', 'Aktif Eksternal (%)'], $exportRows[1]);
        $this->assertSame(['H', 'A', 'H', 'A'], array_slice($exportMemberRow, 4, 4));
        $this->assertSame([1, 1, 1, 1, 50, 50], array_slice($exportMemberRow, 8, 6));
    }

    private function createMember(string $name): User
    {
        return User::factory()->create([
            'name' => $name,
            'jenis_user' => 'peserta_didik',
            'is_active' => true,
        ]);
    }

    private function createAgenda(string $name, string $type, string $startsAt): EventAgenda
    {
        return EventAgenda::query()->create([
            'name' => $name,
            'slug' => uniqid('attendance-report-'),
            'location' => 'Lokasi',
            'type' => $type,
            'starts_at' => $startsAt,
            'status' => 'published',
        ]);
    }

    private function createSession(EventAgenda $agenda, string $startsAt): PresensiSession
    {
        return PresensiSession::query()->create([
            'event_agenda_id' => $agenda->getKey(),
            'name' => $agenda->name,
            'target_type' => 'peserta_didik',
            'starts_at' => $startsAt,
            'status' => 'published',
        ]);
    }
}

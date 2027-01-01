<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\Admin\Pages\AttendanceActivityDetail;
use App\Filament\Admin\Pages\AttendanceMatrix;
use App\Filament\Admin\Pages\AttendanceRecap;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AttendanceRecapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole(RoleName::Admin->value);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_attendance_recap_renders_an_empty_state_and_export_actions(): void
    {
        Livewire::test(AttendanceRecap::class)
            ->assertSee('Tahun')
            ->assertSee('Belum ada kegiatan untuk tahun')
            ->assertSee('PDF Rekap Kegiatan')
            ->assertSee('Excel Rekap Kegiatan');
    }

    public function test_attendance_recap_shows_only_present_and_absent_counts_and_links_to_details(): void
    {
        $member = User::factory()->create([
            'name' => 'Anggota Hadir',
            'jenis_user' => 'peserta_didik',
            'is_active' => true,
        ]);
        $agenda = EventAgenda::query()->create([
            'name' => 'Latihan Rutin',
            'location' => 'Sekretariat',
            'type' => 'internal',
            'starts_at' => '2031-03-04 10:00:00',
            'status' => 'published',
        ]);
        $session = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->getKey(),
            'name' => 'Latihan Rutin',
            'target_type' => 'peserta_didik',
            'starts_at' => '2031-03-05 10:00:00',
            'status' => 'published',
        ]);
        PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $member->getKey(),
            'status' => 'terlambat',
            'scanned_at' => '2031-03-05 10:15:00',
        ]);

        Livewire::test(AttendanceRecap::class)
            ->assertSee('wire:model.live="year"', false)
            ->assertSee('Nama Kegiatan')
            ->assertSee('Tanggal')
            ->assertSee('Hadir')
            ->assertSee('Tidak Hadir')
            ->assertSee('Latihan Rutin')
            ->assertSee('05/03/2031')
            ->assertDontSee('Total Presensi')
            ->assertDontSee('Terlambat')
            ->assertDontSee('Izin');
    }

    public function test_attendance_activity_detail_and_exports_include_only_present_members(): void
    {
        $presentMember = User::factory()->create([
            'name' => 'Hadir Saja',
            'jenis_user' => 'peserta_didik',
            'is_active' => true,
        ]);
        $absentMember = User::factory()->create([
            'name' => 'Tidak Hadir',
            'jenis_user' => 'peserta_didik',
            'is_active' => true,
        ]);
        $agenda = EventAgenda::query()->create([
            'name' => 'Kegiatan Detail',
            'slug' => uniqid('detail-'),
            'location' => 'Sekretariat',
            'type' => 'internal',
            'starts_at' => '2033-03-05 10:00:00',
            'status' => 'published',
        ]);
        $session = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->getKey(),
            'name' => 'Kegiatan Detail',
            'target_type' => 'peserta_didik',
            'starts_at' => '2033-03-05 10:00:00',
            'status' => 'published',
        ]);
        PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $presentMember->getKey(),
            'status' => 'hadir',
            'scanned_at' => '2033-03-05 10:20:00',
        ]);
        PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $absentMember->getKey(),
            'status' => 'alpha',
            'scanned_at' => '2033-03-05 10:30:00',
        ]);

        Livewire::test(AttendanceActivityDetail::class, [
            'source' => 'session',
            'activityId' => $session->getKey(),
        ])
            ->assertSee('Daftar Hadir')
            ->assertSee('Hadir Saja')
            ->assertDontSee('Tidak Hadir')
            ->assertSee('Unduh PDF')
            ->assertSee('Unduh Excel');

        $detailResponse = $this->get(AttendanceActivityDetail::getUrl([
            'source' => 'session',
            'activityId' => $session->getKey(),
        ]));
        $this->assertTrue($detailResponse->isOk(), 'Redirected to '.$detailResponse->headers->get('Location'));
        $detailResponse->assertSee('Hadir Saja')->assertDontSee('Tidak Hadir');

        $this->get(route('reports.attendance_activity.pdf', ['source' => 'session', 'id' => $session->getKey()]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->get(route('reports.attendance_activity.excel', ['source' => 'session', 'id' => $session->getKey()]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_attendance_matrix_page_and_monthly_exports_are_available(): void
    {
        $member = User::factory()->create([
            'name' => 'Anggota Matriks',
            'jenis_user' => 'peserta_didik',
            'is_active' => true,
        ]);
        $agenda = EventAgenda::query()->create([
            'name' => 'Kegiatan Matriks',
            'slug' => uniqid('matrix-'),
            'location' => 'Sekretariat',
            'type' => 'external',
            'starts_at' => '2034-06-21 10:00:00',
            'status' => 'published',
        ]);
        Attendance::query()->create([
            'event_agenda_id' => $agenda->getKey(),
            'user_id' => $member->getKey(),
            'status' => 'hadir',
            'scanned_at' => '2034-06-21 10:20:00',
        ]);
        EventAgenda::query()->create([
            'name' => 'Kegiatan Tahun Sebelumnya',
            'slug' => uniqid('matrix-old-'),
            'location' => 'Sekretariat',
            'type' => 'internal',
            'starts_at' => '2033-06-20 10:00:00',
            'status' => 'published',
        ]);

        Livewire::test(AttendanceMatrix::class)
            ->assertSee('Rekapitulasi Presensi')
            ->assertSee('21e')
            ->assertDontSee('20i')
            ->assertSee('Hi')
            ->assertSee('He')
            ->assertSee('Ai')
            ->assertSee('Ae')
            ->assertSee('Aktif Internal')
            ->assertSee('PDF Bulan Ini')
            ->assertSee('Excel Bulan Ini')
            ->set('year', 2033)
            ->assertSee('20i')
            ->assertDontSee('21e');

        $this->get(route('reports.attendance_matrix.pdf', ['year' => 2034, 'month' => 6]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->get(route('reports.attendance_matrix.excel', ['year' => 2034, 'month' => 6]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->get(route('reports.attendance_matrix.excel', ['year' => 2034]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}

<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Filament\Admin\Widgets\AttendanceChartWidget;
use App\Filament\User\Widgets\UserPersonalAttendanceChartWidget;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use App\Support\DashboardAttendanceChartCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use ReflectionMethod;
use Tests\TestCase;

class UserPersonalAttendanceChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_chart_counts_only_the_authenticated_users_monthly_attendance(): void
    {
        $this->travelTo(now()->setDate(2027, 1, 1)->startOfDay());

        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->createAttendance($user, '2027-01-10', 'hadir', 'Kehadiran Januari');
        $this->createAttendance($user, '2027-01-11', 'terlambat', 'Terlambat Januari');
        $this->createAttendance($user, '2027-03-10', 'izin', 'Izin Maret');
        $this->createAttendance($otherUser, '2027-01-12', 'hadir', 'Kehadiran Anggota Lain');
        $this->createAttendance($user, '2026-12-31', 'hadir', 'Kehadiran Tahun Lalu');
        $this->actingAs($user);
        Cache::forget('dashboard.user.attendance-chart.'.$user->id.'.2027.'.DashboardAttendanceChartCache::version());

        $widget = Livewire::test(UserPersonalAttendanceChartWidget::class);
        $getData = new ReflectionMethod(UserPersonalAttendanceChartWidget::class, 'getData');
        $chartData = $getData->invoke($widget->instance());

        $this->assertSame('Hadir', $chartData['datasets'][0]['label']);
        $this->assertSame(2, $chartData['datasets'][0]['data'][0]);
        $this->assertSame(0, $chartData['datasets'][0]['data'][1]);
        $this->assertSame(0, $chartData['datasets'][1]['data'][0]);
        $this->assertSame(1, $chartData['datasets'][1]['data'][2]);
        $this->assertSame(12, count($chartData['labels']));
    }

    public function test_admin_attendance_chart_includes_pembina_and_peserta_didik(): void
    {
        $this->travelTo(now()->setDate(2027, 1, 1)->startOfDay());

        $pembina = User::factory()->create(['jenis_user' => UserKind::Pembina->value]);
        $student = User::factory()->create(['jenis_user' => UserKind::PesertaDidik->value]);

        $this->createAttendance($pembina, '2027-01-10', 'hadir', 'Presensi Pembina');
        $this->createAttendance($student, '2027-01-11', 'hadir', 'Presensi Peserta Didik');
        Cache::forget('dashboard.admin.attendance-chart.2027.'.DashboardAttendanceChartCache::version());

        $getData = new ReflectionMethod(AttendanceChartWidget::class, 'getData');
        $chartData = $getData->invoke(new AttendanceChartWidget);

        $this->assertSame('Internal Hadir', $chartData['datasets'][0]['label']);
        $this->assertSame(2, $chartData['datasets'][0]['data'][0]);
    }

    public function test_deleted_presensi_is_removed_from_admin_and_personal_charts_immediately(): void
    {
        $this->travelTo(now()->setDate(2027, 1, 1)->startOfDay());

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->createAttendance($user, '2027-01-10', 'hadir', 'Presensi Dihapus');

        $personalGetData = new ReflectionMethod(UserPersonalAttendanceChartWidget::class, 'getData');
        $personalWidget = Livewire::test(UserPersonalAttendanceChartWidget::class);
        $adminGetData = new ReflectionMethod(AttendanceChartWidget::class, 'getData');
        $adminWidget = new AttendanceChartWidget;

        $this->assertSame(1, $personalGetData->invoke($personalWidget->instance())['datasets'][0]['data'][0]);
        $this->assertSame(1, $adminGetData->invoke($adminWidget)['datasets'][0]['data'][0]);

        PresensiSession::query()->firstOrFail()->delete();

        $this->assertSame(0, $personalGetData->invoke($personalWidget->instance())['datasets'][0]['data'][0]);
        $this->assertSame(0, $adminGetData->invoke($adminWidget)['datasets'][0]['data'][0]);
    }

    private function createAttendance(User $user, string $date, string $status, string $name): void
    {
        $agenda = EventAgenda::query()->create([
            'name' => $name,
            'location' => 'Medan',
            'starts_at' => $date.' 09:00:00',
            'status' => 'published',
        ]);
        $session = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->getKey(),
            'name' => $name,
            'starts_at' => $date.' 09:00:00',
            'ends_at' => $date.' 12:00:00',
            'status' => 'published',
        ]);

        PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $user->getKey(),
            'status' => $status,
        ]);
    }
}

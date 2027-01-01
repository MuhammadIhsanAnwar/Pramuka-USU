<?php

namespace App\Filament\User\Widgets;

use App\Models\PresensiRecord;
use App\Support\DashboardAttendanceChartCache;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserPersonalAttendanceChartWidget extends ChartWidget
{
    protected ?string $pollingInterval = '30s';

    protected ?string $heading = 'Grafik Kehadiran Pribadi';

    protected int|string|array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Bulan',
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Jumlah Presensi',
                    ],
                    'ticks' => [
                        'precision' => 0,
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }

    protected function getData(): array
    {
        $userId = Auth::id();
        $year = now()->year;

        $cacheKey = "dashboard.user.attendance-chart.{$userId}.{$year}.".DashboardAttendanceChartCache::version();

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($userId): array {
            $yearStart = now()->startOfYear();
            $yearEnd = $yearStart->copy()->addYear();
            $monthlyCounts = [
                'present' => array_fill(0, 12, 0),
                'absent' => array_fill(0, 12, 0),
            ];
            $attendanceAt = 'COALESCE(presensi_records.scanned_at, presensi_sessions.starts_at)';

            $records = PresensiRecord::query()
                ->join('presensi_sessions', 'presensi_sessions.id', '=', 'presensi_records.presensi_session_id')
                ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
                ->where('presensi_records.user_id', $userId)
                ->whereNull('presensi_sessions.deleted_at')
                ->whereNull('event_agendas.deleted_at')
                ->whereIn('presensi_records.status', ['hadir', 'terlambat', 'tidak', 'izin'])
                ->whereRaw("{$attendanceAt} >= ?", [$yearStart])
                ->whereRaw("{$attendanceAt} < ?", [$yearEnd])
                ->get([
                    'presensi_records.status',
                    DB::raw("{$attendanceAt} AS attendance_at"),
                ]);

            foreach ($records as $record) {
                $series = in_array($record->status, ['hadir', 'terlambat'], true)
                    ? 'present'
                    : 'absent';

                $monthlyCounts[$series][Carbon::parse($record->attendance_at)->month - 1]++;
            }

            $labels = [];

            for ($month = 1; $month <= 12; $month++) {
                $labels[] = date('M', mktime(0, 0, 0, $month, 1));
            }

            return [
                'datasets' => [
                    $this->dataset('Hadir', $monthlyCounts['present'], '#16a34a'),
                    $this->dataset('Tidak Hadir', $monthlyCounts['absent'], '#2563eb'),
                ],
                'labels' => $labels,
            ];
        });
    }

    /** @param array<int, int> $data */
    private function dataset(string $label, array $data, string $color): array
    {
        return [
            'label' => $label,
            'data' => $data,
            'borderColor' => $color,
            'backgroundColor' => $color.'80',
        ];
    }
}

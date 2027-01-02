<?php

namespace App\Filament\Admin\Widgets;

use App\Models\PresensiRecord;
use App\Support\DashboardAttendanceChartCache;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;

class AttendanceChartWidget extends ChartWidget
{
    protected ?string $pollingInterval = '120s';

    protected ?string $heading = 'Grafik Kehadiran Seluruh Pengguna';

    protected ?string $maxHeight = '260px';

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
        $year = now()->year;
        $cacheKey = "dashboard.admin.attendance-chart.{$year}.".DashboardAttendanceChartCache::version();

        return Cache::remember($cacheKey, now()->addMinutes(10), function (): array {
            $labels = [];
            $columns = [];
            $bindings = [];
            $yearStart = now()->startOfYear();

            for ($month = 1; $month <= 12; $month++) {
                $labels[] = date('M', mktime(0, 0, 0, $month, 1));
                $from = $yearStart->copy()->addMonths($month - 1);
                $until = $from->copy()->addMonth();

                foreach (['internal', 'external'] as $type) {
                    foreach (['hadir', 'tidak_hadir'] as $status) {
                        $alias = $type.'_'.($status === 'hadir' ? 'present' : 'absent');
                        $statusCondition = $status === 'hadir' ? "presensi_records.status = 'hadir'" : "presensi_records.status IN ('tidak', 'izin')";
                        $columns[] = "SUM(CASE WHEN LOWER(event_agendas.type) = ? AND {$statusCondition} AND COALESCE(presensi_records.scanned_at, presensi_sessions.starts_at) >= ? AND COALESCE(presensi_records.scanned_at, presensi_sessions.starts_at) < ? THEN 1 ELSE 0 END) AS {$alias}_{$month}";
                        array_push($bindings, $type, $from, $until);
                    }
                }
            }

            $totals = PresensiRecord::query()
                ->join('presensi_sessions', 'presensi_sessions.id', '=', 'presensi_records.presensi_session_id')
                ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
                ->whereNull('presensi_sessions.deleted_at')
                ->whereNull('event_agendas.deleted_at')
                ->whereIn('presensi_records.status', ['hadir', 'tidak', 'izin'])
                ->selectRaw(implode(', ', $columns), $bindings)
                ->first();

            $data = [];

            for ($month = 1; $month <= 12; $month++) {
                foreach (['internal_present', 'internal_absent', 'external_present', 'external_absent'] as $series) {
                    $data[$series][] = (int) ($totals?->{"{$series}_{$month}"} ?? 0);
                }
            }

            return [
                'datasets' => [
                    $this->dataset('Internal Hadir', $data['internal_present'], '#16a34a'),
                    $this->dataset('Internal Tidak Hadir', $data['internal_absent'], '#86efac'),
                    $this->dataset('Eksternal Hadir', $data['external_present'], '#2563eb'),
                    $this->dataset('Eksternal Tidak Hadir', $data['external_absent'], '#93c5fd'),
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

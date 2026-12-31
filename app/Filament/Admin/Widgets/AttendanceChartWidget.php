<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;

class AttendanceChartWidget extends ChartWidget
{
    protected ?string $heading = 'Grafik Kehadiran';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return Cache::remember('dashboard.admin.attendance-chart.'.now()->year, now()->addMinutes(10), function (): array {
            $labels = [];
            $columns = [];
            $bindings = [];
            $yearStart = now()->startOfYear();

            for ($month = 1; $month <= 12; $month++) {
                $labels[] = date('M', mktime(0, 0, 0, $month, 1));
                $from = $yearStart->copy()->addMonths($month - 1);
                $until = $from->copy()->addMonth();

                foreach (['hadir', 'terlambat'] as $status) {
                    $alias = $status === 'hadir' ? 'present' : 'late';
                    $columns[] = "SUM(CASE WHEN status = ? AND scanned_at >= ? AND scanned_at < ? THEN 1 ELSE 0 END) AS {$alias}_{$month}";
                    array_push($bindings, $status, $from, $until);
                }
            }

            $totals = Attendance::query()
                ->whereIn('status', ['hadir', 'terlambat'])
                ->where('scanned_at', '>=', $yearStart)
                ->where('scanned_at', '<', $yearStart->copy()->addYear())
                ->selectRaw(implode(', ', $columns), $bindings)
                ->first();

            $presentData = [];
            $lateData = [];

            for ($month = 1; $month <= 12; $month++) {
                $presentData[] = (int) ($totals?->{"present_{$month}"} ?? 0);
                $lateData[] = (int) ($totals?->{"late_{$month}"} ?? 0);
            }

            return [
                'datasets' => [
                    [
                        'label' => 'Hadir',
                        'data' => $presentData,
                        'borderColor' => '#22c55e',
                        'backgroundColor' => 'rgba(34, 197, 94, 0.5)',
                        'fill' => true,
                    ],
                    [
                        'label' => 'Terlambat',
                        'data' => $lateData,
                        'borderColor' => '#f59e0b',
                        'backgroundColor' => 'rgba(245, 158, 11, 0.5)',
                        'fill' => true,
                    ],
                ],
                'labels' => $labels,
            ];
        });
    }
}

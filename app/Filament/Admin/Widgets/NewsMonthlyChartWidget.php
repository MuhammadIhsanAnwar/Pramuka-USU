<?php

namespace App\Filament\Admin\Widgets;

use App\Models\NewsPost;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;

class NewsMonthlyChartWidget extends ChartWidget
{
    protected ?string $pollingInterval = '120s';

    protected ?string $heading = 'Grafik Berita Bulanan';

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
                        'text' => 'Jumlah Berita',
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
        return Cache::remember('dashboard.admin.news-chart.'.now()->year, now()->addMinutes(10), function (): array {
            $labels = [];
            $columns = [];
            $bindings = [];
            $yearStart = now()->startOfYear();

            for ($month = 1; $month <= 12; $month++) {
                $labels[] = date('M', mktime(0, 0, 0, $month, 1));
                $from = $yearStart->copy()->addMonths($month - 1);
                $until = $from->copy()->addMonth();
                $columns[] = "SUM(CASE WHEN published_at >= ? AND published_at < ? THEN 1 ELSE 0 END) AS month_{$month}";
                array_push($bindings, $from, $until);
            }

            $totals = NewsPost::query()
                ->published()
                ->where('published_at', '>=', $yearStart)
                ->where('published_at', '<', $yearStart->copy()->addYear())
                ->selectRaw(implode(', ', $columns), $bindings)
                ->first();
            $data = [];

            for ($month = 1; $month <= 12; $month++) {
                $data[] = (int) ($totals?->{"month_{$month}"} ?? 0);
            }

            return [
                'datasets' => [
                    [
                        'label' => 'Berita Publish',
                        'data' => $data,
                        'backgroundColor' => '#C9A227',
                    ],
                ],
                'labels' => $labels,
            ];
        });
    }
}

<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class WebsiteVisitChartWidget extends ChartWidget
{
    protected ?string $pollingInterval = '120s';

    protected ?string $heading = 'Kunjungan Website (30 Hari Terakhir)';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Tanggal',
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Jumlah Kunjungan',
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
        $endDate = today();
        $startDate = $endDate->copy()->subDays(29);
        $visitsByDate = DB::table('website_visits')
            ->whereBetween('visit_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->pluck('visit_count', 'visit_date')
            ->map(fn (mixed $visitCount): int => (int) $visitCount);

        $labels = [];
        $data = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateKey = $date->toDateString();
            $labels[] = $date->format('d/m');
            $data[] = $visitsByDate->get($dateKey, 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Kunjungan',
                    'data' => $data,
                    'borderColor' => '#3E271A',
                    'backgroundColor' => 'rgba(201, 162, 39, 0.2)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }
}

<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\AdminStatsOverview;
use App\Filament\Admin\Widgets\AttendanceChartWidget;
use App\Filament\Admin\Widgets\NewsMonthlyChartWidget;
use App\Filament\Admin\Widgets\WebsiteVisitChartWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dasbor Admin';

    protected static ?string $navigationLabel = 'Dasbor Admin';

    public function getWidgets(): array
    {
        return [
            AdminStatsOverview::class,
            WebsiteVisitChartWidget::class,
            AttendanceChartWidget::class,
            NewsMonthlyChartWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}

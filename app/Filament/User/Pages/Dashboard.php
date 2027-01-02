<?php

namespace App\Filament\User\Pages;

use App\Filament\Admin\Widgets\AttendanceChartWidget;
use App\Filament\Admin\Widgets\NewsMonthlyChartWidget;
use App\Filament\User\Widgets\UserDashboardSummaryWidget;
use App\Filament\User\Widgets\UserPersonalAttendanceChartWidget;
use App\Filament\User\Widgets\UserStatsOverviewWidget;
use App\Filament\User\Widgets\UserWebsiteVisitChartWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dasbor Pengguna';

    public function getWidgets(): array
    {
        return [
            UserDashboardSummaryWidget::class,
            UserStatsOverviewWidget::class,
            UserWebsiteVisitChartWidget::class,
            UserPersonalAttendanceChartWidget::class,
            AttendanceChartWidget::class,
            NewsMonthlyChartWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
        ];
    }
}

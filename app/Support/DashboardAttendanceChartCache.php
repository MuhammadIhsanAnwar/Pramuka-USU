<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class DashboardAttendanceChartCache
{
    private const VERSION_KEY = 'dashboard.attendance-chart.version';

    public static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 0);
    }

    public static function invalidate(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }
}

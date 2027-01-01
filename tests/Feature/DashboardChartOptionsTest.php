<?php

namespace Tests\Feature;

use App\Filament\Admin\Widgets\AttendanceChartWidget;
use App\Filament\Admin\Widgets\NewsMonthlyChartWidget;
use App\Filament\Admin\Widgets\WebsiteVisitChartWidget;
use App\Filament\User\Widgets\UserPersonalAttendanceChartWidget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionMethod;
use Tests\TestCase;

class DashboardChartOptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendance_and_news_charts_use_integer_counts_and_descriptive_axes(): void
    {
        $attendanceOptions = $this->getChartOptions(new AttendanceChartWidget);
        $newsOptions = $this->getChartOptions(new NewsMonthlyChartWidget);
        $websiteVisitOptions = $this->getChartOptions(new WebsiteVisitChartWidget);
        $personalAttendanceOptions = $this->getChartOptions(new UserPersonalAttendanceChartWidget);

        foreach ([
            [$attendanceOptions, 'Jumlah Presensi'],
            [$newsOptions, 'Jumlah Berita'],
            [$websiteVisitOptions, 'Jumlah Kunjungan'],
            [$personalAttendanceOptions, 'Jumlah Presensi'],
        ] as [$options, $unit]) {
            $this->assertTrue($options['scales']['y']['beginAtZero']);
            $this->assertSame(1, $options['scales']['y']['ticks']['stepSize']);
            $this->assertSame(0, $options['scales']['y']['ticks']['precision']);
            $this->assertSame($unit, $options['scales']['y']['title']['text']);
        }

        $this->assertSame('Bulan', $attendanceOptions['scales']['x']['title']['text']);
        $this->assertSame('Bulan', $newsOptions['scales']['x']['title']['text']);
        $this->assertSame('Tanggal', $websiteVisitOptions['scales']['x']['title']['text']);
        $this->assertSame('Bulan', $personalAttendanceOptions['scales']['x']['title']['text']);
    }

    private function getChartOptions(AttendanceChartWidget|NewsMonthlyChartWidget|WebsiteVisitChartWidget|UserPersonalAttendanceChartWidget $widget): array
    {
        $method = new ReflectionMethod($widget, 'getOptions');

        return $method->invoke($widget);
    }
}

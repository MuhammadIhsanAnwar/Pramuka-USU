<?php

namespace App\Filament\User\Pages;

use App\Models\SiteSetting;
use App\Services\AttendanceReportService;
use Filament\Actions\Action;
use Filament\Pages\Page;

class AttendanceMatrix extends Page
{
    protected static ?string $title = 'Rekapitulasi Presensi';

    protected static ?string $navigationLabel = 'Rekapitulasi Presensi';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-table-cells';

    protected static string|\UnitEnum|null $navigationGroup = 'Kegiatan';

    protected string $view = 'filament.user.attendance-matrix';

    public array $availableYears = [];

    public array $months = [];

    public int $year;

    public string $exportMonth = '';

    public array $activityThresholds = [];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Unduh PDF (Semua Bulan)')
                ->icon('heroicon-o-document-text')
                ->url(fn (): string => route('reports.user_attendance_matrix.pdf', ['year' => $this->year]))
                ->openUrlInNewTab(),
            Action::make('exportExcel')
                ->label('Unduh Excel (Semua Bulan)')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (): string => route('reports.user_attendance_matrix.excel', ['year' => $this->year]))
                ->openUrlInNewTab(),
        ];
    }

    public function mount(AttendanceReportService $reports): void
    {
        $this->activityThresholds = SiteSetting::attendanceActivityThresholds();
        $this->availableYears = $reports->availableYears();
        $this->year = $this->availableYears[0] ?? (int) now()->year;
        $this->loadMonths($reports);
    }

    public function updatedYear(AttendanceReportService $reports): void
    {
        $this->year = in_array($this->year, $this->availableYears, true)
            ? $this->year
            : ($this->availableYears[0] ?? (int) now()->year);
        $this->exportMonth = '';
        $this->loadMonths($reports);
    }

    private function loadMonths(AttendanceReportService $reports): void
    {
        $this->months = $reports->monthlyMatrix($this->year);
    }
}

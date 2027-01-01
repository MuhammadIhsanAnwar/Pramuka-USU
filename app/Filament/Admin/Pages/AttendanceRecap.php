<?php

namespace App\Filament\Admin\Pages;

use App\Services\AttendanceReportService;
use Filament\Actions\Action;
use Filament\Pages\Page;

class AttendanceRecap extends Page
{
    protected static ?string $title = 'Rekapitulasi Kegiatan';

    protected static ?string $navigationLabel = 'Rekapitulasi Kegiatan';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Kegiatan';

    protected string $view = 'filament.admin.rekapitulasi-presensi';

    public array $activities = [];

    public array $availableYears = [];

    public int $year;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('PDF Rekap Kegiatan')
                ->icon('heroicon-o-document-text')
                ->url(fn (): string => route('reports.attendance_recap.pdf', ['year' => $this->year]))
                ->openUrlInNewTab(),
            Action::make('exportExcel')
                ->label('Excel Rekap Kegiatan')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (): string => route('reports.attendance_recap.excel', ['year' => $this->year]))
                ->openUrlInNewTab(),
        ];
    }

    public function mount(AttendanceReportService $reports): void
    {
        $this->availableYears = $reports->availableYears();
        $this->year = $this->availableYears[0] ?? (int) now()->year;
        $this->loadActivities($reports);
    }

    public function updatedYear(AttendanceReportService $reports): void
    {
        $this->year = in_array($this->year, $this->availableYears, true)
            ? $this->year
            : ($this->availableYears[0] ?? (int) now()->year);
        $this->loadActivities($reports);
    }

    private function loadActivities(AttendanceReportService $reports): void
    {
        $this->activities = $reports->activitySummaries($this->year);
    }
}

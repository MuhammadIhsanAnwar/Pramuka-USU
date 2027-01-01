<?php

namespace App\Filament\User\Pages;

use App\Services\AttendanceReportService;
use Filament\Actions\Action;
use Filament\Pages\Page;

class AttendanceActivityDetail extends Page
{
    protected static ?string $slug = 'attendance-activity/{source}/{activityId}';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.user.attendance-activity-detail';

    public array $detail = [];

    public string $detailSource = '';

    public string $detailId = '';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Unduh PDF')
                ->icon('heroicon-o-document-text')
                ->url(fn (): string => route('reports.user_attendance_activity.pdf', [
                    'source' => $this->detailSource,
                    'id' => $this->detailId,
                ]))
                ->openUrlInNewTab(),
            Action::make('exportExcel')
                ->label('Unduh Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (): string => route('reports.user_attendance_activity.excel', [
                    'source' => $this->detailSource,
                    'id' => $this->detailId,
                ]))
                ->openUrlInNewTab(),
        ];
    }

    public function mount(string $source, string $activityId, AttendanceReportService $reports): void
    {
        $this->detailSource = $source;
        $this->detailId = $activityId;
        $this->detail = $reports->activityDetail($source, $activityId);
    }

    public function getTitle(): string
    {
        return $this->detail['activity']['name'] ?? 'Detail Kegiatan';
    }
}

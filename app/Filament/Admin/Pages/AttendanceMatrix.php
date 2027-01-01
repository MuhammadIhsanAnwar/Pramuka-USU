<?php

namespace App\Filament\Admin\Pages;

use App\Models\SiteSetting;
use App\Services\AttendanceReportService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class AttendanceMatrix extends Page
{
    protected static ?string $title = 'Rekapitulasi Presensi';

    protected static ?string $navigationLabel = 'Rekapitulasi Presensi';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-table-cells';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Kegiatan';

    protected string $view = 'filament.admin.attendance-matrix';

    public array $availableYears = [];

    public array $months = [];

    public int $year;

    public string $exportMonth = '';

    public array $activityThresholds = [];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('attendanceThresholds')
                ->label('Atur Ambang Keaktifan')
                ->icon('heroicon-o-adjustments-horizontal')
                ->modalHeading('Atur Ambang Persentase Keaktifan')
                ->modalDescription('Klasifikasi keaktifan anggota mengikuti persentase tertinggi antara kegiatan internal dan eksternal.')
                ->modalSubmitActionLabel('Simpan Ambang')
                ->fillForm(fn (): array => SiteSetting::attendanceActivityThresholds())
                ->form([
                    TextInput::make('very_active')
                        ->label('Sangat Aktif mulai (%)')
                        ->numeric()
                        ->rules(['required', 'integer', 'min:0', 'max:100'])
                        ->required()
                        ->helperText('Batas minimum kategori Sangat Aktif.'),
                    TextInput::make('active')
                        ->label('Aktif mulai (%)')
                        ->numeric()
                        ->rules(['required', 'integer', 'min:0', 'max:100'])
                        ->required()
                        ->helperText('Batas minimum kategori Aktif.'),
                    TextInput::make('less_active')
                        ->label('Kurang Aktif mulai (%)')
                        ->numeric()
                        ->rules(['required', 'integer', 'min:0', 'max:100'])
                        ->required()
                        ->helperText('Di bawah batas ini anggota dikategorikan Tidak Aktif.'),
                ])
                ->action(function (array $data): void {
                    $thresholds = [
                        'very_active' => (int) $data['very_active'],
                        'active' => (int) $data['active'],
                        'less_active' => (int) $data['less_active'],
                    ];

                    if (! SiteSetting::hasValidAttendanceActivityThresholds($thresholds)) {
                        Notification::make()
                            ->title('Ambang keaktifan tidak valid')
                            ->body('Urutannya harus Sangat Aktif > Aktif > Kurang Aktif.')
                            ->danger()
                            ->send();

                        return;
                    }

                    DB::transaction(function () use ($thresholds): void {
                        foreach (SiteSetting::ATTENDANCE_ACTIVITY_THRESHOLD_SETTINGS as $key => $definition) {
                            $setting = SiteSetting::query()
                                ->where('setting_key', $key)
                                ->firstOrFail();
                            $setting->setting_value = [$thresholds[$definition['name']]];
                            $setting->save();
                        }
                    });

                    Notification::make()
                        ->title('Ambang keaktifan berhasil disimpan')
                        ->success()
                        ->send();
                }),
            Action::make('exportPdf')
                ->label('Unduh PDF (Semua Bulan)')
                ->icon('heroicon-o-document-text')
                ->url(fn (): string => route('reports.attendance_matrix.pdf', ['year' => $this->year]))
                ->openUrlInNewTab(),
            Action::make('exportExcel')
                ->label('Unduh Excel (Semua Bulan)')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (): string => route('reports.attendance_matrix.excel', ['year' => $this->year]))
                ->openUrlInNewTab(),
        ];
    }

    public function mount(AttendanceReportService $reports): void
    {
        SiteSetting::ensureAttendanceActivityThresholdSettings();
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

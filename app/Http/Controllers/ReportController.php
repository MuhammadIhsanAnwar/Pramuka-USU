<?php

namespace App\Http\Controllers;

use App\Exports\ArrayReportExport;
use App\Exports\AttendanceMatrixExport;
use App\Exports\UserDataExport;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\NewsPost;
use App\Models\User;
use App\Services\AttendanceReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function newsPdf(): Response
    {
        return $this->pdfResponse('Laporan Berita', $this->newsRows(), ['Judul', 'Kategori', 'Penulis', 'Status', 'Publish', 'Viewer']);
    }

    public function newsExcel()
    {
        return Excel::download(new ArrayReportExport($this->newsRows(), ['Judul', 'Kategori', 'Penulis', 'Status', 'Publish', 'Viewer']), 'laporan-berita.xlsx');
    }

    public function agendaPdf(): Response
    {
        return $this->pdfResponse('Laporan Agenda', $this->agendaRows(), ['Nama', 'Lokasi', 'Status', 'Mulai', 'Dibuat Oleh']);
    }

    public function agendaExcel()
    {
        return Excel::download(new ArrayReportExport($this->agendaRows(), ['Nama', 'Lokasi', 'Status', 'Mulai', 'Dibuat Oleh']), 'laporan-agenda.xlsx');
    }

    public function attendancePdf(): Response
    {
        return $this->pdfResponse('Laporan Presensi', $this->attendanceRows(), ['User', 'Agenda', 'Status', 'Waktu Scan', 'Latitude', 'Longitude']);
    }

    public function attendanceExcel()
    {
        return Excel::download(new ArrayReportExport($this->attendanceRows(), ['User', 'Agenda', 'Status', 'Waktu Scan', 'Latitude', 'Longitude']), 'laporan-presensi.xlsx');
    }

    public function attendanceRecapPdf(Request $request, AttendanceReportService $reports): Response
    {
        $year = $this->validatedYear($request, $reports);

        return $this->pdfResponse(
            'Rekapitulasi Kegiatan '.$year,
            $this->attendanceRecapRows($year, $reports),
            ['Nama Kegiatan', 'Jenis', 'Tanggal Kegiatan', 'Hadir', 'Tidak Hadir'],
        );
    }

    public function attendanceRecapExcel(Request $request, AttendanceReportService $reports)
    {
        $year = $this->validatedYear($request, $reports);
        $headers = ['Nama Kegiatan', 'Jenis', 'Tanggal Kegiatan', 'Hadir', 'Tidak Hadir'];

        return Excel::download(
            new ArrayReportExport($this->attendanceRecapRows($year, $reports), $headers),
            'rekapitulasi-kegiatan-'.$year.'.xlsx',
        );
    }

    public function attendanceActivityPdf(string $source, string $id, AttendanceReportService $reports): Response
    {
        $detail = $reports->activityDetail($source, $id);
        $filename = 'presensi-kegiatan-'.str($detail['activity']['name'])->slug().'.pdf';

        return Pdf::loadView('reports.attendance-activity', compact('detail'))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    public function attendanceActivityExcel(string $source, string $id, AttendanceReportService $reports)
    {
        $export = $reports->activityDetailExportData($source, $id);
        $name = str($export['name'])->slug();

        return Excel::download(
            new ArrayReportExport($export['rows'], $export['headers']),
            'presensi-kegiatan-'.$name.'.xlsx',
        );
    }

    public function attendanceMatrixPdf(Request $request, AttendanceReportService $reports): Response
    {
        $year = $this->validatedYear($request, $reports);
        $monthNumber = $this->validatedMonth($request);
        $months = $this->selectedMonths($reports->monthlyMatrix($year), $monthNumber);
        $filename = 'rekapitulasi-presensi-'.$year.($monthNumber ? '-bulan-'.$monthNumber : '').'.pdf';

        return Pdf::loadView('reports.attendance-matrix', [
            'year' => $year,
            'months' => $months,
        ])->setPaper('a3', 'landscape')->download($filename);
    }

    public function attendanceMatrixExcel(Request $request, AttendanceReportService $reports)
    {
        $year = $this->validatedYear($request, $reports);
        $monthNumber = $this->validatedMonth($request);
        $months = $this->selectedMonths($reports->monthlyMatrix($year), $monthNumber);
        $filename = 'rekapitulasi-presensi-'.$year.($monthNumber ? '-bulan-'.$monthNumber : '').'.xlsx';

        return Excel::download(new AttendanceMatrixExport($months), $filename);
    }

    public function userPdf(): Response
    {
        return $this->pdfResponse('Laporan User', $this->userRows(), ['Nama', 'Email', 'Role', 'Jenis User', 'Aktif']);
    }

    public function userExcel()
    {
        return Excel::download(new ArrayReportExport($this->userRows(), ['Nama', 'Email', 'Role', 'Jenis User', 'Aktif']), 'laporan-user.xlsx');
    }

    public function userDataPdf(): Response
    {
        return $this->pdfResponse('Data Pengguna', $this->userDataRows(), ['Nama', 'Email', 'Role', 'Jenis User', 'Aktif']);
    }

    public function userDataExcel()
    {
        return Excel::download(new UserDataExport, 'data-pengguna.xlsx');
    }

    private function pdfResponse(string $title, array $rows, array $headers): Response
    {
        $pdf = Pdf::loadView('reports.table', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(strtolower(str_replace(' ', '-', $title)).'.pdf');
    }

    /**
     * @return array<int, array<int, string|int|null>>
     */
    private function newsRows(): array
    {
        return NewsPost::query()
            ->with(['category', 'author'])
            ->latest()
            ->get()
            ->map(static fn (NewsPost $newsPost): array => [
                $newsPost->title,
                $newsPost->category?->name,
                $newsPost->author?->name,
                $newsPost->status,
                $newsPost->published_at?->format('d M Y'),
                $newsPost->viewer_count,
            ])
            ->all();
    }

    /**
     * @return array<int, array<int, string|int|null>>
     */
    private function agendaRows(): array
    {
        return EventAgenda::query()
            ->with('creator')
            ->latest('starts_at')
            ->get()
            ->map(static fn (EventAgenda $agenda): array => [
                $agenda->name,
                $agenda->location,
                $agenda->status,
                $agenda->starts_at?->format('d M Y H:i'),
                $agenda->creator?->name,
            ])
            ->all();
    }

    /**
     * @return array<int, array<int, string|int|null>>
     */
    private function attendanceRows(): array
    {
        return Attendance::query()
            ->with(['user', 'agenda'])
            ->latest('scanned_at')
            ->get()
            ->map(static fn (Attendance $attendance): array => [
                $attendance->user?->name,
                $attendance->agenda?->name,
                $attendance->status,
                $attendance->scanned_at?->format('d M Y H:i'),
                $attendance->latitude,
                $attendance->longitude,
            ])
            ->all();
    }

    /**
     * @return array<int, array<int, string|int|null>>
     */
    private function userRows(): array
    {
        return User::query()
            ->with('roles')
            ->latest()
            ->get()
            ->map(static fn (User $user): array => [
                $user->name,
                $user->email,
                $user->roles->pluck('name')->join(', '),
                $user->jenis_user?->value ?? $user->jenis_user,
                $user->is_active ? 'Ya' : 'Tidak',
            ])
            ->all();
    }

    private function userDataRows(): array
    {
        return User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->with('roles')
            ->latest()
            ->get()
            ->map(static fn (User $user): array => [
                $user->name,
                $user->email,
                $user->roles->pluck('name')->join(', '),
                $user->jenis_user?->value ?? $user->jenis_user,
                $user->is_active ? 'Ya' : 'Tidak',
            ])
            ->all();
    }

    private function attendanceRecapRows(int $year, AttendanceReportService $reports): array
    {
        return array_map(static fn (array $activity): array => [
            $activity['name'],
            $activity['type_label'],
            $activity['date'],
            $activity['present_count'],
            $activity['absent_count'],
        ], $reports->activitySummaries($year));
    }

    private function validatedYear(Request $request, AttendanceReportService $reports): int
    {
        $availableYears = $reports->availableYears();
        $validated = $request->validate([
            'year' => ['nullable', 'integer', Rule::in($availableYears)],
        ]);

        return (int) ($validated['year'] ?? $availableYears[0] ?? now()->year);
    }

    private function validatedMonth(Request $request): ?int
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
        ]);

        return isset($validated['month']) ? (int) $validated['month'] : null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $months
     * @return array<int, array<string, mixed>>
     */
    private function selectedMonths(array $months, ?int $monthNumber): array
    {
        if ($monthNumber === null) {
            return $months;
        }

        return array_values(array_filter(
            $months,
            static fn (array $month): bool => $month['number'] === $monthNumber,
        ));
    }
}

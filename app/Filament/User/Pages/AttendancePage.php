<?php

namespace App\Filament\User\Pages;

use App\Filament\Concerns\YearFilterable;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Support\DashboardAttendanceChartCache;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Str;
use UnitEnum;

class AttendancePage extends Page implements HasTable
{
    use InteractsWithTable;
    use YearFilterable;

    protected function getTableHeader(): View|Htmlable|null
    {
        return $this->getYearFilterHeader();
    }

    protected function getTableQuery(): Builder|Relation
    {
        return $this->applyYearFilter(
            EventAgenda::query()
                ->published()
                ->with([
                    'attendances' => fn ($query) => $query->where('user_id', Filament::auth()->id()),
                    'presensiSessions' => fn ($query) => $query->orderBy('starts_at'),
                    'presensiSessions.records' => fn ($query) => $query
                        ->where('user_id', Filament::auth()->id())
                        ->orderByDesc('scanned_at'),
                ])
                ->orderBy('starts_at'),
            'starts_at',
        );
    }

    public function mount(): void
    {
        $this->createExpiredAttendancesForCurrentUser();
    }

    private function createExpiredAttendancesForCurrentUser(): void
    {
        $userId = Filament::auth()->id();

        if (! $userId) {
            return;
        }

        $insertedRows = false;
        $timestamp = now();

        EventAgenda::published()
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->whereDoesntHave('presensiSessions')
            ->whereDoesntHave('attendances', fn ($query) => $query->where('user_id', $userId))
            ->select('id')
            ->chunkById(100, function ($agendas) use ($userId, $timestamp, &$insertedRows): void {
                $records = $agendas->map(static fn ($agenda): array => [
                    'id' => (string) Str::uuid(),
                    'user_id' => $userId,
                    'event_agenda_id' => $agenda->id,
                    'status' => 'tidak',
                    'scanned_at' => null,
                    'method' => 'auto',
                    'notes' => 'Presensi otomatis ditandai tidak hadir karena melewati batas waktu.',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])->all();

                if ($records !== []) {
                    Attendance::query()->insertOrIgnore($records);
                    $insertedRows = true;
                }
            });

        $user = Filament::auth()->user();
        if ($user) {
            PresensiSession::query()
                ->select('presensi_sessions.*')
                ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
                ->whereNull('event_agendas.deleted_at')
                ->whereIn('event_agendas.status', ['published', 'publish'])
                ->whereIn('presensi_sessions.status', ['published', 'publish'])
                ->whereRaw('COALESCE(presensi_sessions.ends_at, event_agendas.ends_at) < ?', [$timestamp])
                ->whereDoesntHave('records', fn ($query) => $query->where('user_id', $userId))
                ->chunkById(100, function ($sessions) use ($user, $userId, $timestamp, &$insertedRows): void {
                    $records = $sessions
                        ->filter(fn (PresensiSession $session): bool => $session->targets($user))
                        ->map(static fn (PresensiSession $session): array => [
                            'id' => (string) Str::uuid(),
                            'user_id' => $userId,
                            'presensi_session_id' => $session->id,
                            'status' => 'tidak',
                            'scanned_at' => null,
                            'method' => 'auto',
                            'notes' => 'Presensi otomatis ditandai tidak hadir karena melewati batas waktu.',
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ])->all();

                    if ($records !== []) {
                        PresensiRecord::query()->insertOrIgnore($records);
                        $insertedRows = true;
                    }
                }, 'presensi_sessions.id', 'id');
        }

        if ($insertedRows) {
            DashboardAttendanceChartCache::invalidate();
        }
    }

    private function attendanceRecordFor(EventAgenda $agenda, bool $withPhoto = false): Attendance|PresensiRecord|null
    {
        $records = $agenda->attendances->concat(
            $agenda->presensiSessions->flatMap(fn ($session) => $session->records),
        );

        if ($withPhoto) {
            $records = $records->filter(fn (Attendance|PresensiRecord $record): bool => filled($record->photo_path));
        }

        return $records
            ->sortByDesc(fn (Attendance|PresensiRecord $record): int => $record->scanned_at?->getTimestamp() ?? 0)
            ->first();
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('name')
                ->label('Nama Kegiatan')
                ->searchable()
                ->sortable(),
            TextColumn::make('type')
                ->label('Jenis Kegiatan')
                ->formatStateUsing(fn (?string $state): string => match ($state) {
                    'internal' => 'Internal',
                    'external' => 'Eksternal',
                    default => '-',
                })
                ->badge(),
            TextColumn::make('organizer')
                ->label('Penyelenggara')
                ->placeholder('-')
                ->wrap(),
            TextColumn::make('location')
                ->label('Lokasi')
                ->placeholder('-')
                ->wrap(),
            TextColumn::make('sasaran')
                ->label('Sasaran')
                ->getStateUsing(fn (EventAgenda $record): string => $record->presensiSessions->first()?->targetTypeLabel() ?? 'Peserta Didik dan Pembina')
                ->wrap(),
            TextColumn::make('waktu_kegiatan')
                ->label('Waktu Kegiatan')
                ->getStateUsing(fn (EventAgenda $record): string => collect([
                    $record->starts_at?->format('d/m/Y H:i'),
                    $record->ends_at?->format('d/m/Y H:i'),
                ])->filter()->join(' – ') ?: '-')
                ->wrap(),
            TextColumn::make('waktu_presensi')
                ->label('Waktu Presensi')
                ->getStateUsing(function (EventAgenda $record): string {
                    $session = $record->presensiSessions->first();

                    return collect([
                        $session?->starts_at?->format('d/m/Y H:i'),
                        $session?->ends_at?->format('d/m/Y H:i'),
                    ])->filter()->join(' – ') ?: '-';
                })
                ->wrap(),
            ImageColumn::make('bukti')
                ->label('Bukti Hadir')
                ->getStateUsing(fn (EventAgenda $record) => $this->attendanceRecordFor($record, withPhoto: true)?->photo_path)
                ->disk('public_storage')
                ->height(48)
                ->width(48)
                ->extraImgAttributes([
                    'loading' => 'lazy',
                    'decoding' => 'async',
                    'style' => 'object-fit:cover;border-radius:8px;',
                ])
                ->url(fn (?string $state): ?string => filled($state) ? \Illuminate\Support\Facades\Storage::disk('public_storage')->url($state) : null)
                ->openUrlInNewTab(),
            BadgeColumn::make('status_presensi')
                ->label('Status Presensi')
                ->getStateUsing(function (EventAgenda $record): ?string {
                    $attendance = $this->attendanceRecordFor($record);
                    if ($attendance) {
                        return $attendance->status;
                    }

                    $session = $record->presensiSessions->first();
                    $endsAt = $session?->ends_at ?? $record->ends_at;

                    return $endsAt !== null && now()->greaterThanOrEqualTo($endsAt) ? 'tidak' : null;
                })
                ->colors([
                    'success' => 'hadir',
                    'secondary' => 'izin',
                    'danger' => ['alpha', 'tidak'],
                ])
                ->formatStateUsing(fn (?string $state): string => match ($state) {
                    'hadir' => 'Hadir',
                    'izin' => 'Izin',
                    'tidak' => 'Tidak Hadir',
                    'alpha' => 'Tidak',
                    default => 'Belum Presensi',
                }),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            ViewAction::make('lakukan_presensi')
                ->label('Lakukan Presensi')
                ->modalHeading('Lakukan Presensi')
                ->modalWidth('4xl')
                ->modalCancelAction(false)
                ->extraModalWindowAttributes(['class' => 'user-attendance-modal'])
                ->disabled(function (EventAgenda $record): bool {
                    $session = $record->presensiSessions->first();
                    $startsAt = $session?->starts_at ?? $record->starts_at;
                    $endsAt = $session?->ends_at ?? $record->ends_at;

                    return $this->attendanceRecordFor($record) !== null
                        || ($startsAt !== null && now()->lt($startsAt))
                        || ($endsAt !== null && now()->greaterThanOrEqualTo($endsAt));
                })
                ->modalContent(fn (EventAgenda $record) => view('filament.user.partials.presensi-gps-modal', [
                    'eventAgenda' => $record,
                    'presensiSession' => $record->presensiSessions->first(),
                ])),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [];
    }

    protected static ?string $title = 'Presensi';

    protected static ?string $slug = 'presensi';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Presensi';

    protected static string|UnitEnum|null $navigationGroup = 'Kegiatan';

    protected string $view = 'filament.user.pages.attendance';
}

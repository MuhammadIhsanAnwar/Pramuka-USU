<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\UserActivityStatusHistory;
use App\Support\UnitMemberOrdering;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AttendanceReportService
{
    private const PRESENT_STATUSES = ['hadir'];

    private const REPORTABLE_STATUSES = ['published', 'publish', 'archived'];

    private const MONTH_NAMES = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * @return array<int, int>
     */
    public function availableYears(): array
    {
        $sessionDates = DB::table('presensi_sessions')
            ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
            ->whereNull('presensi_sessions.deleted_at')
            ->whereNull('event_agendas.deleted_at')
            ->whereIn('presensi_sessions.status', self::REPORTABLE_STATUSES)
            ->whereIn('event_agendas.status', self::REPORTABLE_STATUSES)
            ->whereIn(DB::raw('LOWER(event_agendas.type)'), ['internal', 'external'])
            ->selectRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at) as starts_at')
            ->pluck('starts_at');

        $legacyDates = DB::table('event_agendas')
            ->whereNull('event_agendas.deleted_at')
            ->whereIn('event_agendas.status', self::REPORTABLE_STATUSES)
            ->whereIn(DB::raw('LOWER(event_agendas.type)'), ['internal', 'external'])
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('presensi_sessions')
                    ->whereColumn('presensi_sessions.event_agenda_id', 'event_agendas.id')
                    ->whereNull('presensi_sessions.deleted_at');
            })
            ->pluck('starts_at');

        return collect($sessionDates)
            ->merge($legacyDates)
            ->filter()
            ->map(static fn (string $date): int => (int) Carbon::parse($date)->year)
            ->push((int) now()->year)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function activitySummaries(int $year): array
    {
        $activities = $this->activitiesForYear($year);

        if ($activities === []) {
            return [];
        }

        $users = $this->usersForActivities($activities);
        $statusHistory = $this->statusHistoryForUsers($users, $activities);
        $summaries = [];

        foreach ($activities as $activity) {
            $eligibleCount = 0;
            $presentCount = 0;

            foreach ($users as $user) {
                $record = $activity['records'][(string) $user->getKey()] ?? null;

                $attendanceMark = $this->attendanceMarkForActivity($user, $activity, $record, $statusHistory);

                if ($attendanceMark === null) {
                    continue;
                }

                $eligibleCount++;
                $presentCount += (int) $attendanceMark;
            }

            $summaries[] = [
                'source' => $activity['source'],
                'id' => $activity['id'],
                'name' => $activity['name'],
                'type_label' => $this->activityTypeLabel($activity['type']),
                'date' => $this->activityDateRange($activity),
                'sort_timestamp' => $activity['starts_at']->getTimestamp(),
                'present_count' => $presentCount,
                'absent_count' => $eligibleCount - $presentCount,
            ];
        }

        usort($summaries, static fn (array $left, array $right): int => $right['sort_timestamp'] <=> $left['sort_timestamp']);

        return array_map(static function (array $activity): array {
            unset($activity['sort_timestamp']);

            return $activity;
        }, $summaries);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function monthlyMatrix(int $year): array
    {
        $activities = $this->activitiesForYear($year);

        if ($activities === []) {
            return [];
        }

        $users = $this->usersForActivities($activities);
        $statusHistory = $this->statusHistoryForUsers($users, $activities);
        $thresholds = SiteSetting::attendanceActivityThresholds();
        $activitiesByMonth = collect($activities)->groupBy(
            static fn (array $activity): int => $activity['starts_at']->month,
        )->sortKeys();
        $months = [];

        foreach ($activitiesByMonth as $monthNumber => $monthActivities) {
            $activityCodeCounts = [];
            $memberRows = [];
            $memberIndexes = [];

            foreach ($users as $user) {
                $memberId = (string) $user->getKey();
                $memberIndexes[$memberId] = count($memberRows);
                $memberRows[] = [
                    'id' => $memberId,
                    'name' => $user->name ?: '-',
                    'satuan' => $user->satuan ?: '-',
                    'jabatan' => $user->jabatan ?: '-',
                    'nta' => $user->nta ?: '-',
                    'cells' => [],
                    'hi' => 0,
                    'he' => 0,
                    'ai' => 0,
                    'ae' => 0,
                    'internal_total' => 0,
                    'external_total' => 0,
                ];
            }

            $activityRows = [];

            foreach ($monthActivities as $activity) {
                $activityType = $activity['type'];
                $code = $activity['starts_at']->format('j').($activityType === 'internal' ? 'i' : 'e');
                $activityCodeCounts[$code] = ($activityCodeCounts[$code] ?? 0) + 1;
                $columnLabel = $activityCodeCounts[$code] === 1
                    ? $code
                    : $code.'-'.$activityCodeCounts[$code];
                $eligibleCount = 0;
                $presentCount = 0;
                $key = $activity['key'];

                foreach ($users as $user) {
                    $memberId = (string) $user->getKey();
                    $record = $activity['records'][$memberId] ?? null;

                    $attendanceMark = $this->attendanceMarkForActivity($user, $activity, $record, $statusHistory);

                    if ($attendanceMark === null) {
                        continue;
                    }

                    $eligibleCount++;
                    $isPresent = $attendanceMark;
                    $presentCount += (int) $isPresent;
                    $rowIndex = $memberIndexes[$memberId];
                    $memberRows[$rowIndex]['cells'][$key] = $isPresent ? 'H' : 'A';

                    if ($activityType === 'internal') {
                        $memberRows[$rowIndex]['internal_total']++;
                        $memberRows[$rowIndex][$isPresent ? 'hi' : 'ai']++;
                    } else {
                        $memberRows[$rowIndex]['external_total']++;
                        $memberRows[$rowIndex][$isPresent ? 'he' : 'ae']++;
                    }
                }

                $activityRows[] = [
                    'key' => $key,
                    'source' => $activity['source'],
                    'id' => $activity['id'],
                    'name' => $activity['name'],
                    'type' => $activityType,
                    'type_label' => $this->activityTypeLabel($activityType),
                    'date' => $activity['starts_at']->format('d/m/Y H:i'),
                    'sort_timestamp' => $activity['starts_at']->getTimestamp(),
                    'column_label' => $columnLabel,
                    'present_count' => $presentCount,
                    'absent_count' => $eligibleCount - $presentCount,
                ];
            }

            foreach ($memberRows as &$memberRow) {
                $memberRow['internal_percentage'] = $memberRow['internal_total'] > 0
                    ? (int) round($memberRow['hi'] / $memberRow['internal_total'] * 100)
                    : 0;
                $memberRow['external_percentage'] = $memberRow['external_total'] > 0
                    ? (int) round($memberRow['he'] / $memberRow['external_total'] * 100)
                    : 0;
                $memberRow['activity_status'] = $memberRow['internal_total'] + $memberRow['external_total'] > 0
                    ? $this->activityLabel(max($memberRow['internal_percentage'], $memberRow['external_percentage']), $thresholds)
                    : 'Tidak Aktif';
            }
            unset($memberRow);

            $months[] = [
                'number' => (int) $monthNumber,
                'name' => self::MONTH_NAMES[$monthNumber],
                'activities' => $activityRows,
                'members' => $memberRows,
            ];
        }

        return $months;
    }

    /**
     * @return array{internal: array{attended: int, total: int}, external: array{attended: int, total: int}}
     */
    public function memberActivityTotals(User $user, int $year): array
    {
        $totals = [
            'internal' => ['attended' => 0, 'total' => 0],
            'external' => ['attended' => 0, 'total' => 0],
        ];
        $userId = (string) $user->getKey();
        $activities = $this->activitiesForYear($year, (int) $user->getKey());
        $statusHistory = $this->statusHistoryForUsers(collect([$user]), $activities);

        foreach ($activities as $activity) {
            $record = $activity['records'][$userId] ?? null;
            $attendanceMark = $this->attendanceMarkForActivity($user, $activity, $record, $statusHistory);

            if ($attendanceMark === null) {
                continue;
            }

            $type = $activity['type'] === 'internal' ? 'internal' : 'external';
            $totals[$type]['total']++;
            $totals[$type]['attended'] += (int) $attendanceMark;
        }

        return $totals;
    }

    /**
     * @return array{activity: array<string, string>, attendees: array<int, array<string, string>>}
     */
    public function activityDetail(string $source, string $id): array
    {
        $activity = $this->findActivity($source, $id);
        $attendees = array_values(array_filter(
            $activity['records'],
            static fn (array $record): bool => in_array($record['status'], self::PRESENT_STATUSES, true),
        ));
        $attendees = UnitMemberOrdering::sortRows($attendees);

        return [
            'activity' => [
                'name' => $activity['name'],
                'type' => $this->activityTypeLabel($activity['type']),
                'activity_date' => $activity['agenda_starts_at']?->format('d/m/Y H:i') ?? '-',
                'attendance_date' => $activity['presensi_starts_at']?->format('d/m/Y H:i') ?? '-',
                'date' => $activity['starts_at']->format('d/m/Y H:i'),
                'location' => $activity['location'] ?: '-',
                'organizer' => $activity['organizer'] ?: '-',
                'description' => $activity['description'] ?: '-',
                'target' => $activity['target'] ?: '-',
            ],
            'attendees' => array_map(static function (array $record): array {
                return [
                    'name' => $record['name'],
                    'satuan' => $record['satuan'],
                    'jabatan' => $record['jabatan'],
                    'nta' => $record['nta'],
                    'proof_url' => $record['proof_url'] ?? '',
                    'attendance_at' => $record['attendance_at'],
                ];
            }, $attendees),
        ];
    }

    /**
     * @return array{name: string, headers: array<int, string>, rows: array<int, array<int, string>>}
     */
    public function activityDetailExportData(string $source, string $id): array
    {
        $detail = $this->activityDetail($source, $id);
        $activity = $detail['activity'];
        $headers = [
            'Nama Kegiatan',
            'Jenis Kegiatan',
            'Tanggal Kegiatan',
            'Mulai Presensi',
            'Lokasi',
            'Penyelenggara',
            'Deskripsi',
            'Nama',
            'Satuan',
            'Jabatan',
            'NTA',
            'Waktu Presensi',
        ];
        $metadata = [
            $activity['name'],
            $activity['type'],
            $activity['activity_date'],
            $activity['attendance_date'],
            $activity['location'],
            $activity['organizer'],
            $activity['description'],
        ];
        $rows = [];

        foreach ($detail['attendees'] as $attendee) {
            $rows[] = [
                ...$metadata,
                $attendee['name'],
                $attendee['satuan'],
                $attendee['jabatan'],
                $attendee['nta'],
                $attendee['attendance_at'],
            ];
        }

        if ($rows === []) {
            $rows[] = [...$metadata, '-', '-', '-', '-', '-'];
        }

        return [
            'name' => $activity['name'],
            'headers' => $headers,
            'rows' => $rows,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function activitiesForYear(int $year, ?int $onlyUserId = null): array
    {
        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end = $start->copy()->addYear();
        /** @var Collection<int, PresensiSession> $sessions */
        $sessions = PresensiSession::query()
            ->select('presensi_sessions.*')
            ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
            ->whereNull('presensi_sessions.deleted_at')
            ->with([
                'agenda.attendances' => fn ($query) => $query
                    ->whereNull('deleted_at')
                    ->when($onlyUserId !== null, fn ($query) => $query->where('user_id', $onlyUserId))
                    ->with('user'),
                'records' => fn ($query) => $query
                    ->whereNull('deleted_at')
                    ->when($onlyUserId !== null, fn ($query) => $query->where('user_id', $onlyUserId))
                    ->with('user'),
            ])
            ->whereNull('event_agendas.deleted_at')
            ->whereIn('event_agendas.status', self::REPORTABLE_STATUSES)
            ->whereIn('presensi_sessions.status', self::REPORTABLE_STATUSES)
            ->whereIn(DB::raw('LOWER(event_agendas.type)'), ['internal', 'external'])
            ->whereRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at) >= ?', [$start])
            ->whereRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at) < ?', [$end])
            ->whereRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at) <= ?', [now()])
            ->orderByRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at)')
            ->get();

        $activities = [];

        foreach ($sessions as $session) {
            $activity = $this->sessionActivity($session);

            if ($activity !== null) {
                $activities[] = $activity;
            }
        }

        /** @var Collection<int, EventAgenda> $legacyAgendas */
        $legacyAgendas = EventAgenda::query()
            ->with([
                'attendances' => fn ($query) => $query
                    ->whereNull('deleted_at')
                    ->when($onlyUserId !== null, fn ($query) => $query->where('user_id', $onlyUserId))
                    ->with('user'),
            ])
            ->whereIn('status', self::REPORTABLE_STATUSES)
            ->whereIn(DB::raw('LOWER(type)'), ['internal', 'external'])
            ->where('starts_at', '>=', $start)
            ->where('starts_at', '<', $end)
            ->where('starts_at', '<=', now())
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('presensi_sessions')
                    ->whereColumn('presensi_sessions.event_agenda_id', 'event_agendas.id')
                    ->whereNull('presensi_sessions.deleted_at');
            })
            ->orderBy('starts_at')
            ->get();

        foreach ($legacyAgendas as $agenda) {
            $activities[] = $this->legacyAgendaActivity($agenda);
        }

        usort($activities, static fn (array $left, array $right): int => $left['starts_at'] <=> $right['starts_at']);

        return $activities;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function sessionActivity(PresensiSession $session): ?array
    {
        $agenda = $session->agenda;

        if (! $agenda) {
            return null;
        }

        $startsAt = $session->starts_at ?? $agenda->starts_at;

        if (! $startsAt) {
            return null;
        }

        return [
            'key' => 'session:'.$session->getKey(),
            'source' => 'session',
            'id' => (string) $session->getKey(),
            'name' => $session->name ?: $agenda->name,
            'type' => strtolower((string) $agenda->type),
            'starts_at' => $startsAt,
            'ends_at' => $session->ends_at ?? $agenda->ends_at,
            'is_closed' => in_array(strtolower((string) $session->status), ['archived', 'arsip'], true)
                || in_array(strtolower((string) $agenda->status), ['archived', 'arsip'], true),
            'agenda_starts_at' => $agenda->starts_at,
            'presensi_starts_at' => $session->starts_at,
            'location' => $session->location ?: $agenda->location,
            'organizer' => $agenda->organizer,
            'description' => $session->description ?: $agenda->description,
            'target' => $session->targetTypeLabel(),
            'target_user_kinds' => $session->targetUserKinds(),
            'records' => $this->recordMap($session->records->concat($agenda->attendances)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function legacyAgendaActivity(EventAgenda $agenda): array
    {
        return [
            'key' => 'agenda:'.$agenda->getKey(),
            'source' => 'agenda',
            'id' => (string) $agenda->getKey(),
            'name' => $agenda->name,
            'type' => strtolower((string) $agenda->type),
            'starts_at' => $agenda->starts_at,
            'ends_at' => $agenda->ends_at,
            'is_closed' => in_array(strtolower((string) $agenda->status), ['archived', 'arsip'], true),
            'agenda_starts_at' => $agenda->starts_at,
            'presensi_starts_at' => null,
            'location' => $agenda->location,
            'organizer' => $agenda->organizer,
            'description' => $agenda->description,
            'target' => 'Semua anggota aktif',
            'target_user_kinds' => null,
            'records' => $this->recordMap($agenda->attendances),
        ];
    }

    /**
     * @param  Collection<int, PresensiRecord|Attendance>  $records
     * @return array<string, array<string, string>>
     */
    private function recordMap(Collection $records): array
    {
        $mapped = [];

        foreach ($records as $record) {
            $user = $record->user;

            if (! $user) {
                continue;
            }

            $userId = (string) $record->user_id;
            $status = $this->normalizeAttendanceStatus((string) $record->status);

            $existing = $mapped[$userId] ?? null;
            if ($existing !== null) {
                $existingIsPresent = $existing['status'] === 'hadir';
                $recordIsPresent = $status === 'hadir';
                if ($existingIsPresent) {
                    if (blank($existing['proof_url']) && filled($record->photo_path)) {
                        $mapped[$userId]['proof_path'] = $record->photo_path;
                        $mapped[$userId]['proof_url'] = $record->photoUrl;
                    }

                    continue;
                }

                if (! $recordIsPresent) {
                    continue;
                }
            }

            $mapped[$userId] = [
                'user_id' => $userId,
                'status' => $status,
                'attendance_at' => $record->scanned_at?->format('d/m/Y H:i') ?? '-',
                'name' => $user->name ?: '-',
                'satuan' => $user->satuan ?: '-',
                'jabatan' => $user->jabatan ?: '-',
                'nta' => $user->nta ?: '-',
                'proof_path' => (string) ($record->photo_path ?? ''),
                'proof_url' => filled($record->photo_path)
                    ? Storage::disk('public_storage')->url($record->photo_path)
                    : '',
            ];
        }

        return $mapped;
    }

    /**
     * @param  array<int, array<string, mixed>>  $activities
     * @return Collection<int, User>
     */
    private function usersForActivities(array $activities): Collection
    {
        $recordedUserIds = collect($activities)
            ->flatMap(static fn (array $activity): array => array_keys($activity['records']))
            ->unique()
            ->values()
            ->all();

        if ($activities === []) {
            return collect();
        }

        $through = collect($activities)
            ->max(static fn (array $activity) => $activity['ends_at'] ?? $activity['starts_at']);
        $historyUserIds = Schema::hasTable('user_activity_status_histories')
            ? UserActivityStatusHistory::query()
                ->where('effective_at', '<=', $through)
                ->whereHas('user', fn (Builder $query) => $query
                    ->whereDoesntHave('roles', fn (Builder $roles) => $roles->where('name', RoleName::Admin->value)))
                ->distinct()
                ->pluck('user_id')
                ->all()
            : [];

        $users = UnitMemberOrdering::apply(User::withTrashed()
            ->with('roles')
            ->where(function (Builder $query) use ($recordedUserIds, $historyUserIds): void {
                $query->where(function (Builder $activeMembers): void {
                    $activeMembers
                        ->where('is_active', true)
                        ->whereDoesntHave('roles', fn (Builder $roles) => $roles->where('name', RoleName::Admin->value));
                });

                if ($recordedUserIds !== []) {
                    $query->orWhereIn('id', $recordedUserIds);
                }

                if ($historyUserIds !== []) {
                    $query->orWhereIn('id', $historyUserIds);
                }
            }))
            ->get();

        $statusHistory = $this->statusHistoryForUsers($users, $activities);

        return $users->filter(function (User $user) use ($activities, $statusHistory): bool {
            if ($user->is_active && ! $user->trashed()) {
                return true;
            }

            foreach ($activities as $activity) {
                $status = $this->membershipStatusForActivity($user, $activity, $statusHistory);

                if ($status !== null && $status['is_active']) {
                    return true;
                }
            }

            return false;
        })->values();
    }

    /**
     * @param  Collection<int, User>  $users
     * @param  array<int, array<string, mixed>>  $activities
     * @return array<string, Collection<int, UserActivityStatusHistory>>
     */
    private function statusHistoryForUsers(Collection $users, array $activities): array
    {
        if ($users->isEmpty() || $activities === [] || ! Schema::hasTable('user_activity_status_histories')) {
            return [];
        }

        return UserActivityStatusHistory::query()
            ->whereIn('user_id', $users->map(static fn (User $user): int => (int) $user->getKey())->all())
            ->where('effective_at', '<=', now())
            ->orderBy('effective_at')
            ->get()
            ->groupBy(static fn (UserActivityStatusHistory $history): string => (string) $history->user_id)
            ->all();
    }

    /**
     * @param  array<string, Collection<int, UserActivityStatusHistory>>  $statusHistory
     * @return array{membership_stage: string, is_active: bool}|null
     */
    private function membershipStatusAt(User $user, Carbon $at, array $statusHistory): ?array
    {
        if ($user->created_at !== null && $at->lt($user->created_at)) {
            return null;
        }

        $status = null;

        foreach ($statusHistory[(string) $user->getKey()] ?? [] as $history) {
            if ($history->effective_at->gt($at)) {
                break;
            }

            $status = [
                'membership_stage' => $history->membership_stage,
                'is_active' => $history->is_active,
            ];
        }

        if ($status === null) {
            $status = [
                'membership_stage' => $user->isCalonAnggota() ? 'candidate' : 'member',
                'is_active' => (bool) $user->is_active,
            ];
        }

        if ($user->trashed() && $user->deleted_at !== null && ! $at->lt($user->deleted_at)) {
            $status['is_active'] = false;
        }

        return $status;
    }

    /**
     * @param  array<string, mixed>  $activity
     * @param  array<string, Collection<int, UserActivityStatusHistory>>  $statusHistory
     * @return array{membership_stage: string, is_active: bool}|null
     */
    private function membershipStatusForActivity(User $user, array $activity, array $statusHistory): ?array
    {
        $activityStartsAt = $activity['starts_at'];
        $createdAt = $user->created_at;

        if ($createdAt !== null && $createdAt->gt($activityStartsAt)) {
            $activityEndsAt = $activity['ends_at'] ?? null;

            if ($activityEndsAt !== null && $createdAt->gt(Carbon::parse($activityEndsAt))) {
                return null;
            }

            // A user who joins while attendance is open is eligible from the
            // account creation time, provided the session has not ended.
            $activityStartsAt = $createdAt;
        }

        return $this->membershipStatusAt($user, $activityStartsAt, $statusHistory);
    }

    /**
     * Returns true for present, false for eligible absence, and null when the
     * member was not yet eligible for this activity.
     *
     * @param  array<string, mixed>  $activity
     * @param  array<string, string>|null  $record
     * @param  array<string, Collection<int, UserActivityStatusHistory>>  $statusHistory
     */
    private function attendanceMarkForActivity(User $user, array $activity, ?array $record, array $statusHistory): ?bool
    {
        // A saved presence record is the source of truth for attendance. It must
        // remain counted even if a later profile/status change or a target rule
        // would otherwise hide the member from the historical denominator.
        if ($record !== null && in_array($this->normalizeAttendanceStatus($record['status']), self::PRESENT_STATUSES, true)) {
            return true;
        }

        $status = $this->membershipStatusForActivity($user, $activity, $statusHistory);

        if ($status === null || ! $status['is_active']) {
            return null;
        }

        if (is_array($activity['target_user_kinds'])) {
            $userKind = $user->jenis_user?->value;

            if (! is_string($userKind) || ! in_array($userKind, $activity['target_user_kinds'], true)) {
                return null;
            }
        }

        if ($status['membership_stage'] === 'candidate') {
            if ($this->currentMembershipStage($user, $statusHistory) !== 'candidate') {
                // Once a candidate becomes a member, their old absences from
                // candidate-period activities no longer belong in the member
                // attendance denominator. A saved presence was already kept
                // above, so only those historical absences become ineligible.
                return null;
            }

            return $record !== null || $this->activityHasEnded($activity) ? false : null;
        }

        if ($record !== null) {
            return false;
        }

        return $this->activityHasEnded($activity) ? false : null;
    }

    /** @param array<string, mixed> $activity */
    private function activityHasEnded(array $activity): bool
    {
        if ((bool) ($activity['is_closed'] ?? false)) {
            return true;
        }

        $endsAt = $activity['ends_at'] ?? null;

        return $endsAt !== null && Carbon::parse($endsAt)->lte(now());
    }

    private function normalizeAttendanceStatus(string $status): string
    {
        $status = mb_strtolower(trim($status));

        return $status === 'terlambat' ? 'hadir' : $status;
    }

    /**
     * @param  array<string, Collection<int, UserActivityStatusHistory>>  $statusHistory
     */
    private function currentMembershipStage(User $user, array $statusHistory): string
    {
        $history = $statusHistory[(string) $user->getKey()] ?? collect();
        $latest = $history->last();

        return $latest instanceof UserActivityStatusHistory
            ? $latest->membership_stage
            : ($user->isCalonAnggota() ? 'candidate' : 'member');
    }

    /**
     * @return array<string, mixed>
     */
    private function findActivity(string $source, string $id): array
    {
        if ($source === 'session') {
            $session = PresensiSession::query()
                ->with([
                    'agenda',
                    'agenda.attendances' => fn ($query) => $query
                        ->whereNull('deleted_at')
                        ->with('user'),
                    'records' => fn ($query) => $query
                        ->whereNull('deleted_at')
                        ->with('user'),
                ])
                ->whereIn('status', self::REPORTABLE_STATUSES)
                ->whereHas('agenda', fn (Builder $query) => $query
                    ->whereNull('deleted_at')
                    ->whereIn('status', self::REPORTABLE_STATUSES))
                ->findOrFail($id);

            $activity = $this->sessionActivity($session);

            abort_if($activity === null, 404);

            return $activity;
        }

        if ($source === 'agenda') {
            $agenda = EventAgenda::query()
                ->with([
                    'attendances' => fn ($query) => $query
                        ->whereNull('deleted_at')
                        ->with('user'),
                ])
                ->whereIn('status', self::REPORTABLE_STATUSES)
                ->whereNotExists(function ($query): void {
                    $query->selectRaw('1')
                        ->from('presensi_sessions')
                        ->whereColumn('presensi_sessions.event_agenda_id', 'event_agendas.id')
                        ->whereNull('presensi_sessions.deleted_at');
                })
                ->findOrFail($id);

            return $this->legacyAgendaActivity($agenda);
        }

        abort(404);
    }

    private function activityTypeLabel(string $type): string
    {
        return $type === 'external' ? 'Eksternal' : 'Internal';
    }

    /** @param array<string, mixed> $activity */
    private function activityDateRange(array $activity): string
    {
        $startsAt = Carbon::parse($activity['starts_at']);
        $endsAt = $activity['ends_at'] ?? null;

        if ($endsAt === null) {
            return $startsAt->format('d/m/Y');
        }

        $endsAt = Carbon::parse($endsAt);

        return $startsAt->isSameDay($endsAt)
            ? $startsAt->format('d/m/Y')
            : $startsAt->format('d/m/Y').' – '.$endsAt->format('d/m/Y');
    }

    /**
     * @param  array{very_active: int, active: int, less_active: int}  $thresholds
     */
    private function activityLabel(int $percentage, array $thresholds): string
    {
        if ($percentage >= $thresholds['very_active']) {
            return 'Sangat Aktif';
        }

        if ($percentage >= $thresholds['active']) {
            return 'Aktif';
        }

        if ($percentage >= $thresholds['less_active']) {
            return 'Kurang Aktif';
        }

        return 'Tidak Aktif';
    }
}

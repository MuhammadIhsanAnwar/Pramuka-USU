<?php

namespace App\Services;

use App\Enums\UserKind;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class MemberAttendanceActivityService
{
    /**
     * @return array{
     *     internal: array{label: string, percentage: int, attended: int, total: int, activity: string},
     *     external: array{label: string, percentage: int, attended: int, total: int, activity: string},
     *     overall: array{label: string, percentage: int}
     * }
     */
    public function forUser(User $user): array
    {
        $totals = [
            'internal' => ['attended' => 0, 'total' => 0],
            'external' => ['attended' => 0, 'total' => 0],
        ];
        $yearStart = now()->startOfYear();
        $nextYear = $yearStart->copy()->addYear();

        $userKind = $user->jenis_user?->value;

        if (\in_array($userKind, [UserKind::PesertaDidik->value, UserKind::Pembina->value], true)) {
            $sessionTotals = DB::table('presensi_sessions')
                ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
                ->leftJoin('presensi_records', function (JoinClause $join) use ($user): void {
                    $join->on('presensi_records.presensi_session_id', '=', 'presensi_sessions.id')
                        ->where('presensi_records.user_id', '=', $user->getKey())
                        ->whereNull('presensi_records.deleted_at');
                })
                ->leftJoin('attendances', function (JoinClause $join) use ($user): void {
                    $join->on('attendances.event_agenda_id', '=', 'event_agendas.id')
                        ->where('attendances.user_id', '=', $user->getKey())
                        ->whereNull('attendances.deleted_at')
                        ->whereIn('attendances.status', ['hadir', 'terlambat']);
                })
                ->whereNull('presensi_sessions.deleted_at')
                ->whereNull('event_agendas.deleted_at')
                ->whereIn('event_agendas.status', ['published', 'publish', 'archived'])
                ->whereIn('presensi_sessions.status', ['published', 'publish', 'archived'])
                ->where(function ($query) use ($user, $userKind): void {
                    $query->whereIn('presensi_sessions.target_type', ['all', $userKind])
                        ->orWhereExists(function ($recordQuery) use ($user): void {
                            $recordQuery->selectRaw('1')
                                ->from('presensi_records')
                                ->whereColumn('presensi_records.presensi_session_id', 'presensi_sessions.id')
                                ->where('presensi_records.user_id', $user->getKey())
                                ->whereNull('presensi_records.deleted_at');
                        })
                        ->orWhereExists(function ($attendanceQuery) use ($user): void {
                            $attendanceQuery->selectRaw('1')
                                ->from('attendances')
                                ->whereColumn('attendances.event_agenda_id', 'event_agendas.id')
                                ->where('attendances.user_id', $user->getKey())
                                ->whereNull('attendances.deleted_at');
                        });
                })
                ->whereIn(DB::raw('LOWER(event_agendas.type)'), ['internal', 'external', 'eksternal'])
                ->whereRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at) >= ?', [$yearStart])
                ->whereRaw('COALESCE(presensi_sessions.starts_at, event_agendas.starts_at) < ?', [$nextYear])
                ->whereRaw(
                    'COALESCE(presensi_sessions.ends_at, event_agendas.ends_at, presensi_sessions.starts_at, event_agendas.starts_at) < ?',
                    [now()],
                )
                ->selectRaw(
                    "LOWER(event_agendas.type) AS activity_type,
                    COUNT(DISTINCT presensi_sessions.id) AS total,
                    COUNT(DISTINCT CASE WHEN attendances.id IS NOT NULL OR (
                        presensi_records.id IS NOT NULL AND (
                            presensi_records.status IN ('hadir', 'terlambat')
                            OR presensi_records.scanned_at IS NOT NULL
                            OR presensi_records.photo_path IS NOT NULL
                        )
                    ) THEN presensi_sessions.id END) AS attended",
                )
                ->groupByRaw('LOWER(event_agendas.type)')
                ->get();

            $this->addTotals($totals, $sessionTotals);
        }

        $legacyTotals = DB::table('event_agendas')
            ->leftJoin('attendances', function (JoinClause $join) use ($user): void {
                $join->on('attendances.event_agenda_id', '=', 'event_agendas.id')
                    ->where('attendances.user_id', '=', $user->getKey())
                    ->whereNull('attendances.deleted_at')
                    ->whereIn('attendances.status', ['hadir', 'terlambat']);
            })
            ->whereNull('event_agendas.deleted_at')
            ->whereIn('event_agendas.status', ['published', 'publish', 'archived'])
            ->whereIn(DB::raw('LOWER(event_agendas.type)'), ['internal', 'external', 'eksternal'])
            ->where('event_agendas.starts_at', '>=', $yearStart)
            ->where('event_agendas.starts_at', '<', $nextYear)
            ->whereRaw('COALESCE(event_agendas.ends_at, event_agendas.starts_at) < ?', [now()])
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('presensi_sessions')
                    ->whereColumn('presensi_sessions.event_agenda_id', 'event_agendas.id');
            })
            ->selectRaw(
                'LOWER(event_agendas.type) AS activity_type,
                COUNT(DISTINCT event_agendas.id) AS total,
                COUNT(DISTINCT CASE WHEN attendances.id IS NOT NULL THEN event_agendas.id END) AS attended',
            )
            ->groupByRaw('LOWER(event_agendas.type)')
            ->get();

        $this->addTotals($totals, $legacyTotals);

        $thresholds = SiteSetting::attendanceActivityThresholds();

        $activitySummaries = [];

        foreach ($totals as $type => $count) {
            $percentage = $count['total'] > 0
                ? (int) round($count['attended'] / $count['total'] * 100)
                : 0;

            $activitySummaries[$type] = [
                'activity' => $type === 'internal' ? 'Internal' : 'Eksternal',
                'percentage' => $percentage,
                'attended' => $count['attended'],
                'total' => $count['total'],
                'label' => $count['total'] === 0
                    ? 'Tidak Aktif'
                    : $this->activityLabel($percentage, $thresholds),
            ];
        }

        $highestPercentage = max(
            $activitySummaries['internal']['percentage'],
            $activitySummaries['external']['percentage'],
        );
        $hasCompletedActivities = $activitySummaries['internal']['total'] + $activitySummaries['external']['total'] > 0;

        return [
            ...$activitySummaries,
            'overall' => [
                'percentage' => $highestPercentage,
                'label' => $hasCompletedActivities
                    ? $this->activityLabel($highestPercentage, $thresholds)
                    : 'Tidak Aktif',
            ],
        ];
    }

    /**
     * @param  array<string, array{attended: int, total: int}>  $totals
     * @param  iterable<\stdClass>  $rows
     */
    private function addTotals(array &$totals, iterable $rows): void
    {
        foreach ($rows as $row) {
            $type = strtolower($row->activity_type) === 'internal' ? 'internal' : 'external';
            $totals[$type]['total'] += (int) $row->total;
            $totals[$type]['attended'] += (int) $row->attended;
        }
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

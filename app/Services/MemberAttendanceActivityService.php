<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\User;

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
        $totals = app(AttendanceReportService::class)
            ->memberActivityTotals($user, now()->year);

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

<?php

namespace App\Console\Commands;

use App\Enums\RoleName;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use App\Support\DashboardAttendanceChartCache;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class MarkExpiredPresencesAbsent extends Command
{
    protected $signature = 'attendance:mark-expired-absences';

    protected $description = 'Tandai pengguna yang menjadi sasaran dan belum presensi sebagai tidak hadir setelah waktu presensi berakhir.';

    public function handle(): int
    {
        $now = now();
        $inserted = 0;

        PresensiSession::query()
            ->select('presensi_sessions.*')
            ->join('event_agendas', 'event_agendas.id', '=', 'presensi_sessions.event_agenda_id')
            ->whereNull('event_agendas.deleted_at')
            ->whereIn('event_agendas.status', ['published', 'publish', 'archived'])
            ->whereIn('presensi_sessions.status', ['published', 'publish', 'archived'])
            ->where(function ($query) use ($now): void {
                $query->where(function ($sessionQuery) use ($now): void {
                    $sessionQuery->whereNotNull('presensi_sessions.ends_at')
                        ->where('presensi_sessions.ends_at', '<=', $now);
                })->orWhere(function ($agendaQuery) use ($now): void {
                    $agendaQuery->whereNull('presensi_sessions.ends_at')
                        ->whereNotNull('event_agendas.ends_at')
                        ->where('event_agendas.ends_at', '<=', $now);
                })->orWhere(function ($closedQuery): void {
                    $closedQuery->whereIn('presensi_sessions.status', ['archived', 'arsip'])
                        ->orWhereIn('event_agendas.status', ['archived', 'arsip']);
                });
            })
            ->with('agenda')
            ->orderBy('presensi_sessions.id')
            ->chunkById(100, function ($sessions) use (&$inserted, $now): void {
                foreach ($sessions as $session) {
                    $endedAt = $session->ends_at ?? $session->agenda?->ends_at ?? $session->updated_at;
                    if (! $endedAt) {
                        continue;
                    }

                    $users = $this->eligibleUsers($endedAt)
                        ->whereDoesntHave('presensiRecords', fn (Builder $query) => $query->where('presensi_session_id', $session->getKey()))
                        ->orderBy('id');

                    $users->chunkById(500, function ($members) use ($session, $now, &$inserted): void {
                        $records = $members
                            ->filter(fn (User $user): bool => $session->targets($user))
                            ->map(static fn (User $user): array => [
                                'id' => (string) Str::uuid(),
                                'user_id' => $user->getKey(),
                                'presensi_session_id' => $session->getKey(),
                                'status' => 'tidak',
                                'scanned_at' => null,
                                'method' => 'auto',
                                'notes' => 'Presensi otomatis ditandai tidak hadir karena melewati batas waktu.',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ])->all();

                        if ($records !== []) {
                            $inserted += PresensiRecord::query()->insertOrIgnore($records);
                        }
                    });
                }
            }, 'presensi_sessions.id', 'id');

        EventAgenda::query()
            ->whereIn('status', ['published', 'publish', 'archived'])
            ->where(function ($query) use ($now): void {
                $query->where(fn ($endQuery) => $endQuery->whereNotNull('ends_at')->where('ends_at', '<=', $now))
                    ->orWhereIn('status', ['archived', 'arsip']);
            })
            ->whereDoesntHave('presensiSessions')
            ->orderBy('id')
            ->chunkById(100, function ($agendas) use (&$inserted, $now): void {
                foreach ($agendas as $agenda) {
                    $endedAt = $agenda->ends_at ?? $agenda->updated_at;
                    $users = $this->eligibleUsers($endedAt)
                        ->whereDoesntHave('attendances', fn (Builder $query) => $query->where('event_agenda_id', $agenda->getKey()))
                        ->orderBy('id');

                    $users->chunkById(500, function ($members) use ($agenda, $now, &$inserted): void {
                        $records = $members->map(static fn (User $user): array => [
                            'id' => (string) Str::uuid(),
                            'user_id' => $user->getKey(),
                            'event_agenda_id' => $agenda->getKey(),
                            'status' => 'tidak',
                            'scanned_at' => null,
                            'method' => 'auto',
                            'notes' => 'Presensi otomatis ditandai tidak hadir karena melewati batas waktu.',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ])->all();

                        if ($records !== []) {
                            $inserted += Attendance::query()->insertOrIgnore($records);
                        }
                    });
                }
            });

        if ($inserted > 0) {
            DashboardAttendanceChartCache::invalidate();
        }

        $this->info("{$inserted} catatan tidak hadir otomatis dibuat.");

        return self::SUCCESS;
    }

    private function eligibleUsers(Carbon $endedAt): Builder
    {
        return User::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($endedAt): void {
                $query->whereNull('created_at')->orWhere('created_at', '<=', $endedAt);
            })
            ->whereDoesntHave('roles', fn (Builder $query) => $query->where('name', RoleName::Admin->value));
    }
}

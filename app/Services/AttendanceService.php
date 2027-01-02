<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AttendanceService
{
    public function hasRegistered(User $user, EventAgenda $eventAgenda): bool
    {
        return $user->attendances()->where('event_agenda_id', $eventAgenda->id)->exists();
    }

    public function getDistance(EventAgenda $eventAgenda, float $latitude, float $longitude): int
    {
        return $eventAgenda->calculateDistance($latitude, $longitude);
    }

    public function isWithinRadius(EventAgenda $eventAgenda, float $latitude, float $longitude): bool
    {
        if ($eventAgenda->latitude === null || $eventAgenda->longitude === null) {
            return false;
        }

        return $this->getDistance($eventAgenda, $latitude, $longitude) <= ($eventAgenda->radius ?? 500);
    }

    public function createAttendance(
        User $user,
        EventAgenda $eventAgenda,
        UploadedFile $photo,
        float $latitude,
        float $longitude,
        ?string $notes,
        string $userAgent,
        string $ipAddress,
    ): Attendance {
        $photoPath = $this->storePhoto($eventAgenda, $user, $photo);
        $distance = $this->getDistance($eventAgenda, $latitude, $longitude);

        $status = $this->determineStatus($eventAgenda);

        $attendance = Attendance::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'event_agenda_id' => $eventAgenda->id,
            ],
            [
                'scanned_at' => now(),
                'status' => $status,
            ],
        );

        if (! $attendance->wasRecentlyCreated) {
            return $attendance;
        }

        $attendance->forceFill([
            'photo_path' => $photoPath,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'distance' => $distance,
            'method' => 'qr',
            'device' => $userAgent,
            'browser' => $this->browserName($userAgent),
            'ip_address' => $ipAddress,
            'status' => $status,
            'notes' => $notes ?? 'Presensi QR dengan foto dan GPS',
        ])->save();

        app(AdminPanelNotificationService::class)->notify(
            'Presensi baru masuk',
            $user->name.' telah mengirim presensi untuk '.$eventAgenda->name.'.',
            url('/admin/attendances'),
            ['Anggota' => $user->name, 'Kegiatan' => $eventAgenda->name],
        );

        return $attendance;
    }

    public function browserName(string $userAgent): string
    {
        return Str::before($userAgent, ' (');
    }

    protected function determineStatus(EventAgenda $eventAgenda): string
    {
        return 'hadir';
    }

    protected function storePhoto(EventAgenda $eventAgenda, User $user, UploadedFile $photo): string
    {
        $folderName = Str::slug($eventAgenda->name) ?: 'presensi';
        $userName = Str::slug($user->name ?: 'pengguna');
        $userIdentifier = Str::slug((string) $user->getKey());

        return app(AttendancePhotoCompressor::class)->compressAndStore(
            $photo,
            "bukti_presensi/{$folderName}",
            "{$userName}-{$userIdentifier}.jpg",
        );
    }
}

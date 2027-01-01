<?php

namespace App\Services;

use App\Models\PresensiSession;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use LogicException;

class PresensiSessionQrCodeService
{
    public function ensureGenerated(PresensiSession $session, bool $force = false): string
    {
        if (! $session->exists || blank($session->getKey())) {
            throw new LogicException('Sesi presensi harus disimpan sebelum QR dibuat.');
        }

        if (blank($session->qr_token)) {
            $session->qr_token = (string) Str::uuid();
        }

        $qrFileMissing = blank($session->qr_code_path)
            || ! File::exists(public_path('storage/'.$session->qr_code_path));

        if ($force || $qrFileMissing) {
            $relativePath = sprintf('presensi/qr/%s.svg', $session->getKey());

            $session->qr_code_path = app(QrCodeService::class)->generateSvg(
                $this->getSignedScanUrl($session),
                $relativePath,
            );
        }

        $session->saveQuietly();

        return $session->qr_code_path;
    }

    public function getSignedScanUrl(PresensiSession $session): string
    {
        $expiresAt = now()->addDays(30);

        if ($session->ends_at?->isAfter($expiresAt)) {
            $expiresAt = $session->ends_at->copy()->addDay();
        }

        $relativeUrl = URL::temporarySignedRoute(
            'presensi.scan',
            $expiresAt,
            [
                'presensiSession' => $session->getKey(),
                'token' => $session->qr_token,
            ],
            false,
        );

        return rtrim(config('app.url'), '/').$relativeUrl;
    }
}

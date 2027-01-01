<?php

namespace App\Http\Controllers;

use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use App\Services\PresensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class PresensiController extends Controller
{
    public function scan(Request $request, PresensiSession $presensiSession, string $token)
    {
        abort_unless($presensiSession->qr_token === $token, Response::HTTP_FORBIDDEN);

        $user = $request->user();
        if (! $user instanceof User) {
            return redirect()->route('login.with_intended', ['intended' => $request->fullUrl()]);
        }

        abort_unless($presensiSession->targets($user), Response::HTTP_FORBIDDEN);

        if ($user->presensiRecords()->where('presensi_session_id', $presensiSession->id)->exists()) {
            return redirect()->route('agenda.index')
                ->with('status', 'Anda sudah melakukan presensi untuk sesi ini.');
        }

        $relative = url()->temporarySignedRoute(
            'presensi.submit',
            now()->addHours(6),
            [
                'presensiSession' => $presensiSession->id,
                'token' => $token,
            ],
            false,
        );

        $signedSubmitUrl = rtrim(config('app.url'), '/').$relative;

        return view('presensi.session-scan', [
            'session' => $presensiSession,
            'signedSubmitUrl' => $signedSubmitUrl,
        ]);
    }

    public function submit(Request $request, PresensiSession $presensiSession, string $token, PresensiService $presensiService): RedirectResponse
    {
        abort_unless($presensiSession->qr_token === $token, Response::HTTP_FORBIDDEN);
        $user = $request->user();
        abort_unless($user instanceof User && $presensiSession->targets($user), Response::HTTP_FORBIDDEN);

        $validated = $request->validate([
            'photo' => ['required', 'image', 'max:5120'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $latitude = (float) $validated['latitude'];
        $longitude = (float) $validated['longitude'];

        if (! $presensiService->isWithinRadius($presensiSession, $latitude, $longitude)) {
            $distance = $presensiService->getDistance($presensiSession, $latitude, $longitude);

            return back()
                ->withErrors(['latitude' => sprintf('Anda berada di luar radius presensi (%sm). Jarak saat ini %sm.', $presensiSession->radius ?? 500, $distance)])
                ->withInput();
        }

        $record = $presensiService->createPresensiRecord(
            $user,
            $presensiSession,
            $request->file('photo'),
            $latitude,
            $longitude,
            $validated['notes'] ?? null,
            $request->userAgent() ?? '',
            $request->ip(),
            'qr',
        );

        if (! $record->wasRecentlyCreated) {
            return redirect()->route('agenda.index')->with('status', 'Anda sudah melakukan presensi untuk sesi ini.');
        }

        return redirect()->route('agenda.index')->with('status', 'Presensi berhasil dicatat dan terverifikasi.');
    }

    public function adminUpdateStatus(Request $request, PresensiSession $presensiSession)
    {
        $validated = $request->validate([
            'user_id' => ['required'],
            'status' => ['required', 'in:hadir,tidak'],
            'time_mode' => ['sometimes', 'in:automatic,manual'],
            'scanned_at' => ['nullable', 'date'],
        ]);

        $timeMode = $validated['time_mode'] ?? 'automatic';
        if ($validated['status'] === 'hadir' && $timeMode === 'manual' && blank($validated['scanned_at'] ?? null)) {
            return response()->json([
                'success' => false,
                'message' => 'Isi jam presensi manual terlebih dahulu.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = User::findOrFail($validated['user_id']);
        abort_unless($presensiSession->targets($user), Response::HTTP_FORBIDDEN);

        $record = PresensiRecord::query()
            ->where('user_id', $user->id)
            ->where('presensi_session_id', $presensiSession->id)
            ->first();

        if ($validated['status'] === 'hadir') {
            $scannedAt = $timeMode === 'manual' ? $validated['scanned_at'] : now();
            $method = $timeMode === 'manual' ? 'admin_manual' : 'admin_auto';

            if (! $record) {
                $record = PresensiRecord::create([
                    'user_id' => $user->id,
                    'presensi_session_id' => $presensiSession->id,
                    'scanned_at' => $scannedAt,
                    'status' => 'hadir',
                    'method' => $method,
                    'notes' => 'Presensi dibuat oleh admin.',
                ]);
            } else {
                $record->update([
                    'status' => 'hadir',
                    'scanned_at' => $scannedAt,
                    'method' => $method,
                ]);
            }
        } else {
            if (! $record) {
                $record = PresensiRecord::create([
                    'user_id' => $user->id,
                    'presensi_session_id' => $presensiSession->id,
                    'status' => 'tidak',
                    'scanned_at' => null,
                    'method' => null,
                    'notes' => 'Presensi tidak hadir dibuat oleh admin.',
                ]);
            } else {
                $record->update([
                    'status' => 'tidak',
                    'scanned_at' => null,
                    'method' => null,
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'statusLabel' => $validated['status'] === 'hadir' ? 'Hadir' : 'Tidak Hadir',
                'scannedAt' => $record->scanned_at?->format('d M Y H:i') ?? '-',
                'scannedAtInput' => $record->scanned_at?->format('Y-m-d\\TH:i') ?? '',
                'method' => match ($record->method) {
                    'admin_auto' => 'Admin (Otomatis)',
                    'admin_manual' => 'Admin (Manual)',
                    default => $record->method ? ucfirst($record->method) : '-',
                },
            ]);
        }

        return back()->with('status', sprintf('Status presensi %s berhasil diperbarui.', $user->name));
    }

    public function createViaGps(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'presensi_session_id' => ['required', 'uuid'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $validated = $validator->validated();
        $presensiSession = PresensiSession::where('id', $validated['presensi_session_id'])->firstOrFail();

        $latitude = (float) $validated['latitude'];
        $longitude = (float) $validated['longitude'];

        $presensiService = app(PresensiService::class);

        if (! $presensiService->isWithinRadius($presensiSession, $latitude, $longitude)) {
            $distance = $presensiService->getDistance($presensiSession, $latitude, $longitude);

            return response()->json([
                'success' => false,
                'message' => sprintf('Anda berada di luar radius presensi (%sm). Jarak saat ini %sm.', $presensiSession->radius ?? 500, $distance),
            ], 422);
        }

        $user = $request->user();
        if (! $user instanceof User || ! $presensiSession->targets($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Kegiatan ini tidak menargetkan jenis akun Anda.',
            ], Response::HTTP_FORBIDDEN);
        }

        $status = 'hadir';
        if (isset($presensiSession->starts_at) && now()->greaterThan($presensiSession->starts_at->addMinutes(15))) {
            $status = 'terlambat';
        }

        $record = PresensiRecord::query()->firstOrCreate([
            'user_id' => $user->id,
            'presensi_session_id' => $presensiSession->id,
        ], [
            'scanned_at' => now(),
            'status' => $status,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'method' => 'gps',
            'device' => $request->userAgent() ?? '',
            'ip_address' => $request->ip(),
            'distance' => $presensiService->getDistance($presensiSession, $latitude, $longitude),
            'notes' => 'Presensi via GPS dari dashboard user',
        ]);

        if (! $record->wasRecentlyCreated) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan presensi untuk sesi ini.',
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil dicatat.',
            'status' => ucfirst($record->status),
            'scanned_at' => $record->scanned_at?->format('d F Y H:i:s'),
        ]);
    }
}

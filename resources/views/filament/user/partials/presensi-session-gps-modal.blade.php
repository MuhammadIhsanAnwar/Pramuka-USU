<div class="p-4">
    <h3 class="text-sm font-semibold mb-4">Lakukan Presensi</h3>

    <p class="text-sm text-slate-600 mb-4">Nama: <strong>{{ auth()->user()->name }}</strong></p>
    <p class="text-sm text-slate-600 mb-4">Presensi: <strong>{{ $session->name }}</strong></p>

    <form
        id="presensi-gps-form"
        data-presensi-gps-form
        data-endpoint="{{ route('user.presensi.session.gps') }}"
        data-message-id="presensi-message"
    >
        @csrf
        <input type="hidden" name="presensi_session_id" value="{{ $session->id }}">
        <div class="mb-3">
            <label class="text-xs text-slate-500">Latitude</label>
            <input id="latitude" name="latitude" class="w-full rounded border px-3 py-2 text-sm" readonly>
        </div>
        <div class="mb-3">
            <label class="text-xs text-slate-500">Longitude</label>
            <input id="longitude" name="longitude" class="w-full rounded border px-3 py-2 text-sm" readonly>
        </div>

        @include('presensi.partials.location-map', [
            'mapId' => 'user-presensi-session-location-map',
            'latitudeInputId' => 'latitude',
            'longitudeInputId' => 'longitude',
            'buttonId' => 'btn-get-location',
            'statusId' => 'presensi-location-status',
            'submitButtonId' => 'btn-submit-presensi',
            'targetLatitude' => $session->latitude,
            'targetLongitude' => $session->longitude,
            'radiusMeters' => $session->radius ?? 500,
        ])

        <div class="flex gap-3 mt-4">
            <button type="submit" id="btn-submit-presensi" class="btn btn-secondary" data-presensi-submit hidden disabled>Kirim Presensi</button>
        </div>

        <p id="presensi-message" class="text-sm mt-3"></p>
    </form>

</div>

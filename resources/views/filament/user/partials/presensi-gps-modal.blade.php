<div class="p-4">
    <h3 class="text-sm font-semibold mb-4">Lakukan Presensi</h3>

    <p class="text-sm text-slate-600 mb-4">Nama: <strong>{{ auth()->user()->name }}</strong></p>
    <p class="text-sm text-slate-600 mb-4">Agenda: <strong>{{ $eventAgenda->name }}</strong></p>

    <form
        id="presensi-gps-form"
        data-presensi-gps-form
        data-endpoint="{{ route('user.presensi.gps') }}"
        data-message-id="presensi-message"
    >
        @csrf
        <input type="hidden" name="event_agenda_id" value="{{ $eventAgenda->id }}">
        <div class="mb-3">
            <label class="text-xs text-slate-500">Foto Bukti (opsional)</label>
            <input id="photo" name="photo" type="file" accept="image/*" class="w-full rounded border px-3 py-2 text-sm" />
        </div>
        <div class="mb-3">
            <label class="text-xs text-slate-500">Latitude</label>
            <input id="latitude" name="latitude" class="w-full rounded border px-3 py-2 text-sm" readonly>
        </div>
        <div class="mb-3">
            <label class="text-xs text-slate-500">Longitude</label>
            <input id="longitude" name="longitude" class="w-full rounded border px-3 py-2 text-sm" readonly>
        </div>

        @include('presensi.partials.location-map', [
            'mapId' => 'user-attendance-location-map',
            'latitudeInputId' => 'latitude',
            'longitudeInputId' => 'longitude',
            'buttonId' => 'btn-get-location',
            'statusId' => 'presensi-location-status',
            'submitButtonId' => 'btn-submit-presensi',
            'targetLatitude' => $eventAgenda->latitude,
            'targetLongitude' => $eventAgenda->longitude,
            'radiusMeters' => $eventAgenda->radius ?? 500,
        ])

        <div class="flex gap-3 mt-4">
            <button type="button" id="btn-submit-presensi" class="btn btn-secondary" data-presensi-submit disabled>Kirim Presensi</button>
        </div>

        <p id="presensi-message" class="text-sm mt-3"></p>
    </form>

</div>
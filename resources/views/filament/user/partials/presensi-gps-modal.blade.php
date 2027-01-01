<div class="space-y-4 p-5 sm:p-6">
    <div class="rounded-2xl bg-amber-50 px-4 py-3 text-sm text-slate-700">
        <p>Peserta: <strong>{{ auth()->user()->name }}</strong></p>
        <p class="mt-1">Agenda: <strong>{{ $eventAgenda->name }}</strong></p>
        <p class="mt-1 text-xs text-slate-500">Presensi hanya dapat dikirim dari radius {{ $eventAgenda->radius ?? 500 }} meter.</p>
    </div>

    <form
        id="presensi-gps-form"
        data-presensi-gps-form
        data-endpoint="{{ route('user.presensi.gps') }}"
        data-message-id="presensi-message"
    >
        @csrf
        <input type="hidden" name="event_agenda_id" value="{{ $eventAgenda->id }}">
        <div class="space-y-2">
            <label class="block text-sm font-semibold text-slate-700" for="photo">Foto bukti presensi <span class="text-red-600">*</span></label>
            <input id="photo" name="photo" type="file" accept="image/*" required class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#3E271A] file:px-3 file:py-2 file:font-semibold file:text-white" />
            <p class="text-xs text-slate-500">Unggah foto kegiatan sebagai bukti presensi.</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-2">
        <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-600">Latitude dari GPS</label>
            <input id="latitude" name="latitude" type="text" readonly required tabindex="-1" autocomplete="off" class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3 py-2.5 text-sm text-slate-600" placeholder="Ambil GPS perangkat">
        </div>
        <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-600">Longitude dari GPS</label>
            <input id="longitude" name="longitude" type="text" readonly required tabindex="-1" autocomplete="off" class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3 py-2.5 text-sm text-slate-600" placeholder="Ambil GPS perangkat">
        </div>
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

        <div class="flex flex-col gap-3 pt-1 sm:flex-row">
            <button type="button" id="btn-submit-presensi" class="inline-flex w-full items-center justify-center rounded-xl bg-[#3E271A] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2f1d13] disabled:cursor-not-allowed disabled:opacity-50" data-presensi-submit disabled>Kirim Presensi</button>
        </div>

        <p id="presensi-message" class="text-sm" role="status" aria-live="polite"></p>
    </form>

</div>

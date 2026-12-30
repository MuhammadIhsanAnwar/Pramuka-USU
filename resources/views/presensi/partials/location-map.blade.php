<div
    id="{{ $mapId }}"
    class="rounded-3xl border border-slate-200 bg-slate-50 p-4"
    data-presensi-map
    data-map-mode="attendance"
    data-latitude-input-id="{{ $latitudeInputId }}"
    data-longitude-input-id="{{ $longitudeInputId }}"
    data-locate-button-id="{{ $buttonId }}"
    data-status-id="{{ $statusId }}"
    data-submit-button-id="{{ $submitButtonId }}"
    data-target-latitude="{{ $targetLatitude ?? '' }}"
    data-target-longitude="{{ $targetLongitude ?? '' }}"
    data-radius-meters="{{ $radiusMeters ?? 0 }}"
>
    <div class="h-72 w-full rounded-2xl border border-slate-300" data-presensi-map-canvas role="application" aria-label="Peta OpenStreetMap lokasi presensi"></div>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <button
            type="button"
            id="{{ $buttonId }}"
            class="inline-flex items-center justify-center rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-700"
        >Ambil GPS Perangkat</button>
        <p id="{{ $statusId }}" class="text-sm text-slate-600" role="status" aria-live="polite">
            Tekan tombol untuk meminta izin lokasi dan mengambil GPS dengan akurasi tinggi.
        </p>
    </div>
</div>

@once
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-sA+e2THo0XJTTQaUakHj2yP5Q0X0w/2RwV+6E1v7kDU="
        crossorigin=""
    />
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-o9N1j2n1+cp231vPJv9CEwywzjpn3pWBXLE9m+dwYyM="
        crossorigin=""
    ></script>
    <script src="{{ asset('js/presensi-location-map.js') }}" defer></script>
@endonce

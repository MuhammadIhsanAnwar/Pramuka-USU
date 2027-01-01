<div
    id="{{ $mapId }}"
    class="presensi-location-map rounded-3xl border border-slate-200 bg-slate-50 p-4"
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
    style="position:relative;z-index:0;isolation:isolate;"
>
    <div class="presensi-location-map__canvas h-72 w-full rounded-2xl border border-slate-300" data-presensi-map-canvas role="application" aria-label="Peta OpenStreetMap lokasi presensi" style="height:min(55vh, 20rem);min-height:16rem;width:100%;"></div>
    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs text-slate-600" aria-label="Keterangan penanda peta" style="display:flex;flex-wrap:wrap;align-items:center;gap:.5rem 1.25rem;color:#5f554d;font-size:.75rem;">
        <span class="inline-flex items-center gap-2" style="display:inline-flex;align-items:center;gap:.5rem;"><span style="display:inline-block;width:.75rem;height:.75rem;flex:none;border-radius:50%;background:#059669;"></span>Lokasi presensi</span>
        <span class="inline-flex items-center gap-2" style="display:inline-flex;align-items:center;gap:.5rem;"><span style="display:inline-block;width:.75rem;height:.75rem;flex:none;border:2px solid #fff;border-radius:50%;background:#2563eb;box-shadow:0 1px 4px rgb(15 23 42 / 35%);"></span>Lokasi GPS Anda</span>
        <span class="inline-flex items-center gap-2" style="display:inline-flex;align-items:center;gap:.5rem;"><span style="display:inline-block;width:.75rem;height:.75rem;flex:none;border:1px solid #60a5fa;border-radius:50%;background:#dbeafe;"></span>Perkiraan akurasi GPS</span>
    </div>
    <div class="mt-3 flex flex-col items-start gap-3 sm:flex-row sm:items-center">
        <button
            type="button"
            id="{{ $buttonId }}"
            class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 disabled:cursor-wait disabled:opacity-60"
        >Ambil GPS Perangkat</button>
        <p id="{{ $statusId }}" class="min-w-0 flex-1 text-sm leading-6 text-slate-600" role="status" aria-live="polite">
            Tekan tombol untuk meminta izin lokasi dan mengambil GPS dengan akurasi tinggi.
        </p>
    </div>
    <p data-radius-alert hidden role="alert" style="margin:.75rem 0 0;padding:.75rem 1rem;border:1px solid #fecaca;border-radius:.75rem;background:#fef2f2;color:#b42318;font-size:.875rem;font-weight:600;line-height:1.45;">
        Anda berada di luar radius presensi. Pindah mendekati lokasi kegiatan lalu ambil GPS kembali. Tombol Kirim Presensi akan aktif saat lokasi Anda sudah berada dalam radius.
    </p>
</div>

@once
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script src="{{ asset('js/presensi-location-map.js') }}?v={{ filemtime(public_path('js/presensi-location-map.js')) }}" defer></script>
@endonce

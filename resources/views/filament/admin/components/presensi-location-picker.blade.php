<div
    id="presensi-admin-location-picker"
    class="rounded-xl border border-slate-200 bg-slate-50 p-4 shadow-sm"
    data-presensi-map
    data-map-mode="picker"
    data-select-button-id="presensi-admin-pick-location"
    data-locate-button-id="presensi-admin-use-gps"
    data-status-id="presensi-admin-location-status"
>
    <div class="h-72 rounded-xl border border-slate-300" data-presensi-map-canvas role="application" aria-label="Peta OpenStreetMap untuk lokasi presensi"></div>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <button id="presensi-admin-pick-location" type="button" aria-pressed="false" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
            Pilih pada Peta
        </button>
        <button id="presensi-admin-use-gps" type="button" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
            Gunakan GPS Perangkat
        </button>
    </div>
    <p id="presensi-admin-location-status" class="mt-2 text-sm text-slate-600" role="status" aria-live="polite">
        Tekan “Pilih pada Peta”, lalu klik lokasi presensi. Penanda juga bisa digeser.
    </p>
</div>

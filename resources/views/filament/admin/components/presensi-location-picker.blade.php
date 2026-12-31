<details class="rounded-xl border border-slate-200 bg-slate-50 p-4 shadow-sm" data-presensi-map-disclosure>
    <summary id="presensi-admin-pick-location" class="list-none cursor-pointer rounded-xl bg-amber-500 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-amber-600">
        Pilih pada Peta
    </summary>

    <div
        id="presensi-admin-location-picker"
        class="mt-4"
        data-presensi-map
        data-map-mode="picker"
        data-select-button-id="presensi-admin-pick-location"
        data-locate-button-id="presensi-admin-use-gps"
        data-status-id="presensi-admin-location-status"
    >
        <div class="h-72 rounded-xl border border-slate-300" data-presensi-map-canvas role="application" aria-label="Peta OpenStreetMap untuk lokasi presensi"></div>
        <div class="mt-3 flex flex-wrap items-center gap-3">
            <button id="presensi-admin-use-gps" type="button" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                Gunakan GPS Perangkat
            </button>
            <p id="presensi-admin-location-status" class="text-sm text-slate-600" role="status" aria-live="polite">
                Peta siap dibuka. Klik titik pada peta atau gunakan GPS perangkat.
            </p>
        </div>
    </div>
</details>

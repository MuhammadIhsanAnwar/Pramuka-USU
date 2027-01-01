<div data-presensi-map-picker>
    <button id="presensi-admin-pick-location" type="button" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
        Pilih pada Peta
    </button>

    <dialog class="w-[min(56rem,calc(100vw-2rem))] max-w-none rounded-2xl border-0 p-0 shadow-2xl backdrop:bg-slate-950/60" data-presensi-map-dialog aria-label="Pilih lokasi presensi pada peta">
        <div class="p-4 sm:p-6">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="text-lg font-semibold text-slate-900">Tentukan Titik Presensi</h2>
                <button type="button" data-presensi-map-close class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200" aria-label="Tutup peta">Tutup</button>
            </div>
            <div
                id="presensi-admin-location-picker"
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
                        Klik titik pada peta atau gunakan GPS perangkat.
                    </p>
                </div>
            </div>
        </div>
    </dialog>
</div>

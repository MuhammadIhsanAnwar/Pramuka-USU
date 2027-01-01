<div data-presensi-map-picker>
    <button id="presensi-admin-pick-location" type="button" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
        Pilih pada Peta
    </button>

    <dialog data-presensi-map-dialog aria-label="Pilih lokasi presensi pada peta" style="position:fixed; inset:50% auto auto 50%; transform:translate(-50%, -50%); width:min(900px, calc(100vw - 32px)); max-width:900px; max-height:calc(100vh - 32px); margin:0; padding:0; border:0; border-radius:16px; box-shadow:0 24px 70px rgba(0,0,0,.3); overflow:auto; background:#fff;">
        <div style="padding:20px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:16px;">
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
                <div data-presensi-map-canvas role="application" aria-label="Peta OpenStreetMap untuk lokasi presensi" style="width:100%; height:min(60vh, 520px); min-height:320px; border:1px solid #cbd5e1; border-radius:12px; background:#e5e7eb;"></div>
                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px; margin-top:12px;">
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

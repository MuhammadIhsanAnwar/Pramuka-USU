<div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-slate-900">Titik Lokasi Presensi</h3>
            <p class="mt-1 text-sm text-slate-600">Klik pada peta untuk menetapkan latitude dan longitude presensi.</p>
        </div>
    </div>

    <form id="attendance-location-search-form" data-search-url="{{ route('admin.presensi.place-search') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
        <label class="sr-only" for="attendance-location-search">Cari tempat</label>
        <input
            id="attendance-location-search"
            type="search"
            autocomplete="off"
            placeholder="Cari nama tempat atau alamat"
            class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-amber-800 focus:outline-none focus:ring-2 focus:ring-amber-800/15"
        />
        <button id="attendance-location-search-button" type="submit" class="rounded-xl bg-amber-900 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-950 disabled:cursor-wait disabled:opacity-60">
            Cari
        </button>
    </form>
    <p id="attendance-location-search-status" class="mt-2 text-sm text-slate-600" role="status" aria-live="polite"></p>
    <div id="attendance-location-search-results" class="mt-2 hidden max-h-56 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-sm" role="listbox" aria-label="Hasil pencarian tempat"></div>

    <div id="attendance-location-map" class="mt-4 h-72 w-full rounded-2xl border border-slate-300"></div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="attendance-latitude">Latitude</label>
            <input id="attendance-latitude" name="latitude" type="text" readonly required class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm" />
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="attendance-longitude">Longitude</label>
            <input id="attendance-longitude" name="longitude" type="text" readonly required class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm" />
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <button id="attendance-current-location" type="button" class="rounded-2xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Gunakan Lokasi Perangkat</button>
        <p id="attendance-location-status" class="text-sm text-slate-600">Klik tombol untuk mengambil GPS dari perangkat Anda.</p>
    </div>
</div>

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        window.attendanceLocationPickerInit = window.attendanceLocationPickerInit || function () {
            if (window.attendanceLocationPickerInitialized) {
                return;
            }

            const mapContainer = document.getElementById('attendance-location-map');
            const latitudeInput = document.getElementById('attendance-latitude');
            const longitudeInput = document.getElementById('attendance-longitude');
            const currentLocationButton = document.getElementById('attendance-current-location');
            const statusText = document.getElementById('attendance-location-status');
            const searchForm = document.getElementById('attendance-location-search-form');
            const searchInput = document.getElementById('attendance-location-search');
            const searchButton = document.getElementById('attendance-location-search-button');
            const searchStatus = document.getElementById('attendance-location-search-status');
            const searchResults = document.getElementById('attendance-location-search-results');

            if (!mapContainer || !latitudeInput || !longitudeInput) {
                return;
            }

            if (window.attendanceLocationPickerInitialized) {
                return;
            }

            window.attendanceLocationPickerInitialized = true;

            const initialLat = latitudeInput.value === '' ? 3.5617 : parseFloat(latitudeInput.value);
            const initialLng = longitudeInput.value === '' ? 98.6561 : parseFloat(longitudeInput.value);
            const initialZoom = 6;

            try {
                const map = L.map(mapContainer).setView([initialLat, initialLng], initialZoom);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                const marker = L.marker([initialLat, initialLng], {
                    draggable: true,
                }).addTo(map);

                const updateInputs = (lat, lng) => {
                    latitudeInput.value = lat.toFixed(7);
                    longitudeInput.value = lng.toFixed(7);
                };

                const setMarkerPosition = (lat, lng, accuracy = null) => {
                    const position = L.latLng(lat, lng);
                    marker.setLatLng(position);
                    map.setView(position, 15);
                    updateInputs(lat, lng);
                    statusText.textContent = accuracy === null
                        ? 'Lokasi presensi diperbarui.'
                        : `Lokasi perangkat berhasil diambil. Perkiraan akurasi GPS ±${Math.round(accuracy)} meter.`;
                };

                marker.on('dragend', (event) => {
                    const position = event.target.getLatLng();
                    updateInputs(position.lat, position.lng);
                });

                map.on('click', (event) => {
                    const position = event.latlng;
                    setMarkerPosition(position.lat, position.lng);
                });

                if (searchForm && searchInput && searchButton && searchStatus && searchResults) {
                    searchForm.addEventListener('submit', async (event) => {
                        event.preventDefault();

                        const query = searchInput.value.trim();
                        if (query.length < 3) {
                            searchStatus.textContent = 'Masukkan minimal 3 karakter untuk mencari tempat.';
                            searchResults.replaceChildren();
                            searchResults.classList.add('hidden');
                            return;
                        }

                        const searchUrl = new URL(searchForm.dataset.searchUrl, window.location.origin);
                        searchUrl.searchParams.set('q', query);
                        searchButton.disabled = true;
                        searchStatus.textContent = 'Sedang mencari tempat…';
                        searchResults.replaceChildren();
                        searchResults.classList.add('hidden');

                        try {
                            const response = await fetch(searchUrl, {
                                headers: { Accept: 'application/json' },
                                credentials: 'same-origin',
                            });
                            const payload = await response.json();

                            if (payload.status === 'rate_limited') {
                                searchStatus.textContent = 'Pencarian baru saja digunakan. Tunggu sebentar lalu coba kembali.';
                                return;
                            }

                            if (!response.ok || payload.status !== 'ok') {
                                throw new Error('Layanan pencarian tempat sedang tidak tersedia.');
                            }

                            if (!Array.isArray(payload.results) || payload.results.length === 0) {
                                searchStatus.textContent = 'Tempat tidak ditemukan. Coba kata kunci yang lebih spesifik.';
                                return;
                            }

                            payload.results.forEach((place) => {
                                const resultButton = document.createElement('button');
                                resultButton.type = 'button';
                                resultButton.className = 'block w-full border-b border-slate-100 px-4 py-3 text-left text-sm text-slate-700 last:border-b-0 hover:bg-amber-50 focus:bg-amber-50 focus:outline-none';
                                resultButton.textContent = place.label;
                                resultButton.addEventListener('click', () => {
                                    const latitude = Number(place.latitude);
                                    const longitude = Number(place.longitude);

                                    if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                                        searchStatus.textContent = 'Koordinat tempat tidak valid. Pilih hasil lain.';
                                        return;
                                    }

                                    setMarkerPosition(latitude, longitude);
                                    searchStatus.textContent = `Lokasi dipilih: ${place.label}`;
                                    searchResults.replaceChildren();
                                    searchResults.classList.add('hidden');
                                });
                                searchResults.append(resultButton);
                            });

                            searchStatus.textContent = `${payload.results.length} hasil ditemukan. Pilih salah satu untuk menetapkan titik presensi.`;
                            searchResults.classList.remove('hidden');
                        } catch (error) {
                            searchStatus.textContent = error instanceof Error
                                ? error.message
                                : 'Pencarian gagal. Periksa koneksi lalu coba lagi.';
                        } finally {
                            searchButton.disabled = false;
                        }
                    });
                }

                if (currentLocationButton) {
                    currentLocationButton.addEventListener('click', function () {
                        if (!navigator.geolocation) {
                            statusText.textContent = 'Geolocation tidak didukung di browser Anda.';
                            return;
                        }

                        statusText.textContent = 'Mencari lokasi...';

                        navigator.geolocation.getCurrentPosition(
                            function (position) {
                                setMarkerPosition(
                                    position.coords.latitude,
                                    position.coords.longitude,
                                    position.coords.accuracy,
                                );
                            },
                            function () {
                                statusText.textContent = 'Tidak dapat mengambil lokasi. Pastikan izin lokasi diberikan.';
                            },
                            {
                                enableHighAccuracy: true,
                                maximumAge: 0,
                                timeout: 15000,
                            }
                        );
                    });
                }

                updateInputs(initialLat, initialLng);
                if (statusText) {
                    statusText.textContent = 'Peta berhasil dimuat. Klik peta atau gunakan lokasi perangkat.';
                }
            } catch (error) {
                if (statusText) {
                    statusText.textContent = 'Gagal memuat peta. Pastikan Leaflet berhasil dimuat.';
                }
                console.warn('Attendance location map init failed:', error);
            }
        };

        document.addEventListener('livewire:load', function () {
            window.attendanceLocationPickerInit();
        });

        document.addEventListener('livewire:update', function () {
            window.attendanceLocationPickerInit();
        });
    </script>
@endpush

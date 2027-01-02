(function () {
    'use strict';

    const defaultCenter = [3.5617, 98.6561];
    const mapSelector = '[data-presensi-map]';
    const gpsFormSelector = '[data-presensi-gps-form]';
    const widgetSelector = `${mapSelector}, ${gpsFormSelector}`;

    const parseCoordinate = (value) => {
        if (value === undefined || value === null || value.trim() === '') {
            return Number.NaN;
        }

        return Number(value);
    };

    const findById = (container, id) => {
        if (!container || !id) {
            return null;
        }

        if (container === document) {
            return document.getElementById(id);
        }

        return Array.from(container.querySelectorAll('[id]')).find((element) => element.id === id) || null;
    };

    const initializeMap = (root) => {
        const dialog = root.closest('dialog[data-presensi-map-dialog]');
        const selectButton = findById(root.closest('form') || document, root.dataset.selectButtonId);

        if (dialog && !dialog.open) {
            if (selectButton && !selectButton.dataset.mapDialogReady) {
                selectButton.dataset.mapDialogReady = 'true';
                selectButton.addEventListener('click', () => {
                    dialog.showModal();
                    initializeMap(root);
                    root.setPickerSelectionMode?.(true, 'Klik titik yang akan menjadi lokasi presensi.');
                    window.requestAnimationFrame(() => root.presensiLeafletMap?.invalidateSize(true));
                });

                dialog.querySelector('[data-presensi-map-close]')?.addEventListener('click', () => dialog.close());
                dialog.addEventListener('click', (event) => {
                    if (event.target === dialog) dialog.close();
                });
                dialog.addEventListener('close', () => root.setPickerSelectionMode?.(false, 'Pemilihan titik ditutup.'));
            }

            return;
        }

        if (root.dataset.mapReady) {
            window.requestAnimationFrame(() => root.presensiLeafletMap?.invalidateSize());
            return;
        }

        const canvas = root.querySelector('[data-presensi-map-canvas]');
        const status = findById(root, root.dataset.statusId);
        const radiusAlert = root.querySelector('[data-radius-alert]');
        const locateButton = findById(root, root.dataset.locateButtonId);
        const placeSearchForm = root.querySelector('[data-place-search-form]');
        const placeSearchInput = root.querySelector('[data-place-search-input]');
        const placeSearchSubmit = root.querySelector('[data-place-search-submit]');
        const placeSearchResults = root.querySelector('[data-place-search-results]');
        if (!canvas || !status) {
            return;
        }

        const isPicker = root.dataset.mapMode === 'picker';
        const form = root.closest(gpsFormSelector) || root.closest('form') || document;
        const requiresPhoto = Boolean(form.querySelector('[data-attendance-camera]'));
        const latitudeInput = isPicker
            ? form.querySelector('[data-presensi-location-latitude]')
            : findById(form, root.dataset.latitudeInputId);
        const longitudeInput = isPicker
            ? form.querySelector('[data-presensi-location-longitude]')
            : findById(form, root.dataset.longitudeInputId);
        const radiusInput = isPicker
            ? form.querySelector('[data-presensi-location-radius]')
            : null;
        const submitButton = isPicker
            ? null
            : findById(form, root.dataset.submitButtonId);

        if (!latitudeInput || !longitudeInput) {
            status.textContent = 'Input koordinat tidak ditemukan pada formulir.';
            return;
        }

        root.dataset.mapReady = 'true';

        const updateCoordinates = (latitude, longitude) => {
            latitudeInput.value = latitude.toFixed(7);
            longitudeInput.value = longitude.toFixed(7);
            if (!isPicker) {
                form.dataset.gpsReady = 'true';
                const targetLatitude = parseCoordinate(root.dataset.targetLatitude);
                const targetLongitude = parseCoordinate(root.dataset.targetLongitude);
                const radiusMeters = Math.max(0, Number(root.dataset.radiusMeters || 0));
                const hasTarget = Number.isFinite(targetLatitude) && Number.isFinite(targetLongitude);
                const distance = hasTarget
                    ? getDistanceMeters(latitude, longitude, targetLatitude, targetLongitude)
                    : Number.POSITIVE_INFINITY;
                const withinRadius = hasTarget && distance <= radiusMeters;
                form.dataset.withinRadius = String(withinRadius);
                status.dataset.radiusCheck = withinRadius ? 'inside' : 'outside';
                if (radiusAlert) {
                    radiusAlert.hidden = !hasTarget || withinRadius;
                }

                if (withinRadius) {
                    status.textContent = `Lokasi dalam radius presensi. Jarak ke kegiatan sekitar ${Math.round(distance)} meter (batas ${radiusMeters} meter).`;
                } else if (hasTarget) {
                    status.textContent = `Anda berada di luar radius presensi. Jarak ke kegiatan sekitar ${Math.round(distance)} meter, sedangkan batasnya ${radiusMeters} meter. Presensi tidak dapat dikirim.`;
                } else {
                    status.textContent = 'Lokasi kegiatan belum memiliki titik GPS, jadi presensi tidak dapat dikirim.';
                }

                if (submitButton) {
                    submitButton.hidden = !withinRadius;
                    submitButton.disabled = !(
                        (!requiresPhoto || form.dataset.photoCaptured === 'true')
                        && withinRadius
                    );
                }
            }
            latitudeInput.dispatchEvent(new Event('input', { bubbles: true }));
            latitudeInput.dispatchEvent(new Event('change', { bubbles: true }));
            longitudeInput.dispatchEvent(new Event('input', { bubbles: true }));
            longitudeInput.dispatchEvent(new Event('change', { bubbles: true }));
        };

        if (!window.L) {
            status.textContent = 'Peta tidak dapat dimuat. GPS tetap dapat digunakan untuk mengisi koordinat.';
            locateButton?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    status.textContent = 'Browser ini tidak mendukung GPS. Aktifkan layanan lokasi perangkat.';
                    return;
                }

                locateButton.disabled = true;
                locateButton.textContent = 'Mencari GPS...';
                status.textContent = 'Meminta izin lokasi. Pastikan layanan lokasi perangkat aktif.';
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        updateCoordinates(position.coords.latitude, position.coords.longitude);

                        locateButton.disabled = false;
                        locateButton.textContent = 'Ambil GPS Perangkat';
                        status.textContent = `GPS berhasil diambil dengan perkiraan akurasi ±${Math.round(position.coords.accuracy)} meter.`;
                    },
                    (error) => {
                        const messages = {
                            1: 'Izin lokasi ditolak. Izinkan akses lokasi di pengaturan browser.',
                            2: 'Lokasi tidak tersedia. Pastikan GPS atau layanan lokasi perangkat aktif.',
                            3: 'Pencarian GPS melewati batas waktu. Coba lagi di area dengan sinyal lebih baik.',
                        };

                        locateButton.disabled = false;
                        locateButton.textContent = 'Ambil GPS Perangkat';
                        status.textContent = messages[error.code] || 'GPS gagal dibaca.';
                    },
                    { enableHighAccuracy: true, maximumAge: 0, timeout: 30000 },
                );
            });

            return;
        }

        const targetLatitude = isPicker
            ? parseCoordinate(latitudeInput.value)
            : parseCoordinate(root.dataset.targetLatitude);
        const targetLongitude = isPicker
            ? parseCoordinate(longitudeInput.value)
            : parseCoordinate(root.dataset.targetLongitude);
        const hasTarget = Number.isFinite(targetLatitude)
            && Number.isFinite(targetLongitude)
            && targetLatitude >= -90
            && targetLatitude <= 90
            && targetLongitude >= -180
            && targetLongitude <= 180;
        const radiusMeters = isPicker
            ? Math.max(0, Number(radiusInput?.value || 0))
            : Math.max(0, Number(root.dataset.radiusMeters || 0));
        const center = hasTarget ? [targetLatitude, targetLongitude] : defaultCenter;
        const map = L.map(canvas, { scrollWheelZoom: false }).setView(center, hasTarget ? 17 : 13);

        const invalidateMapSize = () => {
            if (!canvas.clientWidth || !canvas.clientHeight) {
                return;
            }

            map.invalidateSize({ animate: false, pan: false });
        };
        const mapResizeObserver = 'ResizeObserver' in window
            ? new ResizeObserver(() => invalidateMapSize())
            : null;
        mapResizeObserver?.observe(canvas);
        const modalWindow = root.closest('.fi-modal-window');
        if (modalWindow && mapResizeObserver) {
            mapResizeObserver.observe(modalWindow);
        }
        [0, 120, 320, 650].forEach((delay) => {
            window.setTimeout(invalidateMapSize, delay);
        });
        map.on('unload', () => mapResizeObserver?.disconnect());

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        let targetMarker = null;
        let targetCircle = null;
        let userMarker = null;
        let accuracyCircle = null;
        let isSelectingLocation = false;

        const setPickerSelectionMode = (active, message = null) => {
            isSelectingLocation = active;

            if (selectButton) {
                selectButton.setAttribute('aria-pressed', String(active));
                selectButton.textContent = active ? 'Klik titik di Peta…' : 'Pilih pada Peta';
                selectButton.classList.toggle('bg-amber-500', !active);
                selectButton.classList.toggle('hover:bg-amber-600', !active);
                selectButton.classList.toggle('bg-emerald-700', active);
                selectButton.classList.toggle('hover:bg-emerald-800', active);
            }

            if (message) {
                status.textContent = message;
            }
        };

        root.setPickerSelectionMode = setPickerSelectionMode;
        root.presensiLeafletMap = map;

        const updateRadius = () => {
            if (!isPicker || !targetMarker) {
                return;
            }

            const radius = Math.max(0, Number(radiusInput?.value || 0));
            if (radius === 0) {
                if (targetCircle) {
                    map.removeLayer(targetCircle);
                    targetCircle = null;
                }

                return;
            }

            if (targetCircle) {
                targetCircle.setRadius(radius);
            } else {
                targetCircle = L.circle(targetMarker.getLatLng(), {
                    radius,
                    color: '#059669',
                    fillColor: '#10b981',
                    fillOpacity: 0.12,
                }).addTo(map);
            }
        };

        const setPickerLocation = (latitude, longitude, accuracy = null) => {
            const position = L.latLng(latitude, longitude);
            if (!targetMarker) {
                targetMarker = L.marker(position, { draggable: true }).addTo(map);
                targetMarker.on('dragend', () => {
                    const moved = targetMarker.getLatLng();
                    updateCoordinates(moved.lat, moved.lng);
                    updateRadius();
                    status.textContent = 'Titik lokasi presensi diperbarui.';
                });
            } else {
                targetMarker.setLatLng(position);
            }

            if (targetCircle) {
                targetCircle.setLatLng(position);
            }

            updateCoordinates(latitude, longitude);
            updateRadius();
            map.setView(position, 17);
            status.textContent = accuracy === null
                ? 'Titik lokasi presensi diperbarui.'
                : `Lokasi perangkat dipilih. Perkiraan akurasi GPS ±${Math.round(accuracy)} meter.`;
        };

        if (isPicker && placeSearchForm && placeSearchInput && placeSearchSubmit && placeSearchResults) {
            const searchPlaces = async (event) => {
                event.preventDefault();
                const query = placeSearchInput.value.trim();
                if (query.length < 3) {
                    status.textContent = 'Masukkan minimal 3 karakter untuk mencari tempat.';
                    return;
                }
                if (query.length > 160) {
                    status.textContent = 'Pencarian maksimal 160 karakter.';
                    return;
                }

                placeSearchSubmit.disabled = true;
                placeSearchSubmit.textContent = 'Mencari…';
                placeSearchResults.replaceChildren();
                placeSearchResults.style.display = 'none';
                status.textContent = 'Sedang mencari tempat di Indonesia…';

                try {
                    const url = new URL(root.dataset.placeSearchUrl, window.location.origin);
                    url.searchParams.set('q', query);
                    let response = await fetch(url, {
                        headers: { Accept: 'application/json' },
                        credentials: 'same-origin',
                    });
                    let payload = await response.json();

                    if (payload.status === 'rate_limited') {
                        status.textContent = 'Sedang menunggu giliran pencarian…';
                        await new Promise((resolve) => window.setTimeout(resolve, 1100));
                        response = await fetch(url, {
                            headers: { Accept: 'application/json' },
                            credentials: 'same-origin',
                        });
                        payload = await response.json();

                        if (payload.status === 'rate_limited') {
                            status.textContent = 'Pencarian sedang sibuk. Tunggu sebentar lalu coba lagi.';
                            return;
                        }
                    }

                    if (!response.ok || payload.status === 'unavailable') {
                        status.textContent = 'Pencarian tempat sedang tidak tersedia. Coba lagi nanti.';
                        return;
                    }

                    if (!Array.isArray(payload.results) || payload.results.length === 0) {
                        status.textContent = 'Tempat tidak ditemukan. Coba nama tempat atau alamat yang lebih spesifik.';
                        return;
                    }

                    payload.results.forEach((place) => {
                        const resultButton = document.createElement('button');
                        resultButton.type = 'button';
                        resultButton.textContent = place.label;
                        resultButton.style.cssText = 'display:block; width:100%; padding:10px 12px; border:0; border-bottom:1px solid #e2e8f0; background:#fff; color:#1f2937; text-align:left; cursor:pointer;';
                        resultButton.addEventListener('click', () => {
                            setPickerLocation(Number(place.latitude), Number(place.longitude));
                            setPickerSelectionMode(false);
                            placeSearchInput.value = place.label;
                            placeSearchResults.replaceChildren();
                            placeSearchResults.style.display = 'none';
                        });
                        placeSearchResults.append(resultButton);
                    });

                    placeSearchResults.style.display = 'block';
                    status.textContent = 'Pilih hasil pencarian untuk menetapkan titik presensi.';
                } catch {
                    status.textContent = 'Terjadi kendala saat mencari tempat. Periksa koneksi lalu coba lagi.';
                } finally {
                    placeSearchSubmit.disabled = false;
                    placeSearchSubmit.textContent = 'Cari';
                }
            };

            placeSearchSubmit.addEventListener('click', searchPlaces);
            placeSearchInput.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    searchPlaces(event);
                }
            });
        }

        if (hasTarget) {
            if (isPicker) {
                setPickerLocation(targetLatitude, targetLongitude);
            } else {
                targetMarker = L.circleMarker(center, {
                    radius: 8,
                    color: '#047857',
                    fillColor: '#10b981',
                    fillOpacity: 1,
                    weight: 3,
                }).addTo(map).bindPopup('Lokasi presensi');
                if (radiusMeters > 0) {
                    targetCircle = L.circle(center, {
                        radius: radiusMeters,
                        color: '#059669',
                        fillColor: '#10b981',
                        fillOpacity: 0.12,
                    }).addTo(map);
                }
            }
        }

        if (isPicker) {
            map.on('click', (event) => {
                if (!isSelectingLocation) {
                    status.textContent = 'Tekan “Pilih pada Peta” sebelum menentukan titik lokasi.';
                    return;
                }

                setPickerLocation(event.latlng.lat, event.latlng.lng);
                setPickerSelectionMode(false);
            });
            radiusInput?.addEventListener('input', updateRadius);
            status.textContent = hasTarget
                ? 'Tekan “Pilih pada Peta” untuk menentukan titik baru, atau geser penanda yang ada.'
                : 'Tekan “Pilih pada Peta” untuk menentukan titik, atau gunakan GPS perangkat.';

            if (!locateButton) {
                return;
            }

            locateButton.addEventListener('click', () => {
                setPickerSelectionMode(false);

                if (!navigator.geolocation) {
                    status.textContent = 'Browser ini tidak mendukung GPS.';
                    return;
                }

                locateButton.disabled = true;
                status.textContent = 'Meminta izin lokasi dan membaca GPS dengan akurasi tinggi...';
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        setPickerLocation(
                            position.coords.latitude,
                            position.coords.longitude,
                            position.coords.accuracy,
                        );
                        locateButton.disabled = false;
                    },
                    (error) => {
                        const messages = {
                            1: 'Izin lokasi ditolak. Izinkan akses lokasi di pengaturan browser.',
                            2: 'Lokasi tidak tersedia. Pastikan GPS atau layanan lokasi perangkat aktif.',
                            3: 'Pencarian GPS melewati batas waktu. Coba lagi di area dengan sinyal lebih baik.',
                        };
                        status.textContent = messages[error.code] || 'GPS gagal dibaca.';
                        locateButton.disabled = false;
                    },
                    { enableHighAccuracy: true, maximumAge: 0, timeout: 30000 },
                );
            });

            return;
        }

        if (!locateButton) {
            return;
        }

        let watchId = null;
        let settleTimer = null;
        let bestAccuracy = Number.POSITIVE_INFINITY;
        let bestPosition = null;

        const stopWatching = () => {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }
            if (settleTimer !== null) {
                window.clearTimeout(settleTimer);
                settleTimer = null;
            }

            locateButton.disabled = false;
            locateButton.textContent = 'Ambil GPS Perangkat';
        };

        const showPosition = (position) => {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            const accuracy = Math.max(1, position.coords.accuracy || 1);
            const point = [latitude, longitude];

            updateCoordinates(latitude, longitude);

            if (userMarker) {
                userMarker.setLatLng(point);
                accuracyCircle.setLatLng(point).setRadius(accuracy);
            } else {
                userMarker = L.circleMarker(point, {
                    radius: 8,
                    color: '#1d4ed8',
                    fillColor: '#3b82f6',
                    fillOpacity: 1,
                    weight: 3,
                }).addTo(map).bindPopup('Lokasi GPS perangkat');
                accuracyCircle = L.circle(point, {
                    radius: accuracy,
                    color: '#2563eb',
                    fillColor: '#60a5fa',
                    fillOpacity: 0.16,
                    weight: 2,
                }).addTo(map);
            }

            map.setView(point, 18);
            status.textContent = `GPS diperbarui. Perkiraan akurasi ±${Math.round(accuracy)} meter.`;
        };

        locateButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                status.textContent = 'Browser ini tidak mendukung GPS. Aktifkan layanan lokasi perangkat dan gunakan browser yang mendukung geolokasi.';
                return;
            }

            stopWatching();
            bestAccuracy = Number.POSITIVE_INFINITY;
            bestPosition = null;
            locateButton.disabled = true;
            locateButton.textContent = 'Mencari GPS...';
            status.textContent = 'Meminta izin lokasi. Pastikan GPS perangkat aktif; halaman harus dibuka melalui HTTPS.';

            watchId = navigator.geolocation.watchPosition(
                (position) => {
                    const accuracy = position.coords.accuracy;
                    if (!Number.isFinite(accuracy) || accuracy <= 0 || accuracy >= bestAccuracy) {
                        return;
                    }

                    bestAccuracy = accuracy;
                    bestPosition = position;
                    showPosition(position);

                    if (accuracy <= 20) {
                        stopWatching();
                        status.textContent = `GPS siap dengan perkiraan akurasi ±${Math.round(accuracy)} meter.`;
                    }
                },
                (error) => {
                    stopWatching();
                    const messages = {
                        1: 'Izin lokasi ditolak. Izinkan akses lokasi di pengaturan browser lalu coba lagi.',
                        2: 'Lokasi belum tersedia. Pastikan GPS atau layanan lokasi perangkat aktif.',
                        3: 'Pencarian GPS melewati batas waktu. Coba lagi di area dengan sinyal GPS lebih baik.',
                    };
                    status.textContent = bestPosition
                        ? `Menggunakan lokasi terbaik dengan akurasi ±${Math.round(bestAccuracy)} meter.`
                        : (messages[error.code] || 'GPS gagal dibaca. Coba lagi.');
                },
                { enableHighAccuracy: true, maximumAge: 0, timeout: 30000 },
            );

            settleTimer = window.setTimeout(() => {
                stopWatching();
                status.textContent = bestPosition
                    ? `Menggunakan lokasi terbaik dengan akurasi ±${Math.round(bestAccuracy)} meter.`
                    : 'GPS belum mengirimkan lokasi. Pastikan izin lokasi diberikan dan coba lagi.';
            }, 20000);
        });
    };

    const getDistanceMeters = (latitude, longitude, targetLatitude, targetLongitude) => {
        const radians = (degrees) => degrees * Math.PI / 180;
        const latitudeDelta = radians(targetLatitude - latitude);
        const longitudeDelta = radians(targetLongitude - longitude);
        const value = Math.sin(latitudeDelta / 2) ** 2
            + Math.cos(radians(latitude)) * Math.cos(radians(targetLatitude))
            * Math.sin(longitudeDelta / 2) ** 2;

        return 6_371_000 * 2 * Math.atan2(Math.sqrt(value), Math.sqrt(1 - value));
    };

    const stopAttendanceCamera = (form, video) => {
        const stream = form.__attendanceCameraStream || video?.srcObject;
        stream?.getTracks?.().forEach((track) => track.stop());
        form.__attendanceCameraStream = null;
        if (video) {
            video.srcObject = null;
        }
    };

    const getAttendanceCameraStream = async (facingMode) => {
        try {
            return await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { exact: facingMode } },
                audio: false,
            });
        } catch {
            return navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: facingMode } },
                audio: false,
            });
        }
    };

    const updateAttendanceSubmitButton = (form) => {
        const submitButton = form.querySelector('[data-presensi-submit]');
        const requiresPhoto = Boolean(form.querySelector('[data-attendance-camera]'));
        if (!submitButton) return;

        submitButton.disabled = !(
            form.dataset.gpsReady === 'true'
            && form.dataset.withinRadius === 'true'
            && (!requiresPhoto || Boolean(form.__attendancePhoto))
        );
    };

    const handleAttendanceCameraClick = async (event) => {
        const target = event.target instanceof Element
            ? event.target.closest('[data-camera-start], [data-camera-capture], [data-camera-switch], [data-camera-retake]')
            : null;
        if (!target) return;

        const cameraCard = target.closest('[data-attendance-camera]');
        const form = target.closest(gpsFormSelector) || target.closest('form');
        const video = cameraCard?.querySelector('[data-camera-preview]');
        const capturedPreview = cameraCard?.querySelector('[data-camera-captured]');
        const placeholder = cameraCard?.querySelector('[data-camera-placeholder]');
        const cameraStatus = cameraCard?.querySelector('[data-camera-status]');
        const startButton = cameraCard?.querySelector('[data-camera-start]');
        const captureButton = cameraCard?.querySelector('[data-camera-capture]');
        const switchButton = cameraCard?.querySelector('[data-camera-switch]');
        const retakeButton = cameraCard?.querySelector('[data-camera-retake]');
        if (!cameraCard || !form || !video || !capturedPreview || !placeholder || !cameraStatus || !startButton || !captureButton || !retakeButton) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        initializeGpsForm(form);

        if (target.matches('[data-camera-start]')) {
            if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
                cameraStatus.textContent = 'Browser tidak dapat membuka kamera. Pastikan halaman memakai HTTPS dan izin kamera tersedia.';
                return;
            }

            startButton.disabled = true;
            cameraStatus.textContent = 'Meminta izin kamera. Pilih Izinkan pada pemberitahuan browser.';

            try {
                stopAttendanceCamera(form, video);
                const stream = await getAttendanceCameraStream('environment').catch(() =>
                    navigator.mediaDevices.getUserMedia({ video: true, audio: false }));

                form.__attendanceCameraStream = stream;
                form.dataset.cameraFacingMode = 'environment';
                video.srcObject = stream;
                video.hidden = false;
                capturedPreview.hidden = true;
                placeholder.hidden = true;
                captureButton.hidden = false;
                captureButton.disabled = true;
                retakeButton.hidden = true;
                if (switchButton) {
                    switchButton.hidden = false;
                    switchButton.disabled = false;
                    switchButton.textContent = 'Ganti ke kamera depan';
                }
                startButton.hidden = true;
                await video.play();
                captureButton.disabled = false;
                cameraStatus.textContent = 'Kamera aktif. Arahkan ke bukti kegiatan, lalu tekan Ambil Foto.';
            } catch (error) {
                stopAttendanceCamera(form, video);
                startButton.disabled = false;
                startButton.hidden = false;
                captureButton.hidden = true;
                if (switchButton) switchButton.hidden = true;
                placeholder.hidden = false;
                cameraStatus.textContent = error?.name === 'NotAllowedError'
                    ? 'Izin kamera belum diberikan. Izinkan akses kamera di browser lalu tekan Buka Kamera lagi.'
                    : error?.name === 'NotFoundError'
                        ? 'Kamera tidak ditemukan pada perangkat ini.'
                        : error?.name === 'NotReadableError'
                            ? 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi tersebut lalu coba lagi.'
                            : 'Kamera gagal dibuka. Periksa izin kamera perangkat lalu coba lagi.';
            }

            return;
        }

        if (target.matches('[data-camera-switch]')) {
            if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia || !switchButton) {
                cameraStatus.textContent = 'Perangkat ini tidak mendukung pergantian kamera.';
                return;
            }

            const previousFacingMode = form.dataset.cameraFacingMode === 'user' ? 'user' : 'environment';
            const nextFacingMode = previousFacingMode === 'environment' ? 'user' : 'environment';
            switchButton.disabled = true;
            captureButton.disabled = true;
            cameraStatus.textContent = nextFacingMode === 'user'
                ? 'Beralih ke kamera depan...'
                : 'Beralih ke kamera belakang...';

            try {
                stopAttendanceCamera(form, video);
                const stream = await getAttendanceCameraStream(nextFacingMode);
                form.__attendanceCameraStream = stream;
                form.dataset.cameraFacingMode = nextFacingMode;
                video.srcObject = stream;
                await video.play();
                switchButton.textContent = nextFacingMode === 'user'
                    ? 'Ganti ke kamera belakang'
                    : 'Ganti ke kamera depan';
                cameraStatus.textContent = nextFacingMode === 'user'
                    ? 'Kamera depan aktif.'
                    : 'Kamera belakang aktif.';
            } catch {
                try {
                    const stream = await getAttendanceCameraStream(previousFacingMode);
                    form.__attendanceCameraStream = stream;
                    video.srcObject = stream;
                    await video.play();
                } catch {
                    video.hidden = true;
                    placeholder.hidden = false;
                    cameraStatus.textContent = 'Kamera gagal dibuka kembali. Tekan Buka Kamera untuk mencoba lagi.';
                    startButton.hidden = false;
                    startButton.disabled = false;
                    switchButton.hidden = true;
                    return;
                }

                cameraStatus.textContent = 'Kamera pilihan tidak tersedia. Kamera sebelumnya tetap aktif.';
            } finally {
                switchButton.disabled = false;
                captureButton.disabled = false;
            }

            return;
        }

        if (target.matches('[data-camera-capture]')) {
            if (!video.videoWidth || !video.videoHeight) {
                cameraStatus.textContent = 'Kamera belum siap. Tunggu sebentar lalu coba lagi.';
                return;
            }

            const scale = Math.min(1, 1440 / Math.max(video.videoWidth, video.videoHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(video.videoWidth * scale);
            canvas.height = Math.round(video.videoHeight * scale);
            canvas.getContext('2d')?.drawImage(video, 0, 0, canvas.width, canvas.height);
            captureButton.disabled = true;
            cameraStatus.textContent = 'Menyiapkan foto...';
            canvas.toBlob((blob) => {
                if (!blob) {
                    captureButton.disabled = false;
                    cameraStatus.textContent = 'Foto gagal diproses. Coba ambil ulang.';
                    return;
                }

                form.__attendancePhoto = blob;
                form.dataset.photoCaptured = 'true';
                const photoInput = form.querySelector('[data-camera-photo-input]');
                if (photoInput) {
                    try {
                        const transfer = new DataTransfer();
                        transfer.items.add(new File([blob], 'bukti-presensi.jpg', { type: 'image/jpeg' }));
                        photoInput.files = transfer.files;
                    } catch {
                        form.__attendancePhoto = null;
                        form.dataset.photoCaptured = 'false';
                        captureButton.disabled = false;
                        cameraStatus.textContent = 'Browser gagal menyiapkan foto. Gunakan browser terbaru lalu coba lagi.';
                        return;
                    }
                }
                updateAttendanceSubmitButton(form);
                stopAttendanceCamera(form, video);
                if (form.__attendancePhotoPreviewUrl) URL.revokeObjectURL(form.__attendancePhotoPreviewUrl);
                form.__attendancePhotoPreviewUrl = URL.createObjectURL(blob);
                capturedPreview.src = form.__attendancePhotoPreviewUrl;
                capturedPreview.hidden = false;
                video.hidden = true;
                placeholder.hidden = true;
                captureButton.hidden = true;
                startButton.hidden = true;
                if (switchButton) switchButton.hidden = true;
                retakeButton.hidden = false;
                cameraStatus.textContent = 'Foto bukti siap. Periksa hasilnya sebelum mengirim presensi.';
            }, 'image/jpeg', 0.76);

            return;
        }

        form.__attendancePhoto = null;
        form.dataset.photoCaptured = 'false';
        const photoInput = form.querySelector('[data-camera-photo-input]');
        if (photoInput) photoInput.value = '';
        updateAttendanceSubmitButton(form);
        stopAttendanceCamera(form, video);
        if (form.__attendancePhotoPreviewUrl) {
            URL.revokeObjectURL(form.__attendancePhotoPreviewUrl);
            form.__attendancePhotoPreviewUrl = null;
        }
        capturedPreview.hidden = true;
        capturedPreview.removeAttribute('src');
        placeholder.hidden = false;
        retakeButton.hidden = true;
        if (switchButton) switchButton.hidden = true;
        startButton.hidden = false;
        startButton.disabled = false;
        captureButton.hidden = false;
        captureButton.disabled = true;
        cameraStatus.textContent = 'Tekan Buka Kamera untuk mengambil foto ulang.';
    };

    const initializeGpsForm = (form) => {
        if (form.dataset.gpsFormReady) {
            return;
        }

        const submitButton = form.querySelector('[data-presensi-submit]');
        const message = findById(form, form.dataset.messageId);
        if (!submitButton || !message) {
            return;
        }

        form.dataset.gpsFormReady = 'true';
        const cameraCard = form.querySelector('[data-attendance-camera]');
        const video = cameraCard?.querySelector('[data-camera-preview]');
        const capturedPreview = cameraCard?.querySelector('[data-camera-captured]');
        const placeholder = cameraCard?.querySelector('[data-camera-placeholder]');
        const cameraStatus = cameraCard?.querySelector('[data-camera-status]');
        const startCameraButton = cameraCard?.querySelector('[data-camera-start]');
        const captureButton = cameraCard?.querySelector('[data-camera-capture]');
        const retakeButton = cameraCard?.querySelector('[data-camera-retake]');
        let cameraStream = null;
        let capturedPhoto = null;
        let capturedPreviewUrl = null;

        const stopCamera = () => {
            stopAttendanceCamera(form, video);
            cameraStream = null;
        };

        const updateSubmitAvailability = () => {
            submitButton.hidden = form.dataset.withinRadius !== 'true';
            submitButton.disabled = !(
                form.dataset.gpsReady === 'true'
                && form.dataset.withinRadius === 'true'
                && (!cameraCard || form.dataset.photoCaptured === 'true')
            );
        };

        if (cameraCard && video && capturedPreview && placeholder && cameraStatus && startCameraButton && captureButton && retakeButton) {
            form.dataset.photoCaptured = 'false';
            updateSubmitAvailability();

            startCameraButton.addEventListener('click', async () => {
                if (!navigator.mediaDevices?.getUserMedia) {
                    cameraStatus.textContent = 'Browser ini tidak mendukung akses kamera. Gunakan browser terbaru yang mendukung kamera.';
                    return;
                }

                startCameraButton.disabled = true;
                cameraStatus.textContent = 'Meminta izin untuk membuka kamera...';

                try {
                    stopCamera();
                    try {
                        cameraStream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: { ideal: 'environment' } },
                            audio: false,
                        });
                    } catch {
                        cameraStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    }
                    video.srcObject = cameraStream;
                    video.hidden = false;
                    capturedPreview.hidden = true;
                    placeholder.hidden = true;
                    captureButton.hidden = false;
                    captureButton.disabled = true;
                    retakeButton.hidden = true;
                    startCameraButton.hidden = true;
                    await video.play();
                    captureButton.disabled = false;
                    cameraStatus.textContent = 'Arahkan kamera ke bukti kegiatan, lalu tekan Ambil Foto.';
                } catch (error) {
                    stopCamera();
                    startCameraButton.disabled = false;
                    startCameraButton.hidden = false;
                    captureButton.hidden = true;
                    placeholder.hidden = false;
                    cameraStatus.textContent = error?.name === 'NotAllowedError'
                        ? 'Izin kamera ditolak. Izinkan kamera pada pengaturan browser lalu coba lagi.'
                        : error?.name === 'NotFoundError'
                            ? 'Kamera tidak ditemukan pada perangkat ini.'
                            : error?.name === 'NotReadableError'
                                ? 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi tersebut lalu coba lagi.'
                            : 'Kamera tidak dapat dibuka. Periksa izin kamera perangkat lalu coba lagi.';
                }
            });

            captureButton.addEventListener('click', () => {
                if (!video.videoWidth || !video.videoHeight) {
                    cameraStatus.textContent = 'Kamera belum siap. Tunggu sebentar lalu coba lagi.';
                    return;
                }

                const maxDimension = 1440;
                const scale = Math.min(1, maxDimension / Math.max(video.videoWidth, video.videoHeight));
                const canvas = document.createElement('canvas');
                canvas.width = Math.round(video.videoWidth * scale);
                canvas.height = Math.round(video.videoHeight * scale);
                canvas.getContext('2d')?.drawImage(video, 0, 0, canvas.width, canvas.height);
                captureButton.disabled = true;
                cameraStatus.textContent = 'Menyiapkan foto...';

                canvas.toBlob((blob) => {
                    if (!blob) {
                        captureButton.disabled = false;
                        cameraStatus.textContent = 'Foto gagal diproses. Coba ambil ulang.';
                        return;
                    }

                    capturedPhoto = blob;
                    form.__attendancePhoto = blob;
                    form.dataset.photoCaptured = 'true';
                    updateSubmitAvailability();
                    stopCamera();
                    if (capturedPreviewUrl) {
                        URL.revokeObjectURL(capturedPreviewUrl);
                    }
                    capturedPreviewUrl = URL.createObjectURL(blob);
                    capturedPreview.src = capturedPreviewUrl;
                    capturedPreview.hidden = false;
                    video.hidden = true;
                    placeholder.hidden = true;
                    captureButton.hidden = true;
                    startCameraButton.hidden = true;
                    retakeButton.hidden = false;
                    cameraStatus.textContent = 'Foto bukti siap. Periksa hasilnya sebelum mengirim presensi.';
                }, 'image/jpeg', 0.76);
            });

            retakeButton.addEventListener('click', () => {
                capturedPhoto = null;
                form.__attendancePhoto = null;
                form.dataset.photoCaptured = 'false';
                updateSubmitAvailability();
                capturedPreview.hidden = true;
                capturedPreview.removeAttribute('src');
                placeholder.hidden = false;
                retakeButton.hidden = true;
                startCameraButton.hidden = false;
                startCameraButton.disabled = false;
                cameraStatus.textContent = 'Tekan Buka Kamera untuk mengambil foto ulang.';
                if (capturedPreviewUrl) {
                    URL.revokeObjectURL(capturedPreviewUrl);
                    capturedPreviewUrl = null;
                }
            });

            const modalWindow = form.closest('.fi-modal-window');
            if (modalWindow) {
                const modalObserver = new MutationObserver(() => {
                    if (getComputedStyle(modalWindow).display === 'none') {
                        stopCamera();
                    }
                });
                modalObserver.observe(modalWindow, { attributes: true, attributeFilter: ['class', 'style'] });
            }
        }

    };

    const notifyAttendanceResult = (message, success) => {
        if (window.FilamentNotification) {
            const notification = new window.FilamentNotification().title(message);
            (success ? notification.success() : notification.danger()).send();
        }
    };

    const submitGpsAttendance = async (form, event) => {
        event.preventDefault();
        event.stopImmediatePropagation();

        const submitButton = form.querySelector('[data-presensi-submit]');
        const message = findById(form, form.dataset.messageId);
        const cameraStatus = form.querySelector('[data-camera-status]');
        if (!submitButton || !message || form.dataset.submitting === 'true') return;

        const latitude = form.querySelector('[name="latitude"]');
        const longitude = form.querySelector('[name="longitude"]');
        if (!latitude?.value || !longitude?.value) {
            message.textContent = 'Ambil dan pastikan lokasi GPS lebih dahulu.';
            return;
        }

        if (form.dataset.withinRadius !== 'true') {
            message.textContent = 'Anda berada di luar radius presensi. Presensi tidak dapat dikirim dari lokasi ini.';
            return;
        }

        const photo = form.__attendancePhoto || null;
        if (form.querySelector('[data-attendance-camera]') && !photo) {
            const error = 'Foto langsung dari kamera wajib diambil sebelum presensi dikirim.';
            if (cameraStatus) cameraStatus.textContent = error;
            message.textContent = error;
            return;
        }

        const requiredFields = Array.from(form.querySelectorAll('[required]'));
        if (requiredFields.some((field) => !field.checkValidity())) {
            requiredFields.find((field) => !field.checkValidity())?.reportValidity();
            return;
        }

        form.dataset.submitting = 'true';
        submitButton.disabled = true;
        submitButton.textContent = 'Mengirim presensi...';
        message.textContent = 'Mengirim presensi...';
        delete message.dataset.state;

        try {
            const formData = new FormData();
            form.querySelectorAll('input[name], select[name], textarea[name]').forEach((field) => {
                if (field.disabled) return;
                if ((field.type === 'checkbox' || field.type === 'radio') && !field.checked) return;
                if (field instanceof HTMLInputElement && field.type === 'file') {
                    Array.from(field.files || []).forEach((file) => formData.append(field.name, file));
                    return;
                }
                formData.append(field.name, field.value);
            });
            if (photo) formData.set('photo', photo, 'bukti-presensi.jpg');

            const response = await fetch(form.dataset.endpoint, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]')?.value || '',
                },
                credentials: 'same-origin',
                body: formData,
            });
            const result = await response.json().catch(() => ({}));

            if (!response.ok || !result.success) {
                const error = result.message || `Presensi gagal dikirim (HTTP ${response.status}). Coba lagi.`;
                message.textContent = error;
                message.dataset.state = 'error';
                notifyAttendanceResult(error, false);
                return;
            }

            const success = result.message || 'Presensi berhasil dicatat.';
            message.textContent = success;
            message.dataset.state = 'success';
            submitButton.textContent = 'Presensi berhasil';
            notifyAttendanceResult(success, true);

            window.setTimeout(() => window.location.reload(), 2200);
        } catch {
            const error = 'Terjadi kesalahan jaringan saat mengirim presensi.';
            message.textContent = error;
            message.dataset.state = 'error';
            notifyAttendanceResult(error, false);
        } finally {
            if (form.dataset.submitting === 'true' && message.dataset.state !== 'success') {
                delete form.dataset.submitting;
                submitButton.disabled = false;
                submitButton.textContent = 'Kirim Presensi';
            }
        }
    };

    const initializeWithin = (node) => {
        if (
            !(node instanceof Element) ||
            (!node.matches(widgetSelector) && !node.querySelector(widgetSelector))
        ) {
            return;
        }

        if (node.matches(mapSelector)) {
            initializeMap(node);
        }
        node.querySelectorAll(mapSelector).forEach(initializeMap);

        if (node.matches(gpsFormSelector)) {
            initializeGpsForm(node);
        }
        node.querySelectorAll(gpsFormSelector).forEach(initializeGpsForm);
    };

    const initialize = () => {
        if (document.documentElement.dataset.presensiGpsSubmitHandler !== 'true') {
            document.documentElement.dataset.presensiGpsSubmitHandler = 'true';
            document.addEventListener('click', (event) => {
                const button = event.target instanceof Element
                    ? event.target.closest('[data-presensi-submit]')
                    : null;
                const form = button?.closest(gpsFormSelector);
                if (button && form) void submitGpsAttendance(form, event);
            }, true);
        }

        if (document.documentElement.dataset.attendanceCameraClickHandler !== 'true') {
            document.documentElement.dataset.attendanceCameraClickHandler = 'true';
            document.addEventListener('click', handleAttendanceCameraClick, true);
        }

        if (document.documentElement.dataset.attendanceCameraSubmitGuard !== 'true') {
            document.documentElement.dataset.attendanceCameraSubmitGuard = 'true';
            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.matches('[data-qr-presensi-form]')) return;

                const cameraStatus = form.querySelector('[data-camera-status]');
                if (!form.__attendancePhoto || form.querySelector('[data-camera-photo-input]')?.files.length !== 1) {
                    event.preventDefault();
                    if (cameraStatus) cameraStatus.textContent = 'Ambil foto langsung menggunakan kamera sebelum mengirim presensi.';
                    return;
                }

                if (form.dataset.withinRadius !== 'true') {
                    event.preventDefault();
                    const locationStatus = form.querySelector('[data-presensi-map] [role="status"]');
                    if (locationStatus) locationStatus.textContent = 'Anda berada di luar radius presensi. Pindah ke lokasi kegiatan lalu perbarui GPS.';
                }
            }, true);
        }

        initializeWithin(document.documentElement);
        new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach(initializeWithin);
            });
        }).observe(document.body, { childList: true, subtree: true });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, { once: true });
    } else {
        initialize();
    }
})();

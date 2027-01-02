<div class="user-attendance-form">
    @php($presensiSession = $presensiSession ?? null)
    <div class="user-attendance-form__summary">
        <p>Peserta: <strong>{{ auth()->user()->name }}</strong></p>
        <p>Agenda: <strong>{{ $eventAgenda->name }}</strong></p>
        <p class="user-attendance-form__radius">Presensi hanya dapat dikirim dari radius {{ $eventAgenda->radius ?? 500 }} meter.</p>
    </div>

    <div
        id="presensi-gps-form"
        data-presensi-gps-form
        data-endpoint="{{ $presensiSession ? route('user.presensi.session.gps') : route('user.presensi.gps') }}"
        data-message-id="presensi-message"
        class="user-attendance-form__body"
    >
        @csrf
        @if ($presensiSession)
            <input type="hidden" name="presensi_session_id" value="{{ $presensiSession->id }}">
        @else
            <input type="hidden" name="event_agenda_id" value="{{ $eventAgenda->id }}">
        @endif
        <div class="user-attendance-camera" data-attendance-camera>
            <div class="user-attendance-camera__heading">
                <div>
                    <h3>Foto bukti hadir kegiatan <span>*</span></h3>
                    <p>Ambil foto langsung menggunakan kamera perangkat.</p>
                </div>
                <span class="user-attendance-camera__badge">Wajib</span>
            </div>
            <div class="user-attendance-camera__preview">
                <video data-camera-preview autoplay muted playsinline aria-label="Pratinjau kamera presensi" hidden></video>
                <img data-camera-captured alt="Foto bukti hadir kegiatan yang diambil" hidden>
                <div data-camera-placeholder>
                    <span aria-hidden="true">◎</span>
                    <p>Kamera belum dibuka</p>
                </div>
            </div>
            <div class="user-attendance-camera__actions">
                <button type="button" data-camera-start>Buka Kamera</button>
                <button type="button" data-camera-capture disabled>Ambil Foto</button>
                <button type="button" data-camera-switch hidden>Ganti ke kamera depan</button>
                <button type="button" data-camera-retake hidden>Foto Ulang</button>
            </div>
            <p class="user-attendance-camera__status" data-camera-status role="status" aria-live="polite">Izinkan akses kamera untuk mengambil bukti presensi.</p>
        </div>
        <div class="user-attendance-form__coordinates">
        <div class="user-attendance-form__field">
            <label for="latitude">Latitude dari GPS</label>
            <input id="latitude" name="latitude" type="text" readonly required tabindex="-1" autocomplete="off" placeholder="Belum diambil">
        </div>
        <div class="user-attendance-form__field">
            <label for="longitude">Longitude dari GPS</label>
            <input id="longitude" name="longitude" type="text" readonly required tabindex="-1" autocomplete="off" placeholder="Belum diambil">
        </div>
        </div>

        @include('presensi.partials.location-map', [
            'mapId' => 'user-attendance-location-map',
            'latitudeInputId' => 'latitude',
            'longitudeInputId' => 'longitude',
            'buttonId' => 'btn-get-location',
            'statusId' => 'presensi-location-status',
            'submitButtonId' => 'btn-submit-presensi',
            'targetLatitude' => $presensiSession?->latitude ?? $eventAgenda->latitude,
            'targetLongitude' => $presensiSession?->longitude ?? $eventAgenda->longitude,
            'radiusMeters' => $presensiSession?->radius ?? $eventAgenda->radius ?? 500,
        ])

        <div class="user-attendance-form__actions">
            <button type="button" id="btn-submit-presensi" data-presensi-submit hidden disabled>Kirim Presensi</button>
        </div>

        <p id="presensi-message" class="user-attendance-form__message" role="status" aria-live="polite"></p>
    </div>

</div>

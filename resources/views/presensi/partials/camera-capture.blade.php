<div class="session-scan-camera" data-attendance-camera>
    <div class="session-scan-camera__heading">
        <div>
            <h2>Foto Bukti Presensi <span style="color:#b42318;">*</span></h2>
            <p>Ambil foto langsung menggunakan kamera perangkat.</p>
        </div>
        <span class="session-scan-camera__badge">Wajib</span>
    </div>
    <div class="session-scan-camera__preview">
        <video data-camera-preview autoplay muted playsinline aria-label="Pratinjau kamera presensi" hidden></video>
        <img data-camera-captured alt="Foto bukti presensi yang diambil" hidden>
        <div class="session-scan-camera__placeholder" data-camera-placeholder>
            <span aria-hidden="true">◎</span>
            <p>Kamera belum dibuka</p>
        </div>
    </div>
    <div class="session-scan-camera__actions">
        <button type="button" data-camera-start>Buka Kamera</button>
        <button type="button" data-camera-capture disabled hidden>Ambil Foto</button>
        <button type="button" data-camera-retake hidden>Foto Ulang</button>
    </div>
    <input type="file" name="photo" accept="image/jpeg" data-camera-photo-input hidden aria-hidden="true" tabindex="-1">
    <p class="session-scan-camera__status" data-camera-status role="status" aria-live="polite">Izinkan akses kamera untuk mengambil bukti presensi.</p>
</div>

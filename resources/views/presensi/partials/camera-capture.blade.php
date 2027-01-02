@push('styles')
    <style>
        .session-scan-camera {
            display: grid;
            gap: .85rem;
            padding: 1rem;
            border: 1px solid #eadfd4;
            border-radius: 1rem;
            background: #fff;
        }
        .session-scan-camera__heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
        }
        .session-scan-camera__heading h2 {
            margin: 0;
            color: #3e271a;
            font-size: .95rem;
            font-weight: 700;
        }
        .session-scan-camera__heading p {
            margin: .25rem 0 0;
            color: #75665c;
            font-size: .82rem;
        }
        .session-scan-camera__badge {
            flex: none;
            padding: .3rem .55rem;
            border-radius: 999px;
            background: #f8eee7;
            color: #9a5435;
            font-size: .72rem;
            font-weight: 700;
        }
        .session-scan-camera__preview {
            display: grid;
            width: 100%;
            min-height: 16rem;
            max-height: 25rem;
            place-items: center;
            overflow: hidden;
            border: 1px dashed #d9cabc;
            border-radius: .9rem;
            background: #f4f1ed;
        }
        .session-scan-camera__preview video,
        .session-scan-camera__preview img {
            display: block;
            width: 100%;
            max-height: 25rem;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            background: #25211e;
        }
        .session-scan-camera__preview [hidden],
        .session-scan-camera__actions button[hidden] {
            display: none !important;
        }
        .session-scan-camera__placeholder {
            padding: 1.5rem;
            color: #87786c;
            text-align: center;
        }
        .session-scan-camera__placeholder span {
            display: block;
            color: #a58870;
            font-size: 2.4rem;
            line-height: 1;
        }
        .session-scan-camera__placeholder p {
            margin: .5rem 0 0;
            font-size: .85rem;
        }
        .session-scan-camera__actions {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
        }
        .session-scan-camera__actions button {
            min-height: 2.6rem;
            padding: .55rem .9rem;
            border: 1px solid #ded1c5;
            border-radius: .7rem;
            background: #f7f1eb;
            color: #3e271a;
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
        }
        .session-scan-camera__actions button[data-camera-capture] {
            border-color: #3e271a;
            background: #3e271a;
            color: #fff;
        }
        .session-scan-camera__actions button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }
        .session-scan-camera__status {
            margin: 0;
            color: #75665c;
            font-size: .8rem;
            line-height: 1.45;
        }
        @media (max-width: 640px) {
            .session-scan-camera__preview { min-height: 12rem; }
        }
    </style>
@endpush

<div class="session-scan-camera" data-attendance-camera>
    <div class="session-scan-camera__heading">
        <div>
            <h2>Foto Bukti Hadir Kegiatan <span style="color:#b42318;">*</span></h2>
            <p>Ambil foto langsung menggunakan kamera perangkat.</p>
        </div>
        <span class="session-scan-camera__badge">Wajib</span>
    </div>
    <div class="session-scan-camera__preview">
        <video data-camera-preview autoplay muted playsinline aria-label="Pratinjau kamera presensi" hidden></video>
        <img data-camera-captured alt="Foto bukti hadir kegiatan yang diambil" hidden>
        <div class="session-scan-camera__placeholder" data-camera-placeholder>
            <span aria-hidden="true">◎</span>
            <p>Kamera belum dibuka</p>
        </div>
    </div>
    <div class="session-scan-camera__actions">
        <button type="button" data-camera-start>Buka Kamera</button>
        <button type="button" data-camera-capture disabled hidden>Ambil Foto</button>
        <button type="button" data-camera-switch hidden>Ganti ke kamera depan</button>
        <button type="button" data-camera-retake hidden>Foto Ulang</button>
    </div>
    <input type="file" name="photo" accept="image/jpeg" data-camera-photo-input hidden aria-hidden="true" tabindex="-1">
    <p class="session-scan-camera__status" data-camera-status role="status" aria-live="polite">Izinkan akses kamera untuk mengambil bukti presensi.</p>
</div>

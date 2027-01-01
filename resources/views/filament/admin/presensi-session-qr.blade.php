<div style="display:grid;gap:1rem;padding:.25rem .25rem 1rem;color:#3e271a;">
    <section style="display:grid;gap:1rem;border:1px solid #eadfd4;border-radius:1.25rem;background:linear-gradient(145deg,#fffdf9,#f8f1e9);padding:clamp(1rem,3vw,1.5rem);">
        <div style="text-align:center;">
            <p style="margin:0;color:#8b735e;font-size:.72rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;">Presensi kegiatan</p>
            <h3 style="margin:.35rem 0 0;color:#3e271a;font-size:1.2rem;font-weight:750;line-height:1.35;">{{ $session->name }}</h3>
            <p style="margin:.45rem 0 0;color:#75665c;font-size:.88rem;line-height:1.5;">Pindai QR ini untuk membuka halaman presensi. Peserta akan diminta masuk terlebih dahulu jika belum login.</p>
        </div>

        <div style="display:grid;place-items:center;">
            <div style="display:grid;width:min(100%,21rem);aspect-ratio:1;place-items:center;border:1px solid #e8ded4;border-radius:1.25rem;background:#fff;padding:clamp(.65rem,3vw,1rem);box-shadow:0 12px 30px rgb(62 39 26 / 10%);">
                @if (filled($session->qr_code_path))
                    <img src="{{ asset('storage/'.$session->qr_code_path) }}" alt="QR presensi {{ $session->name }}" style="display:block;width:100%;height:100%;object-fit:contain;image-rendering:pixelated;" />
                @else
                    <p style="margin:0;color:#75665c;text-align:center;">QR belum dihasilkan.</p>
                @endif
            </div>
        </div>

        <div style="display:grid;gap:.4rem;">
            <span style="color:#6b5a4c;font-size:.72rem;font-weight:750;letter-spacing:.08em;text-transform:uppercase;">Tautan presensi</span>
            <button type="button" data-copy-presensi-link="{{ $signedUrl }}" style="display:inline-flex;min-height:2.8rem;align-items:center;justify-content:center;gap:.55rem;border:1px solid #3e271a;border-radius:.8rem;background:#3e271a;padding:.7rem 1rem;color:#fff;font-family:inherit;font-size:.88rem;font-weight:700;line-height:1.3;cursor:pointer;">
                <svg viewBox="0 0 20 20" aria-hidden="true" style="width:1.05rem;height:1.05rem;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;"><rect x="7" y="6" width="9" height="11" rx="1.5"></rect><path d="M13 6V4.8A1.8 1.8 0 0 0 11.2 3H5A2 2 0 0 0 3 5v8a2 2 0 0 0 2 2h2"></path></svg>
                <span>Salin Link Presensi</span>
            </button>
            <span data-copy-presensi-link-status role="status" aria-live="polite" style="min-height:1.2rem;color:#147443;font-size:.78rem;"></span>
        </div>
    </section>
</div>

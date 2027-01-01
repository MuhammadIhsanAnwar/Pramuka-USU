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
            <a href="{{ $signedUrl }}" target="_blank" rel="noopener noreferrer" style="display:block;overflow-wrap:anywhere;border:1px solid #e5d8ca;border-radius:.8rem;background:#fff;padding:.7rem .85rem;color:#5d4037;font-size:.78rem;line-height:1.5;text-decoration:none;">
                {{ $signedUrl }}
            </a>
        </div>
    </section>
</div>

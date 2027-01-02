<x-filament-widgets::widget class="user-dashboard-summary-widget">
<style>
    html.fi .fi-wi-widget:has(.user-dashboard-summary-card) {
        display: block !important;
        grid-column: 1 / -1 !important;
        width: 100% !important;
        max-width: none !important;
        min-width: 0 !important;
    }

    html.fi .fi-wi-widget:has(.user-dashboard-summary-card) .user-dashboard-summary-grid {
        display: grid !important;
        width: 100% !important;
        max-width: none !important;
        box-sizing: border-box !important;
        grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr) !important;
    }

    .user-dashboard-summary-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
        grid-template-rows: auto auto;
        align-items: stretch;
        gap: 1rem;
        width: 100%;
    }

    html.fi .fi-wi-widget:has(.user-dashboard-summary-card) > * {
        width: 100% !important;
        min-width: 0 !important;
        max-width: none !important;
    }

    .user-dashboard-summary-card {
        grid-column: 1;
        grid-row: 1 / span 2;
        display: block !important;
        align-self: stretch;
        container-type: inline-size;
        width: 100%;
        height: 100%;
        min-width: 0;
        max-width: none;
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid rgb(226 232 240);
        background: #ffffff;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
    }

    .attendance-activity-card {
        display: flex;
        grid-column: 2;
        grid-row: 1;
        align-self: stretch;
        height: 100%;
        min-width: 0;
        flex-direction: column;
        justify-content: flex-start;
        gap: 1.25rem;
        overflow: hidden;
        border: 1px solid rgb(226 232 240);
        border-top: 4px solid #16804a;
        border-radius: 28px;
        background: #ffffff;
        padding: 1.25rem;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
    }

    .attendance-activity-card--internal {
        grid-column: 2;
        grid-row: 1;
    }

    .attendance-activity-card--external {
        grid-column: 2;
        grid-row: 2;
        border-top-color: #2563eb;
    }

    .attendance-activity-card-heading {
        margin: 0;
        color: #475569;
        font-size: .8rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .attendance-activity-card-percentage {
        margin: .5rem 0 0;
        color: #0f172a;
        font-size: clamp(2.5rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1;
    }

    .attendance-activity-card-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        border-radius: 999px;
        background: #f0fdf4;
        padding: .4rem .75rem;
        color: #166534;
        font-size: .8rem;
        font-weight: 800;
    }

    .attendance-activity-card--external .attendance-activity-card-status {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .attendance-activity-card-detail {
        margin: 0;
        color: #64748b;
        font-size: .8rem;
        line-height: 1.5;
    }

    @media (max-width: 960px) {
        html.fi .fi-wi-widget:has(.user-dashboard-summary-card) .user-dashboard-summary-grid,
        .user-dashboard-summary-grid {
            grid-template-rows: auto auto;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .user-dashboard-summary-card {
            grid-column: 1 / -1;
            grid-row: 1;
            height: auto;
        }

        .attendance-activity-card {
            grid-row: 2;
            height: 100%;
        }

        .attendance-activity-card--internal { grid-column: 1; grid-row: 2; }
        .attendance-activity-card--external { grid-column: 2; grid-row: 2; }
    }

    @media (max-width: 640px) {
        html.fi .fi-wi-widget:has(.user-dashboard-summary-card) .user-dashboard-summary-grid,
        .user-dashboard-summary-grid {
            grid-template-rows: auto auto auto;
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .attendance-activity-card,
        .attendance-activity-card--internal,
        .attendance-activity-card--external {
            grid-column: 1;
            height: auto;
        }

        .attendance-activity-card--internal { grid-row: 2; }
        .attendance-activity-card--external { grid-row: 3; }
    }

    .user-dashboard-summary-card * {
        box-sizing: border-box;
    }

    .user-dashboard-summary-card img {
        display: block;
        max-width: 100%;
    }

    .user-dashboard-summary-card .user-dashboard-summary-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        background: #3E271A;
        padding: 1rem 1.25rem;
        color: #ffffff;
        font-size: 1rem;
        font-weight: 700;
    }

    .user-dashboard-summary-card .user-dashboard-card-download {
        border: 1px solid rgba(255, 255, 255, .35);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        color: #ffffff;
        cursor: pointer;
        font-size: .8rem;
        font-weight: 700;
        padding: .55rem .9rem;
        transition: background-color .15s ease, opacity .15s ease;
    }

    .user-dashboard-summary-card .user-dashboard-card-download:hover {
        background: rgba(255, 255, 255, .22);
    }

    .user-dashboard-summary-card .user-dashboard-card-download:disabled {
        cursor: wait;
        opacity: .7;
    }

    .user-dashboard-summary-card .user-dashboard-summary-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 128px;
        align-items: start;
        gap: 0.75rem;
        padding: 1rem;
    }

    .user-dashboard-summary-card .user-dashboard-summary-identity {
        display: flex;
        min-width: 0;
        align-items: flex-start;
        gap: 0.75rem;
        text-align: left;
    }

    .user-dashboard-summary-card .user-dashboard-summary-avatar {
        width: 4.125rem;
        height: 5.5rem;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 1rem;
        background: #F5F5DC;
        border: 3px solid #F5F5DC;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        font-weight: 800;
        color: #3E271A;
    }

    .user-dashboard-summary-card .user-dashboard-summary-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-dashboard-summary-card .user-dashboard-summary-name {
        margin: 0;
        font-size: 1rem;
        line-height: 1.25;
        font-weight: 800;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .user-dashboard-summary-card .user-dashboard-summary-email {
        margin: 0.25rem 0 0;
        font-size: 0.75rem;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .user-dashboard-summary-card .user-dashboard-summary-qr {
        width: 100%;
        max-width: 128px;
        margin: 0;
        border-radius: 1rem;
        border: 1px solid rgb(226 232 240);
        background: #f8fafc;
        padding: 0.5rem;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .user-dashboard-summary-card .user-dashboard-summary-qr img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    .user-dashboard-summary-card .user-dashboard-summary-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        margin: 0;
    }

    @container (max-width: 380px) {
        .user-dashboard-summary-card .user-dashboard-summary-layout {
            grid-template-columns: minmax(0, 1fr) 112px;
        }

        .user-dashboard-summary-card .user-dashboard-summary-qr {
            max-width: 112px;
        }
    }

    @container (max-width: 340px) {
        .user-dashboard-summary-card .user-dashboard-summary-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .user-dashboard-summary-card .user-dashboard-summary-qr {
            justify-self: center;
            max-width: 112px;
        }

        .user-dashboard-summary-card .user-dashboard-summary-meta {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .user-dashboard-summary-card .user-dashboard-summary-meta-item {
        min-width: 0;
    }

    .user-dashboard-summary-card .user-dashboard-summary-meta-item dt {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #94a3b8;
    }

    .user-dashboard-summary-card .user-dashboard-summary-meta-item dd {
        margin: 0.35rem 0 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        word-break: break-word;
    }

    .user-dashboard-summary-activity-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        border-radius: 999px;
        background: #f0fdf4;
        padding: .35rem .7rem;
        color: #166534 !important;
        font-size: .8rem !important;
        font-weight: 800 !important;
    }
</style>

<div class="user-dashboard-summary-grid">
    <div class="user-dashboard-summary-card">
        <div class="user-dashboard-summary-topbar">
            <span>Ringkasan Profil Anda</span>
            <button
                type="button"
                class="user-dashboard-card-download"
                data-download-member-card
                data-photo="{{ $user->avatar_url }}"
                data-qr="{{ $user->qr_code_url }}"
                data-logo="{{ asset('storage/logo/Logo Pramuka USU.png') }}"
                data-nta="{{ $user->nta ?: '-' }}"
                data-name="{{ $user->name ?: '-' }}"
                data-golongan="{{ $user->golongan ?: '-' }}"
                data-satuan="{{ $user->satuan ?: '-' }}"
                data-jabatan="{{ $user->jabatan ?: '-' }}"
            >
                Unduh Kartu PNG
            </button>
        </div>
        <div class="user-dashboard-summary-layout">
            <section class="user-dashboard-summary-identity">
                <div class="user-dashboard-summary-avatar">
                    <img src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}" />
                </div>

                <div>
                    <h3 class="user-dashboard-summary-name">{{ $user?->name }}</h3>
                    <p class="user-dashboard-summary-email">{{ $user?->email }}</p>
                </div>
            </section>

            <section>
                <div class="user-dashboard-summary-qr">
                    <img src="{{ $user->qr_code_url }}" alt="Kode QR profil {{ $user->name }}" />
                </div>
            </section>

            <dl class="user-dashboard-summary-meta" style="grid-column: 1 / -1;">
                <div class="user-dashboard-summary-meta-item" style="grid-column: 1 / -1;">
                    <dt>Nomor Tanda Anggota</dt>
                    <dd>{{ $user?->nta ?: '-' }}</dd>
                </div>

                <div class="user-dashboard-summary-meta-item" style="grid-column: 1 / -1;">
                    <dt>Status</dt>
                    <dd class="user-dashboard-summary-activity-status">{{ $attendanceActivitySummaries['overall']['label'] }}</dd>
                </div>

                <div class="user-dashboard-summary-meta-item">
                    <dt>Jabatan</dt>
                    <dd>{{ $user?->jabatan ?: '-' }}</dd>
                </div>
                <div class="user-dashboard-summary-meta-item">
                    <dt>Satuan</dt>
                    <dd>{{ $user?->satuan ?: '-' }}</dd>
                </div>
                <div class="user-dashboard-summary-meta-item">
                    <dt>Golongan</dt>
                    <dd>{{ $user?->golongan ?: '-' }}</dd>
                </div>
                <div class="user-dashboard-summary-meta-item">
                    <dt>Tingkatan</dt>
                    <dd>{{ $user?->tingkatan ?: '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    @foreach (['internal', 'external'] as $type)
        @php($summary = $attendanceActivitySummaries[$type])
        <section class="attendance-activity-card {{ $type === 'external' ? 'attendance-activity-card--external' : 'attendance-activity-card--internal' }}" aria-label="Persentase kehadiran {{ strtolower($summary['activity']) }}">
            <div>
                <h3 class="attendance-activity-card-heading">Kehadiran {{ $summary['activity'] }} · {{ now()->year }}</h3>
                <p class="attendance-activity-card-percentage">{{ $summary['percentage'] }}%</p>
            </div>

            <div>
                <span class="attendance-activity-card-status">{{ $summary['label'] }}</span>
                <p class="attendance-activity-card-detail" style="margin-top: .75rem;">
                    @if ($summary['total'] > 0)
                        {{ $summary['attended'] }} dari {{ $summary['total'] }} kegiatan selesai dihadiri
                    @else
                        Belum ada kegiatan selesai.
                    @endif
                </p>
            </div>
        </section>
    @endforeach
</div>

<script>
    if (!window.memberCardDownloadHandlerBound) {
        window.memberCardDownloadHandlerBound = true;

        document.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-download-member-card]');
            if (!button) return;

            const originalLabel = button.textContent.trim();
            button.disabled = true;
            button.textContent = 'Menyiapkan kartu…';

            try {
                const [photo, qr, logo] = await Promise.all([
                    loadMemberCardImage(button.dataset.photo),
                    loadMemberCardImage(button.dataset.qr),
                    loadMemberCardImage(button.dataset.logo),
                ]);
                const canvas = document.createElement('canvas');
                canvas.width = 3200;
                canvas.height = 2000;
                const context = canvas.getContext('2d');

                if (!context) throw new Error('Browser tidak dapat membuat gambar kartu.');

                context.scale(2, 2);
                context.imageSmoothingEnabled = true;
                context.imageSmoothingQuality = 'high';

                drawMemberCardRoundedRect(context, 34, 34, 1532, 932, 42, '#fffdf9');
                drawMemberCardRoundedRect(context, 34, 34, 1532, 192, 42, '#173c35');
                context.fillStyle = '#173c35';
                context.fillRect(34, 160, 1532, 66);

                context.fillStyle = '#c9a227';
                context.fillRect(34, 224, 1532, 7);

                drawMemberCardContain(context, logo, 68, 54, 132, 150);

                context.fillStyle = '#ffffff';
                context.font = '700 48px Arial, sans-serif';
                context.fillText('KARTU ANGGOTA', 218, 112);
                context.fillStyle = '#e8d9a8';
                context.font = '500 24px Arial, sans-serif';
                context.fillText('PRAMUKA UNIVERSITAS SUMATERA UTARA', 220, 157);
                context.fillStyle = '#ffffff';
                context.font = '700 19px Arial, sans-serif';
                context.textAlign = 'right';
                context.fillText('IDENTITAS ANGGOTA', 1510, 112);
                context.textAlign = 'left';

                drawMemberCardRoundedRect(context, 72, 286, 310, 480, 28, '#f5f0e8');
                context.save();
                drawMemberCardRoundedPath(context, 80, 294, 294, 464, 22);
                context.clip();
                drawMemberCardCover(context, photo, 80, 294, 294, 464);
                context.restore();

                drawMemberCardRoundedRect(context, 416, 286, 730, 480, 28, '#ffffff');
                const memberFields = [
                    ['NTA', button.dataset.nta],
                    ['NAMA', button.dataset.name],
                    ['GOLONGAN', button.dataset.golongan],
                    ['SATUAN', button.dataset.satuan],
                    ['JABATAN', button.dataset.jabatan],
                ];
                const fieldTops = [326, 410, 494, 578, 662];

                memberFields.forEach(([label, value], index) => {
                    const top = fieldTops[index];
                    context.fillStyle = '#9b7658';
                    context.font = '700 17px Arial, sans-serif';
                    context.fillText(label, 456, top);
                    drawMemberCardWrappedText(context, value || '-', 456, top + 34, 650, 31, 1, 27);

                    if (index < memberFields.length - 1) {
                        const separatorY = top + 65;
                        context.fillStyle = '#eee8df';
                        context.fillRect(456, separatorY, 650, 2);
                    }
                });

                drawMemberCardRoundedRect(context, 1180, 350, 340, 340, 30, '#f7f3ec');
                drawMemberCardRoundedRect(context, 1204, 374, 292, 292, 24, '#ffffff');
                context.drawImage(qr, 1220, 390, 260, 260);
                context.fillStyle = '#173c35';
                context.font = '700 18px Arial, sans-serif';
                context.textAlign = 'center';
                context.fillText('PINDAI UNTUK PROFIL ANGGOTA', 1350, 725);
                context.textAlign = 'left';

                context.fillStyle = '#c9a227';
                context.fillRect(72, 830, 1456, 2);
                context.fillStyle = '#6b6258';
                context.font = '500 20px Arial, sans-serif';
                context.fillText('Kartu identitas anggota Pramuka USU', 76, 878);
                context.textAlign = 'right';
                context.fillStyle = '#173c35';
                context.font = '700 18px Arial, sans-serif';
                context.fillText('SABHA BERSAUDARA', 1524, 878);
                context.textAlign = 'left';

                const blob = await new Promise((resolve, reject) => {
                    canvas.toBlob((result) => result ? resolve(result) : reject(new Error('PNG kartu gagal dibuat.')), 'image/png');
                });
                const downloadUrl = URL.createObjectURL(blob);
                const downloadLink = document.createElement('a');
                const filename = (button.dataset.name || 'anggota-pramuka')
                    .toLocaleLowerCase('id-ID')
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-|-$/g, '');
                downloadLink.href = downloadUrl;
                downloadLink.download = `kartu-anggota-${filename || 'pramuka'}.png`;
                document.body.append(downloadLink);
                downloadLink.click();
                downloadLink.remove();
                window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);

                showMemberCardToast('Kartu Anggota Pramuka USU berhasil diunduh.');
            } catch (error) {
                console.error('Member card download failed:', error);
                showMemberCardToast(error instanceof Error ? error.message : 'Kartu gagal diunduh. Coba lagi.', true);
            } finally {
                button.disabled = false;
                button.textContent = originalLabel;
            }
        });
    }

    function showMemberCardToast(message, isError = false) {
        let toast = document.querySelector('[data-member-card-download-toast]');

        if (!toast) {
            toast = document.createElement('div');
            toast.dataset.memberCardDownloadToast = '';
            toast.setAttribute('role', isError ? 'alert' : 'status');
            toast.setAttribute('aria-live', isError ? 'assertive' : 'polite');
            toast.style.cssText = 'position:fixed;top:5.5rem;right:1.25rem;z-index:10000;display:flex;align-items:center;gap:.75rem;width:min(24rem,calc(100vw - 2rem));padding:1rem 1.125rem;border:1px solid #e8dfd8;border-left:4px solid #16a34a;border-radius:1rem;background:#fff;color:#33251e;box-shadow:0 16px 42px rgba(39,26,19,.2);font:600 .9rem/1.5 Inter,ui-sans-serif,system-ui,sans-serif;opacity:0;transform:translateY(-.5rem);transition:opacity .18s ease,transform .18s ease;';
            document.body.append(toast);
        }

        toast.setAttribute('role', isError ? 'alert' : 'status');
        toast.setAttribute('aria-live', isError ? 'assertive' : 'polite');
        toast.style.borderLeftColor = isError ? '#b91c1c' : '#16a34a';
        toast.replaceChildren();

        const icon = document.createElement('span');
        icon.setAttribute('aria-hidden', 'true');
        icon.textContent = isError ? '!' : '✓';
        icon.style.cssText = `display:grid;flex:0 0 1.75rem;width:1.75rem;height:1.75rem;place-items:center;border-radius:50%;background:${isError ? '#fef2f2' : '#f0fdf4'};color:${isError ? '#b91c1c' : '#16a34a'};font-size:1rem;font-weight:800;`;

        const text = document.createElement('span');
        text.textContent = message;
        toast.append(icon, text);
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        });

        window.clearTimeout(window.memberCardToastTimeout);
        window.memberCardToastTimeout = window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-.5rem)';
            window.setTimeout(() => toast.remove(), 200);
        }, 4000);
    }

    function loadMemberCardImage(source) {
        return new Promise((resolve, reject) => {
            if (!source) {
                reject(new Error('Foto atau QR profil belum tersedia.'));
                return;
            }

            const image = new Image();
            image.onload = () => resolve(image);
            image.onerror = () => reject(new Error('Foto atau QR profil tidak dapat dimuat.'));
            image.src = source;
        });
    }

    function drawMemberCardRoundedPath(context, x, y, width, height, radius) {
        context.beginPath();
        context.moveTo(x + radius, y);
        context.lineTo(x + width - radius, y);
        context.quadraticCurveTo(x + width, y, x + width, y + radius);
        context.lineTo(x + width, y + height - radius);
        context.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
        context.lineTo(x + radius, y + height);
        context.quadraticCurveTo(x, y + height, x, y + height - radius);
        context.lineTo(x, y + radius);
        context.quadraticCurveTo(x, y, x + radius, y);
        context.closePath();
    }

    function drawMemberCardRoundedRect(context, x, y, width, height, radius, color) {
        drawMemberCardRoundedPath(context, x, y, width, height, radius);
        context.fillStyle = color;
        context.fill();
    }

    function drawMemberCardCover(context, image, x, y, width, height) {
        const scale = Math.max(width / image.width, height / image.height);
        const sourceWidth = width / scale;
        const sourceHeight = height / scale;
        const sourceX = (image.width - sourceWidth) / 2;
        const sourceY = (image.height - sourceHeight) / 2;
        context.drawImage(image, sourceX, sourceY, sourceWidth, sourceHeight, x, y, width, height);
    }

    function drawMemberCardContain(context, image, x, y, width, height) {
        const scale = Math.min(width / image.width, height / image.height);
        const drawWidth = image.width * scale;
        const drawHeight = image.height * scale;
        context.drawImage(image, x + (width - drawWidth) / 2, y + (height - drawHeight) / 2, drawWidth, drawHeight);
    }

    function drawMemberCardWrappedText(context, value, x, y, maxWidth, lineHeight, maxLines, fontSize) {
        const words = String(value).trim().split(/\s+/).filter(Boolean);
        const lines = [];
        let line = '';
        context.fillStyle = '#172033';
        context.font = `700 ${fontSize}px Arial, sans-serif`;

        words.forEach((word) => {
            const candidate = line ? `${line} ${word}` : word;
            if (line && context.measureText(candidate).width > maxWidth) {
                lines.push(line);
                line = word;
            } else {
                line = candidate;
            }
        });
        if (line) lines.push(line);

        lines.slice(0, maxLines).forEach((text, index) => {
            const finalText = index === maxLines - 1 && lines.length > maxLines ? `${text}…` : text;
            context.fillText(finalText, x, y + index * lineHeight, maxWidth);
        });
    }
</script>
</x-filament-widgets::widget>

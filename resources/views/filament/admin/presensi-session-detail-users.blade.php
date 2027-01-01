<style>
    .presensi-roster-card {
        overflow: hidden;
        border: 1px solid #e7e3df;
        border-radius: 1.25rem;
        background: #fff;
        box-shadow: 0 8px 24px rgba(62, 39, 26, .06);
    }

    .presensi-roster-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        border-bottom: 1px solid #eee8e3;
        padding: 1.15rem 1.35rem;
    }

    .presensi-roster-heading h2 {
        margin: 0;
        color: #3e271a;
        font-size: 1rem;
        font-weight: 750;
    }

    .presensi-roster-heading p {
        margin: .25rem 0 0;
        color: #7a6a60;
        font-size: .8rem;
    }

    .presensi-roster-count {
        flex: 0 0 auto;
        border: 1px solid #eadfd6;
        border-radius: 999px;
        background: #fbf7f3;
        color: #5d4037;
        padding: .45rem .75rem;
        font-size: .75rem;
        font-weight: 700;
    }

    .presensi-roster-scroll {
        max-width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .presensi-roster-table {
        width: 100%;
        min-width: 64rem;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        text-align: left;
    }

    .presensi-roster-table th {
        position: sticky;
        z-index: 1;
        top: 0;
        border-bottom: 1px solid #e9e3dd;
        background: #f8f5f1;
        color: #75665c;
        padding: .85rem 1rem;
        font-size: .68rem;
        font-weight: 750;
        letter-spacing: .075em;
        text-transform: uppercase;
    }

    .presensi-roster-table td {
        border-bottom: 1px solid #f0ece8;
        color: #334155;
        padding: .8rem 1rem;
        font-size: .83rem;
        line-height: 1.45;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .presensi-roster-table tbody tr:last-child td { border-bottom: 0; }
    .presensi-roster-table tbody tr:hover { background: #fcfaf8; }
    .presensi-roster-table .presensi-roster-kind { white-space: nowrap; }

    .presensi-roster-table select {
        width: 100%;
        min-width: 8rem;
        border: 1px solid #ded5ce !important;
        border-radius: .75rem !important;
        background: #fff !important;
        padding: .55rem .7rem !important;
        color: #3e271a !important;
        font-size: .8rem;
        font-weight: 600;
        box-shadow: none !important;
    }

    .presensi-roster-table select:focus {
        border-color: #8b6b56 !important;
        outline: 3px solid rgba(139, 107, 86, .15) !important;
        outline-offset: 1px;
    }

    .presensi-roster-empty {
        margin: 1.25rem;
        border: 1px dashed #d9cec5;
        border-radius: 1rem;
        background: #fcfaf8;
        padding: 1.25rem;
        color: #75665c;
        font-size: .875rem;
        text-align: center;
    }

    @media (max-width: 640px) {
        .presensi-roster-heading { align-items: flex-start; padding: 1rem; }
        .presensi-roster-table { min-width: 60rem; }
        .presensi-roster-table th,
        .presensi-roster-table td { padding-right: .75rem; padding-left: .75rem; }
    }
</style>

<section class="presensi-roster-card" aria-labelledby="presensi-roster-title">
    <header class="presensi-roster-heading">
        <div>
            <h2 id="presensi-roster-title">Daftar Peserta Presensi</h2>
            <p>Sasaran kegiatan: {{ $session->targetTypeLabel() }}</p>
        </div>
        <span class="presensi-roster-count">{{ method_exists($users, 'total') ? $users->total() : $users->count() }} anggota</span>
    </header>

    @if ($users->isNotEmpty())
        <div class="presensi-roster-scroll">
            <table class="presensi-roster-table">
                <colgroup>
                    <col style="width: 22%">
                    <col style="width: 12%">
                    <col style="width: 25%">
                    <col style="width: 15%">
                    <col style="width: 16%">
                    <col style="width: 10%">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Jam Presensi</th>
                        <th scope="col">Metode</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @php
                            $record = $user->presensiRecords->first();
                            $isPresent = in_array($record?->status, ['hadir', 'terlambat'], true);
                        @endphp
                        <tr data-presensi-user-row>
                            <td>{{ $user->name }}</td>
                            <td class="presensi-roster-kind">{{ $user->jenis_user_label }}</td>
                            <td>{{ $user->satuan ?: '-' }}</td>
                            <td>
                                <select aria-label="Status presensi {{ $user->name }}" class="attendance-status-select" data-user-id="{{ $user->id }}" data-session-id="{{ $session->id }}">
                                    <option value="hadir" @selected($isPresent)>Hadir</option>
                                    <option value="tidak" @selected(! $isPresent)>Tidak Hadir</option>
                                </select>
                            </td>
                            <td data-presensi-scanned-at>{{ $record?->scanned_at?->format('d M Y H:i') ?? '-' }}</td>
                            <td data-presensi-method>{{ $record?->method ? ucfirst($record->method) : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-[#eee8e3] px-4 py-3">
            {{ $users->links() }}
        </div>
    @else
        <div class="presensi-roster-empty">Belum ada anggota aktif dalam sasaran presensi ini.</div>
    @endif
</section>

<script>
    if (!document.documentElement.dataset.presensiStatusHandlerBound) {
        document.documentElement.dataset.presensiStatusHandlerBound = 'true';

        document.addEventListener('change', async (event) => {
            const select = event.target.closest('select.attendance-status-select');
            if (!select) return;

            const row = select.closest('[data-presensi-user-row]');
            const previousValue = select.dataset.savedValue ?? (select.value === 'hadir' ? 'tidak' : 'hadir');
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!token) {
                select.value = previousValue;
                window.alert('Token keamanan tidak tersedia. Muat ulang halaman lalu coba lagi.');
                return;
            }

            select.disabled = true;

            try {
                const response = await fetch('{{ route('admin.presensi.update-status', $session) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: new URLSearchParams({
                        user_id: select.dataset.userId,
                        status: select.value,
                    }),
                });
                const payload = await response.json();

                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Status presensi gagal disimpan.');
                }

                select.dataset.savedValue = select.value;
                row.querySelector('[data-presensi-scanned-at]').textContent = payload.scannedAt || '-';
                row.querySelector('[data-presensi-method]').textContent = payload.method || '-';
            } catch (error) {
                select.value = previousValue;
                window.alert(error instanceof Error ? error.message : 'Status presensi gagal disimpan. Coba lagi.');
            } finally {
                select.disabled = false;
            }
        });
    }
</script>

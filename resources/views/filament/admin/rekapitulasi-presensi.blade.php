<x-filament-panels::page>
    <style>
        .attendance-recap-card {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 24px rgba(62, 39, 26, 0.08);
        }

        .attendance-recap-scroll {
            max-width: 100%;
            overflow-x: auto;
            overscroll-behavior-x: contain;
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }

        .attendance-recap-table {
            width: 100%;
            min-width: 820px;
            border-collapse: collapse;
            color: #334155;
            font-size: 0.875rem;
            text-align: left;
        }

        .attendance-recap-table thead {
            background: #f8fafc;
        }

        .attendance-recap-table th,
        .attendance-recap-table td {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .attendance-recap-table th {
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .attendance-recap-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .attendance-recap-table tbody tr:hover {
            background: #faf8f4;
        }

        .attendance-recap-number {
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        .attendance-recap-empty {
            padding: 2rem;
            color: #64748b;
            text-align: center;
        }
    </style>

    <div class="attendance-recap-card">
        @if (empty($agendas))
            <div class="attendance-recap-empty" role="status">
                Belum ada kegiatan untuk ditampilkan.
            </div>
        @else
            <div class="attendance-recap-scroll" tabindex="0" role="region" aria-label="Tabel Rekapitulasi Presensi">
                <table class="attendance-recap-table">
                    <thead>
                        <tr>
                            <th scope="col">Nama Kegiatan</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col" class="attendance-recap-number">Total Presensi</th>
                            <th scope="col" class="attendance-recap-number">Hadir</th>
                            <th scope="col" class="attendance-recap-number">Terlambat</th>
                            <th scope="col" class="attendance-recap-number">Izin</th>
                            <th scope="col" class="attendance-recap-number">Tidak Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($agendas as $agenda)
                            <tr>
                                <td>{{ $agenda['name'] ?? '-' }}</td>
                                <td>
                                    {{ filled($agenda['starts_at'] ?? null)
                                        ? \Illuminate\Support\Carbon::parse($agenda['starts_at'])->format('d M Y H:i')
                                        : '-' }}
                                </td>
                                <td class="attendance-recap-number">{{ $agenda['total_attendances'] ?? 0 }}</td>
                                <td class="attendance-recap-number">{{ $agenda['hadir_count'] ?? 0 }}</td>
                                <td class="attendance-recap-number">{{ $agenda['terlambat_count'] ?? 0 }}</td>
                                <td class="attendance-recap-number">{{ $agenda['izin_count'] ?? 0 }}</td>
                                <td class="attendance-recap-number">{{ $agenda['tidak_count'] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-filament-panels::page>

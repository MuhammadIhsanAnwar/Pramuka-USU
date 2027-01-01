<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 18px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #1f2937; }
        h1 { color: #5D4037; margin: 0 0 6px; font-size: 16px; }
        h2 { color: #5D4037; margin: 12px 0 6px; font-size: 12px; }
        p { margin: 0 0 8px; }
        .month { page-break-after: always; }
        .month:last-child { page-break-after: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 3px 4px; text-align: center; vertical-align: middle; }
        th { background: #F5F5DC; color: #5D4037; }
        td.identity, th.identity { text-align: left; }
    </style>
</head>
<body>
    <h1>Rekapitulasi Presensi {{ $year }}</h1>
    <p>Kode tanggal: i = internal, e = eksternal; H = hadir, A = tidak hadir.</p>
    @forelse ($months as $month)
        <section class="month">
            <h2>{{ $month['name'] }} {{ $year }}</h2>
            <table>
                <thead>
                    <tr>
                        <th class="identity">Nama</th>
                        <th class="identity">Satuan</th>
                        <th class="identity">Jabatan</th>
                        <th class="identity">NTA</th>
                        @foreach ($month['activities'] as $activity)
                            <th title="{{ $activity['name'] }}">{{ $activity['column_label'] }}</th>
                        @endforeach
                        <th>Hi</th>
                        <th>He</th>
                        <th>Ai</th>
                        <th>Ae</th>
                        <th>Aktif Internal (%)</th>
                        <th>Aktif Eksternal (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($month['members'] as $member)
                        <tr>
                            <td class="identity">{{ $member['name'] }}</td>
                            <td class="identity">{{ $member['satuan'] }}</td>
                            <td class="identity">{{ $member['jabatan'] }}</td>
                            <td class="identity">{{ $member['nta'] }}</td>
                            @foreach ($month['activities'] as $activity)
                                <td>{{ $member['cells'][$activity['key']] ?? '-' }}</td>
                            @endforeach
                            <td>{{ $member['hi'] }}</td>
                            <td>{{ $member['he'] }}</td>
                            <td>{{ $member['ai'] }}</td>
                            <td>{{ $member['ae'] }}</td>
                            <td>{{ $member['internal_percentage'] }}%</td>
                            <td>{{ $member['external_percentage'] }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ 10 + count($month['activities']) }}">Belum ada anggota yang memenuhi kriteria kegiatan bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @empty
        <p>Tidak ada data untuk tahun ini.</p>
    @endforelse
</body>
</html>

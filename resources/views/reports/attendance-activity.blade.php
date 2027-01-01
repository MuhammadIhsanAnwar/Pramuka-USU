<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        h1 { color: #5D4037; margin: 0 0 12px; font-size: 18px; }
        h2 { color: #5D4037; margin: 18px 0 8px; font-size: 13px; }
        .metadata { width: 100%; margin-bottom: 14px; }
        .metadata td { padding: 4px 8px 4px 0; vertical-align: top; }
        .label { width: 130px; color: #64748b; font-weight: bold; }
        table.attendees { width: 100%; border-collapse: collapse; }
        .attendees th, .attendees td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; vertical-align: top; }
        .attendees th { background: #F5F5DC; color: #5D4037; }
    </style>
</head>
<body>
    <h1>Rekapitulasi Presensi Kegiatan</h1>
    <table class="metadata">
        <tr><td class="label">Nama Kegiatan</td><td>{{ $detail['activity']['name'] }}</td></tr>
        <tr><td class="label">Jenis Kegiatan</td><td>{{ $detail['activity']['type'] }}</td></tr>
        <tr><td class="label">Tanggal Kegiatan</td><td>{{ $detail['activity']['activity_date'] }}</td></tr>
        <tr><td class="label">Mulai Presensi</td><td>{{ $detail['activity']['attendance_date'] }}</td></tr>
        <tr><td class="label">Lokasi</td><td>{{ $detail['activity']['location'] }}</td></tr>
        <tr><td class="label">Penyelenggara</td><td>{{ $detail['activity']['organizer'] }}</td></tr>
        <tr><td class="label">Sasaran</td><td>{{ $detail['activity']['target'] }}</td></tr>
    </table>

    <h2>Daftar Hadir ({{ count($detail['attendees']) }})</h2>
    <table class="attendees">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Satuan</th>
                <th>Jabatan</th>
                <th>NTA</th>
                <th>Waktu Presensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detail['attendees'] as $attendee)
                <tr>
                    <td>{{ $attendee['name'] }}</td>
                    <td>{{ $attendee['satuan'] }}</td>
                    <td>{{ $attendee['jabatan'] }}</td>
                    <td>{{ $attendee['nta'] }}</td>
                    <td>{{ $attendee['attendance_at'] }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada peserta yang tercatat hadir.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

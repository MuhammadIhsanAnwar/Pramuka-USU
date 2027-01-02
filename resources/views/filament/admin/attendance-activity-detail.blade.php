<x-filament-panels::page>
    <div class="attendance-report-page attendance-activity-detail">
        <section class="attendance-activity-detail__overview" aria-label="Informasi kegiatan">
            <div class="attendance-activity-detail__field">
                <span>Jenis Kegiatan</span>
                <strong>{{ $detail['activity']['type'] }}</strong>
            </div>
            <div class="attendance-activity-detail__field">
                <span>Tanggal Kegiatan</span>
                <strong>{{ $detail['activity']['activity_date'] }}</strong>
            </div>
            <div class="attendance-activity-detail__field">
                <span>Waktu Mulai Presensi</span>
                <strong>{{ $detail['activity']['attendance_date'] }}</strong>
            </div>
            <div class="attendance-activity-detail__field">
                <span>Lokasi</span>
                <strong>{{ $detail['activity']['location'] }}</strong>
            </div>
            <div class="attendance-activity-detail__field">
                <span>Penyelenggara</span>
                <strong>{{ $detail['activity']['organizer'] }}</strong>
            </div>
            <div class="attendance-activity-detail__field">
                <span>Sasaran</span>
                <strong>{{ $detail['activity']['target'] }}</strong>
            </div>
            <div class="attendance-activity-detail__field attendance-activity-detail__field--description">
                <span>Deskripsi</span>
                <strong>{{ strip_tags($detail['activity']['description']) }}</strong>
            </div>
        </section>

        <section class="attendance-activity-detail__attendees">
            <div class="attendance-activity-detail__heading">
                <h2>Daftar Hadir</h2>
                <span>{{ count($detail['attendees']) }} peserta</span>
            </div>
            @if ($detail['attendees'] === [])
                <div class="attendance-activity-detail__empty" role="status">
                    Belum ada peserta yang tercatat hadir.
                </div>
            @else
                <div class="attendance-activity-detail__table-wrap" tabindex="0" role="region" aria-label="Daftar hadir kegiatan">
                    <table class="attendance-activity-detail__table">
                        <thead>
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col">Satuan</th>
                                <th scope="col">Jabatan</th>
                                <th scope="col">NTA</th>
                                <th scope="col">Bukti Hadir</th>
                                <th scope="col">Waktu Presensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail['attendees'] as $attendee)
                                <tr>
                                    <td class="attendance-activity-detail__name">{{ $attendee['name'] }}</td>
                                    <td>{{ $attendee['satuan'] }}</td>
                                    <td>{{ $attendee['jabatan'] }}</td>
                                    <td>{{ $attendee['nta'] }}</td>
                                    <td>
                                        @if (filled($attendee['proof_url'] ?? null))
                                            <a href="{{ $attendee['proof_url'] }}" target="_blank" rel="noopener noreferrer">
                                                <img src="{{ $attendee['proof_url'] }}" alt="Bukti hadir {{ $attendee['name'] }}" loading="lazy" decoding="async" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="attendance-activity-detail__nowrap">{{ $attendee['attendance_at'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>

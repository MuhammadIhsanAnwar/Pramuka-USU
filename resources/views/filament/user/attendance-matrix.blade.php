<x-filament-panels::page>
    <div class="attendance-report-page attendance-matrix-page">
    <div class="attendance-matrix-controls">
        <label for="attendance-matrix-year" class="text-sm font-medium text-gray-700 dark:text-gray-200">Tahun</label>
        <select
            id="attendance-matrix-year"
            wire:model.live="year"
            class="year-select-control"
        >
            @foreach ($availableYears as $availableYear)
                <option value="{{ $availableYear }}">{{ $availableYear }}</option>
            @endforeach
        </select>
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Kode tanggal: <strong>i</strong> = internal, <strong>e</strong> = eksternal;
            <strong>H</strong> = hadir, <strong>A</strong> = tidak hadir.
        </p>
    </div>

    <div class="attendance-matrix-export-tools" style="display:flex;flex-wrap:wrap;align-items:end;gap:.75rem 1rem;margin:0 0 1.25rem;padding:1rem 1.1rem;border:1px solid #eadfd4;border-radius:1rem;background:#fff;">
        <div style="display:grid;gap:.35rem;min-width:12rem;">
            <label for="attendance-export-month" class="text-sm font-medium text-gray-700 dark:text-gray-200">Pilih bulan untuk diunduh</label>
            <select id="attendance-export-month" wire:model.live="exportMonth" class="year-select-control">
                <option value="">Pilih bulan</option>
                @foreach ($months as $availableMonth)
                    <option value="{{ $availableMonth['number'] }}">{{ $availableMonth['name'] }}</option>
                @endforeach
            </select>
        </div>
        @php($selectedExportMonth = collect($months)->firstWhere('number', (int) $exportMonth))
        @if ($selectedExportMonth)
            <a href="{{ route('reports.user_attendance_matrix.pdf', ['year' => $year, 'month' => $selectedExportMonth['number']]) }}" target="_blank" rel="noopener" class="inline-flex items-center rounded-lg bg-[#3e271a] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#2b1b10]">Unduh PDF</a>
            <a href="{{ route('reports.user_attendance_matrix.excel', ['year' => $year, 'month' => $selectedExportMonth['number']]) }}" target="_blank" rel="noopener" class="inline-flex items-center rounded-lg border border-[#d7c3b2] bg-white px-4 py-2.5 text-sm font-semibold text-[#3e271a] hover:bg-[#f8f3ee]">Unduh Excel</a>
        @else
            <button type="button" disabled class="inline-flex items-center rounded-lg bg-[#3e271a] px-4 py-2.5 text-sm font-semibold text-white opacity-45">Unduh PDF</button>
            <button type="button" disabled class="inline-flex items-center rounded-lg border border-[#d7c3b2] bg-white px-4 py-2.5 text-sm font-semibold text-[#3e271a] opacity-45">Unduh Excel</button>
        @endif
    </div>

    <div style="margin:0 0 1rem;padding:.85rem 1rem;border-left:4px solid #c9a227;border-radius:.65rem;background:#fbf7ed;color:#594638;font-size:.85rem;line-height:1.55;">
        <strong>Ambang keaktifan:</strong>
        Sangat Aktif ≥ {{ $activityThresholds['very_active'] }}%,
        Aktif ≥ {{ $activityThresholds['active'] }}%,
        Kurang Aktif ≥ {{ $activityThresholds['less_active'] }}%,
        Tidak Aktif &lt; {{ $activityThresholds['less_active'] }}%.
        Keterangan anggota mengikuti persentase tertinggi dari keaktifan internal dan eksternal.
    </div>

    <details style="margin:0 0 1.25rem;border:1px solid #eadfd4;border-radius:.85rem;background:#fff;">
        <summary style="cursor:pointer;padding:.85rem 1rem;color:#3e271a;font-size:.88rem;font-weight:700;">Informasi aturan perhitungan rekapitulasi</summary>
        <ul style="display:grid;gap:.45rem;margin:0;padding:0 1.25rem 1rem 2.25rem;color:#594638;font-size:.84rem;line-height:1.55;list-style:disc;">
            <li>Kegiatan yang waktu presensinya sudah berakhir sebelum akun dibuat ditandai “-” dan tidak masuk persentase. Akun yang dibuat saat rentang presensi masih terbuka tetap dihitung sejak akun dibuat.</li>
            <li>Aturan Calon Anggota hanya berlaku untuk akun yang tercatat berstatus Calon Anggota saat kegiatan berlangsung. Jika statusnya kemudian berubah menjadi anggota, ketidakhadiran pada masa Calon Anggota dikeluarkan dari persentase, sedangkan kehadiran tetap dihitung. Akun yang sejak awal bukan Calon Anggota dihitung normal sejak dibuat.</li>
            <li>Setelah akun dinonaktifkan, kegiatan berikutnya ditandai “-” dan tidak menambah atau mengurangi persentase. Riwayat sebelum tanggal nonaktif tetap ditampilkan.</li>
            <li>Akun nonaktif tidak ditampilkan pada rekapitulasi tahun berikutnya.</li>
        </ul>
    </details>

    @if (empty($months))
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900 sm:p-5">
            <x-panel-empty-state
                title="Belum ada kegiatan"
                :message="'Belum ada kegiatan pada tahun '.$year.'. Coba pilih tahun lain untuk melihat rekap presensi.'"
            />
        </div>
    @else
        <div class="space-y-6">
            @foreach ($months as $month)
                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    <div class="max-w-full overflow-x-auto" tabindex="0" role="region" aria-label="Rekap presensi {{ $month['name'] }}">
                        <table class="attendance-matrix-table">
                            <thead>
                                <tr>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__name">Nama</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__satuan">Satuan</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__jabatan">Jabatan</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__nta">NTA</th>
                                    <th scope="colgroup" colspan="{{ max(1, count($month['activities'])) }}" class="attendance-matrix-table__month">{{ $month['name'] }} {{ $year }}</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__count" title="Hadir Internal">Hi</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__count" title="Hadir Eksternal">He</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__count" title="Absen Internal">Ai</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__count" title="Absen Eksternal">Ae</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__percentage">Aktif Internal</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__percentage">Aktif Eksternal</th>
                                    <th scope="col" rowspan="2" class="attendance-matrix-table__status">Keterangan</th>
                                </tr>
                                <tr>
                                    @foreach ($month['activities'] as $activity)
                                        <th scope="col" class="attendance-matrix-table__activity" title="{{ $activity['name'] }} - {{ $activity['type_label'] }} - {{ $activity['date'] }}">
                                            {{ $activity['column_label'] }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse ($month['members'] as $member)
                                    <tr>
                                        <th scope="row" class="attendance-matrix-table__name">{{ $member['name'] }}</th>
                                        <td class="attendance-matrix-table__satuan">{{ $member['satuan'] }}</td>
                                        <td class="attendance-matrix-table__jabatan">{{ $member['jabatan'] }}</td>
                                        <td class="attendance-matrix-table__nta">{{ $member['nta'] }}</td>
                                        @foreach ($month['activities'] as $activity)
                                            @php($attendanceMark = $member['cells'][$activity['key']] ?? null)
                                            <td class="attendance-matrix-table__activity">
                                                @if ($attendanceMark === 'H')
                                                    <span class="font-semibold text-green-700 dark:text-green-400">H</span>
                                                @elseif ($attendanceMark === 'A')
                                                    <span class="font-semibold text-rose-700 dark:text-rose-400">A</span>
                                                @else
                                                    <span class="text-gray-300 dark:text-gray-600">-</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="attendance-matrix-table__count">{{ $member['hi'] }}</td>
                                        <td class="attendance-matrix-table__count">{{ $member['he'] }}</td>
                                        <td class="attendance-matrix-table__count">{{ $member['ai'] }}</td>
                                        <td class="attendance-matrix-table__count">{{ $member['ae'] }}</td>
                                        <td class="attendance-matrix-table__percentage">{{ $member['internal_percentage'] }}%</td>
                                        <td class="attendance-matrix-table__percentage">{{ $member['external_percentage'] }}%</td>
                                        <td class="attendance-matrix-table__status">{{ $member['activity_status'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 11 + count($month['activities']) }}" class="p-4">
                                            <x-panel-empty-state
                                                title="Belum ada anggota"
                                                message="Belum ada anggota yang memenuhi kriteria kegiatan bulan ini."
                                            />
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach
        </div>
    @endif
    </div>
</x-filament-panels::page>


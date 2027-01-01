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

    @if (empty($months))
        <div class="rounded-xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-500 shadow-sm dark:border-gray-700 dark:bg-gray-900" role="status">
            Belum ada kegiatan untuk tahun {{ $year }}.
        </div>
    @else
        <div class="space-y-6">
            @foreach ($months as $month)
                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    <div class="attendance-matrix-month-toolbar">
                        <span>Unduh rekap bulan ini</span>
                        <div class="flex flex-wrap gap-2">
                            <a
                                href="{{ route('reports.user_attendance_matrix.pdf', ['year' => $year, 'month' => $month['number']]) }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800"
                            >PDF Bulan Ini</a>
                            <a
                                href="{{ route('reports.user_attendance_matrix.excel', ['year' => $year, 'month' => $month['number']]) }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800"
                            >Excel Bulan Ini</a>
                        </div>
                    </div>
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
                                        <td colspan="{{ 11 + count($month['activities']) }}" class="px-4 py-6 text-center text-gray-500">
                                            Belum ada anggota yang memenuhi kriteria kegiatan bulan ini.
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


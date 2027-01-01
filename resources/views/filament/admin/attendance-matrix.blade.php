<x-filament-panels::page>
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <label for="attendance-matrix-year" class="text-sm font-medium text-gray-700 dark:text-gray-200">Tahun</label>
        <select
            id="attendance-matrix-year"
            wire:model.live="year"
            class="min-w-32 rounded-lg border-gray-300 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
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
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-4 py-3 dark:border-gray-700">
                        <h2 class="text-base font-semibold text-gray-900 dark:text-white">{{ $month['name'] }} {{ $year }}</h2>
                        <div class="flex flex-wrap gap-2">
                            <a
                                href="{{ route('reports.attendance_matrix.pdf', ['year' => $year, 'month' => $month['number']]) }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800"
                            >PDF Bulan Ini</a>
                            <a
                                href="{{ route('reports.attendance_matrix.excel', ['year' => $year, 'month' => $month['number']]) }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800"
                            >Excel Bulan Ini</a>
                        </div>
                    </div>
                    <div class="max-w-full overflow-x-auto" tabindex="0" role="region" aria-label="Rekap presensi {{ $month['name'] }}">
                        <table class="w-full min-w-max divide-y divide-gray-200 text-left text-xs dark:divide-gray-700">
                            <thead class="bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                <tr>
                                    <th scope="col" class="sticky left-0 z-10 min-w-40 bg-gray-50 px-3 py-3 dark:bg-gray-800">Nama</th>
                                    <th scope="col" class="min-w-28 px-3 py-3">Satuan</th>
                                    <th scope="col" class="min-w-28 px-3 py-3">Jabatan</th>
                                    <th scope="col" class="min-w-24 px-3 py-3">NTA</th>
                                    @foreach ($month['activities'] as $activity)
                                        <th scope="col" class="min-w-12 px-2 py-3 text-center" title="{{ $activity['name'] }} - {{ $activity['type_label'] }} - {{ $activity['date'] }}">
                                            {{ $activity['column_label'] }}
                                        </th>
                                    @endforeach
                                    <th scope="col" class="min-w-12 px-2 py-3 text-center" title="Hadir Internal">Hi</th>
                                    <th scope="col" class="min-w-12 px-2 py-3 text-center" title="Hadir Eksternal">He</th>
                                    <th scope="col" class="min-w-12 px-2 py-3 text-center" title="Absen Internal">Ai</th>
                                    <th scope="col" class="min-w-12 px-2 py-3 text-center" title="Absen Eksternal">Ae</th>
                                    <th scope="col" class="min-w-28 px-2 py-3 text-center">Aktif Internal</th>
                                    <th scope="col" class="min-w-28 px-2 py-3 text-center">Aktif Eksternal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse ($month['members'] as $member)
                                    <tr class="hover:bg-amber-50/50 dark:hover:bg-gray-800/60">
                                        <th scope="row" class="sticky left-0 z-10 whitespace-nowrap bg-white px-3 py-2 font-medium text-gray-900 dark:bg-gray-900 dark:text-white">{{ $member['name'] }}</th>
                                        <td class="whitespace-nowrap px-3 py-2 text-gray-600 dark:text-gray-300">{{ $member['satuan'] }}</td>
                                        <td class="whitespace-nowrap px-3 py-2 text-gray-600 dark:text-gray-300">{{ $member['jabatan'] }}</td>
                                        <td class="whitespace-nowrap px-3 py-2 text-gray-600 dark:text-gray-300">{{ $member['nta'] }}</td>
                                        @foreach ($month['activities'] as $activity)
                                            @php($attendanceMark = $member['cells'][$activity['key']] ?? null)
                                            <td class="px-2 py-2 text-center">
                                                @if ($attendanceMark === 'H')
                                                    <span class="font-semibold text-green-700 dark:text-green-400">H</span>
                                                @elseif ($attendanceMark === 'A')
                                                    <span class="font-semibold text-rose-700 dark:text-rose-400">A</span>
                                                @else
                                                    <span class="text-gray-300 dark:text-gray-600">-</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="px-2 py-2 text-center">{{ $member['hi'] }}</td>
                                        <td class="px-2 py-2 text-center">{{ $member['he'] }}</td>
                                        <td class="px-2 py-2 text-center">{{ $member['ai'] }}</td>
                                        <td class="px-2 py-2 text-center">{{ $member['ae'] }}</td>
                                        <td class="px-2 py-2 text-center">{{ $member['internal_percentage'] }}%</td>
                                        <td class="px-2 py-2 text-center">{{ $member['external_percentage'] }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 10 + count($month['activities']) }}" class="px-4 py-6 text-center text-gray-500">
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
</x-filament-panels::page>

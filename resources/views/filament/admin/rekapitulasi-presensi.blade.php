<x-filament-panels::page>
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <label for="activity-recap-year" class="text-sm font-medium text-gray-700 dark:text-gray-200">Tahun</label>
        <select
            id="activity-recap-year"
            wire:model.live="year"
            class="fi-input-wrp min-w-32 rounded-lg border-gray-300 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
        >
            @foreach ($availableYears as $availableYear)
                <option value="{{ $availableYear }}">{{ $availableYear }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
        @if (empty($activities))
            <div class="p-8 text-center text-sm text-gray-500" role="status">
                Belum ada kegiatan untuk tahun {{ $year }}.
            </div>
        @else
            <div class="max-w-full overflow-x-auto" tabindex="0" role="region" aria-label="Tabel rekapitulasi kegiatan">
                <table class="w-full min-w-[760px] divide-y divide-gray-200 text-left text-sm dark:divide-gray-700">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama Kegiatan</th>
                            <th scope="col" class="px-4 py-3">Jenis</th>
                            <th scope="col" class="px-4 py-3">Tanggal</th>
                            <th scope="col" class="px-4 py-3 text-center">Hadir</th>
                            <th scope="col" class="px-4 py-3 text-center">Tidak Hadir</th>
                            <th scope="col" class="px-4 py-3 text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($activities as $activity)
                            @php
                                $detailUrl = \App\Filament\Admin\Pages\AttendanceActivityDetail::getUrl([
                                    'source' => $activity['source'],
                                    'activityId' => $activity['id'],
                                ]);
                            @endphp
                            <tr class="hover:bg-amber-50/50 dark:hover:bg-gray-800/60">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    <a href="{{ $detailUrl }}" class="hover:text-primary-600 hover:underline">
                                        {{ $activity['name'] }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $activity['type_label'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600 dark:text-gray-300">{{ $activity['date'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-green-700 dark:text-green-400">{{ $activity['present_count'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-rose-700 dark:text-rose-400">{{ $activity['absent_count'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ $detailUrl }}" class="text-primary-700 hover:underline dark:text-primary-300">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-filament-panels::page>

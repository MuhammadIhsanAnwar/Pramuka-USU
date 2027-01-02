<x-filament-panels::page>
    <div class="attendance-report-page attendance-recap-page">
    <div class="attendance-recap-year">
        <label for="activity-recap-year" class="text-sm font-medium text-gray-700 dark:text-gray-200">Tahun</label>
        <select
            id="activity-recap-year"
            wire:model.live="year"
            class="year-select-control"
        >
            @foreach ($availableYears as $availableYear)
                <option value="{{ $availableYear }}">{{ $availableYear }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
        @if (empty($activities))
            <div class="p-4 sm:p-5">
                <x-panel-empty-state
                    title="Belum ada kegiatan"
                    :message="'Belum ada kegiatan pada tahun '.$year.'. Coba pilih tahun lain untuk melihat rekapitulasi.'"
                />
            </div>
        @else
        <div class="attendance-recap-table-wrap" tabindex="0" role="region" aria-label="Tabel rekapitulasi kegiatan">
                <table class="attendance-recap-table">
                    <thead>
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama Kegiatan</th>
                            <th scope="col" class="px-4 py-3">Jenis</th>
                            <th scope="col" class="px-4 py-3">Tanggal Kegiatan</th>
                            <th scope="col" class="px-4 py-3 text-center">Hadir</th>
                            <th scope="col" class="px-4 py-3 text-center">Tidak Hadir</th>
                            <th scope="col" class="px-4 py-3 text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            @php
                                $detailUrl = \App\Filament\Admin\Pages\AttendanceActivityDetail::getUrl([
                                    'source' => $activity['source'],
                                    'activityId' => $activity['id'],
                                ]);
                            @endphp
                            <tr>
                                <td class="attendance-recap-table__name">
                                    <a href="{{ $detailUrl }}" class="hover:text-primary-600 hover:underline">
                                        {{ $activity['name'] }}
                                    </a>
                                </td>
                                <td>{{ $activity['type_label'] }}</td>
                                <td class="attendance-recap-table__nowrap">{{ $activity['date'] }}</td>
                                <td class="attendance-recap-table__present">{{ $activity['present_count'] }}</td>
                                <td class="attendance-recap-table__absent">{{ $activity['absent_count'] }}</td>
                                <td class="attendance-recap-table__detail">
                                    <a href="{{ $detailUrl }}" class="text-primary-700 hover:underline dark:text-primary-300">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    </div>
</x-filament-panels::page>

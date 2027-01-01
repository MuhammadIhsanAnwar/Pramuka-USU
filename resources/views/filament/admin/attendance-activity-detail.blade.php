<x-filament-panels::page>
    <div class="mb-6 grid gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900 md:grid-cols-2">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Jenis Kegiatan</p>
            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $detail['activity']['type'] }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tanggal Kegiatan</p>
            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $detail['activity']['activity_date'] }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Waktu Mulai Presensi</p>
            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $detail['activity']['attendance_date'] }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Lokasi</p>
            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $detail['activity']['location'] }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Penyelenggara</p>
            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $detail['activity']['organizer'] }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Sasaran</p>
            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $detail['activity']['target'] }}</p>
        </div>
        <div class="md:col-span-2">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Deskripsi</p>
            <p class="mt-1 whitespace-pre-line text-sm text-gray-900 dark:text-white">{{ strip_tags($detail['activity']['description']) }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-700">
            <h2 class="font-semibold text-gray-900 dark:text-white">Daftar Hadir ({{ count($detail['attendees']) }})</h2>
        </div>
        @if ($detail['attendees'] === [])
            <div class="p-8 text-center text-sm text-gray-500" role="status">
                Belum ada peserta yang tercatat hadir.
            </div>
        @else
            <div class="max-w-full overflow-x-auto">
                <table class="w-full min-w-[700px] divide-y divide-gray-200 text-left text-sm dark:divide-gray-700">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama</th>
                            <th scope="col" class="px-4 py-3">Satuan</th>
                            <th scope="col" class="px-4 py-3">Jabatan</th>
                            <th scope="col" class="px-4 py-3">NTA</th>
                            <th scope="col" class="px-4 py-3">Waktu Presensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($detail['attendees'] as $attendee)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $attendee['name'] }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $attendee['satuan'] }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $attendee['jabatan'] }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $attendee['nta'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600 dark:text-gray-300">{{ $attendee['attendance_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-filament-panels::page>

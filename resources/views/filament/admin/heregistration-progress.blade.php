<div class="space-y-4">
    <p class="text-sm text-slate-600">
        {{ $campaign->name }} · {{ $users->count() }} {{ $campaign->targetTypeLabel() }}
    </p>

    @if ($users->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 text-center text-sm text-slate-600">
            Belum ada anggota yang menjadi sasaran.
        </div>
    @else
        <div class="max-h-[60vh] overflow-auto rounded-xl border border-slate-200">
            <table class="w-full min-w-[640px] divide-y divide-slate-200 text-left text-sm">
                <thead class="sticky top-0 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Status Heregistrasi</th>
                        <th class="px-4 py-3">Status Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        @php($completed = $user->heregistrationSubmissions->isNotEmpty())
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-emerald-100 text-emerald-700' => $completed,
                                    'bg-amber-100 text-amber-800' => ! $completed,
                                ])>
                                    {{ $completed ? 'Sudah Heregistrasi' : 'Belum Heregistrasi' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

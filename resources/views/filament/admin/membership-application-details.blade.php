<div class="space-y-4 p-2 text-sm text-slate-700">
    <dl class="grid gap-3 sm:grid-cols-2">
        <div><dt class="font-semibold text-slate-500">Nama lengkap</dt><dd class="mt-1">{{ $application->name }}</dd></div>
        <div><dt class="font-semibold text-slate-500">Email</dt><dd class="mt-1">{{ $application->email }}</dd></div>
        <div><dt class="font-semibold text-slate-500">Tempat, tanggal lahir</dt><dd class="mt-1">{{ $application->birth_place }}, {{ $application->birth_date?->format('d/m/Y') }}</dd></div>
        <div><dt class="font-semibold text-slate-500">Nomor HP</dt><dd class="mt-1">{{ $application->phone }}</dd></div>
        <div><dt class="font-semibold text-slate-500">Status pendidikan</dt><dd class="mt-1">{{ $application->applicantTypeLabel() }}</dd></div>
        @if (filled($application->other_college))
            <div><dt class="font-semibold text-slate-500">Perguruan tinggi</dt><dd class="mt-1">{{ $application->other_college }}</dd></div>
        @endif
    </dl>
    @if (filled($application->rejection_reason))
        <div class="rounded-xl bg-red-50 p-4"><p class="font-semibold text-red-800">Alasan penolakan</p><p class="mt-1 text-red-700">{{ $application->rejection_reason }}</p></div>
    @endif
</div>

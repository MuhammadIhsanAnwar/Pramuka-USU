<div class="space-y-5 p-1 text-sm text-slate-700">
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#FAF7F2] px-4 py-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-[#8A715F]">Calon anggota</p>
            <h3 class="mt-1 text-lg font-bold text-[#3E271A]">{{ $application->name }}</h3>
        </div>
        <span @class([
            'rounded-full px-3 py-1 text-xs font-bold',
            'bg-amber-100 text-amber-800' => $application->status === \App\Models\MembershipApplication::STATUS_PENDING,
            'bg-emerald-100 text-emerald-800' => $application->status === \App\Models\MembershipApplication::STATUS_APPROVED,
            'bg-red-100 text-red-800' => $application->status === \App\Models\MembershipApplication::STATUS_REJECTED,
        ])>{{ $application->status === 'pending' ? 'Menunggu' : ($application->status === 'approved' ? 'Disetujui' : 'Ditolak') }}</span>
    </div>

    <dl class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-200 p-3"><dt class="text-xs font-semibold text-slate-500">Email</dt><dd class="mt-1 break-all font-medium text-slate-900">{{ $application->email }}</dd></div>
        <div class="rounded-xl border border-slate-200 p-3"><dt class="text-xs font-semibold text-slate-500">Nomor HP</dt><dd class="mt-1 font-medium text-slate-900">{{ $application->phone }}</dd></div>
        <div class="rounded-xl border border-slate-200 p-3"><dt class="text-xs font-semibold text-slate-500">Tempat lahir</dt><dd class="mt-1 font-medium text-slate-900">{{ $application->birth_place }}</dd></div>
        <div class="rounded-xl border border-slate-200 p-3"><dt class="text-xs font-semibold text-slate-500">Tanggal lahir</dt><dd class="mt-1 font-medium text-slate-900">{{ $application->birth_date?->format('d F Y') }}</dd></div>
        <div class="rounded-xl border border-slate-200 p-3"><dt class="text-xs font-semibold text-slate-500">Status pendidikan</dt><dd class="mt-1 font-medium text-slate-900">{{ $application->applicantTypeLabel() }}</dd></div>
        @if (filled($application->other_college))
            <div class="rounded-xl border border-slate-200 p-3"><dt class="text-xs font-semibold text-slate-500">Perguruan tinggi</dt><dd class="mt-1 font-medium text-slate-900">{{ $application->other_college }}</dd></div>
        @endif
    </dl>
    @if (filled($application->rejection_reason))
        <div class="rounded-xl bg-red-50 p-4"><p class="font-semibold text-red-800">Alasan penolakan</p><p class="mt-1 text-red-700">{{ $application->rejection_reason }}</p></div>
    @endif
</div>

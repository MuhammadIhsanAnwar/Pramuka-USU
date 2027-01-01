<style>
    .membership-detail { color: #334155; font-size: 14px; }
    .membership-detail__summary { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:18px 20px; border:1px solid #eadfd5; border-radius:16px; background:#faf7f2; }
    .membership-detail__eyebrow { margin:0; color:#8a715f; font-size:11px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; }
    .membership-detail__name { margin:5px 0 0; color:#3e271a; font-size:20px; font-weight:750; line-height:1.25; }
    .membership-detail__status { flex:none; padding:6px 12px; border-radius:999px; font-size:12px; font-weight:700; }
    .membership-detail__status--pending { background:#fef3c7; color:#92400e; }
    .membership-detail__status--approved { background:#dcfce7; color:#166534; }
    .membership-detail__status--rejected { background:#fee2e2; color:#991b1b; }
    .membership-detail__grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; margin:16px 0 0; }
    .membership-detail__item { min-width:0; padding:13px 15px; border:1px solid #e2e8f0; border-radius:13px; background:#fff; }
    .membership-detail__item dt { margin:0; color:#64748b; font-size:11px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
    .membership-detail__item dd { margin:5px 0 0; color:#1e293b; font-size:14px; font-weight:600; overflow-wrap:anywhere; }
    .membership-detail__rejection { margin-top:14px; padding:14px 16px; border:1px solid #fecaca; border-radius:13px; background:#fef2f2; }
    .membership-detail__rejection strong { color:#991b1b; }
    .membership-detail__rejection p { margin:5px 0 0; color:#7f1d1d; white-space:pre-wrap; }
    @media (max-width:560px) { .membership-detail__grid { grid-template-columns:1fr; } .membership-detail__summary { align-items:flex-start; flex-direction:column; } }
</style>
<div class="membership-detail">
    <div class="membership-detail__summary">
        <div>
            <p class="membership-detail__eyebrow">Calon anggota</p>
            <h3 class="membership-detail__name">{{ $application->name }}</h3>
        </div>
        @php
            $statusLabel = match ($application->status) {
                \App\Models\MembershipApplication::STATUS_APPROVED => 'Disetujui',
                \App\Models\MembershipApplication::STATUS_REJECTED => 'Ditolak',
                default => 'Menunggu',
            };
        @endphp
        <span class="membership-detail__status membership-detail__status--{{ $application->status === 'approved' ? 'approved' : ($application->status === 'rejected' ? 'rejected' : 'pending') }}">{{ $statusLabel }}</span>
    </div>
    <dl class="membership-detail__grid">
        <div class="membership-detail__item"><dt>Email</dt><dd>{{ $application->email }}</dd></div>
        <div class="membership-detail__item"><dt>Nomor HP</dt><dd>{{ $application->phone }}</dd></div>
        <div class="membership-detail__item"><dt>Tempat lahir</dt><dd>{{ $application->birth_place }}</dd></div>
        <div class="membership-detail__item"><dt>Tanggal lahir</dt><dd>{{ $application->birth_date?->format('d F Y') }}</dd></div>
        <div class="membership-detail__item"><dt>Status pendidikan</dt><dd>{{ $application->applicantTypeLabel() }}</dd></div>
        @if (filled($application->other_college))
            <div class="membership-detail__item"><dt>Perguruan tinggi</dt><dd>{{ $application->other_college }}</dd></div>
        @endif
    </dl>
    @if (filled($application->rejection_reason))
        <div class="membership-detail__rejection"><strong>Alasan penolakan</strong><p>{{ $application->rejection_reason }}</p></div>
    @endif
</div>

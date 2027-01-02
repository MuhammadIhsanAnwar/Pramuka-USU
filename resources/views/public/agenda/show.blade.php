@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <article class="surface-card overflow-hidden">
            <div class="p-8 sm:p-10">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">{{ $agenda->status }}</div>
                <h1 class="mt-4 text-4xl font-extrabold text-slate-900">{{ $agenda->name }}</h1>
                <div class="mt-4 grid gap-4 md:grid-cols-3 text-sm text-slate-600">
                    <div>
                        <div class="font-semibold text-slate-900">Lokasi</div>
                        <div>{{ $agenda->location }}</div>
                    </div>
                    <div>
                        <div class="font-semibold text-slate-900">Waktu</div>
                        <div>{{ $agenda->starts_at?->format('d M Y, H:i') }}{!! $agenda->ends_at ? ' &ndash; '.$agenda->ends_at->format('d M Y, H:i') : '' !!}</div>
                    </div>
                    <div>
                        <div class="font-semibold text-slate-900">Pembuat</div>
                        <div>{{ $agenda->creator?->name ?? 'Admin' }}</div>
                    </div>
                </div>

                @php
                    $description = html_entity_decode((string) $agenda->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $description = preg_replace('/<\/p\s*>/i', "\n\n", $description) ?? $description;
                    $description = strip_tags($description);
                    $description = trim(preg_replace('/\n{3,}/', "\n\n", $description) ?? $description);
                @endphp
                @if (filled($description))
                    <div class="mt-8 text-base leading-7 text-slate-700">
                        {!! nl2br(e($description)) !!}
                    </div>
                @endif

                @php($presensi = $agenda->presensiSessions->first())
                @if ($presensi && (! auth()->check() || auth()->user()?->hasRole('User')))
                    @php($attendancePanelUrl = route('filament.user.pages.presensi', ['tableAction' => 'lakukan_presensi', 'tableActionRecord' => $presensi->event_agenda_id]))
                    <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                        <h2 class="text-lg font-bold text-slate-900">Presensi kegiatan</h2>
                        <p class="mt-1 text-sm text-slate-600">Presensi dibuka {{ $presensi->starts_at?->format('d M Y, H:i') }} sampai {{ $presensi->ends_at?->format('d M Y, H:i') }}.</p>
                        @if ($presensi->isActive())
                            <a class="mt-4 inline-flex items-center rounded-full bg-[#5D4037] px-5 py-3 text-sm font-semibold text-white hover:bg-[#3E271A]" href="{{ route('login.with_intended', ['intended' => $attendancePanelUrl]) }}">Presensi sekarang</a>
                        @else
                            <span class="mt-4 inline-flex rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-600">Presensi belum dibuka atau sudah ditutup</span>
                        @endif
                    </div>
                @endif
            </div>
        </article>
    </section>
@endsection

@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
    <div class="surface-card overflow-hidden p-8 sm:p-10">
        <div class="grid gap-8 lg:grid-cols-[minmax(320px,1fr)_280px] lg:items-start">
            <div>
                <span class="section-kicker">Tentang Kami</span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pramuka USU</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">Organisasi pembinaan karakter, kepemimpinan, dan pengabdian yang membentuk mahasiswa Universitas Sumatera Utara menjadi pribadi yang berintegritas, berjiwa kepemimpinan, serta berkontribusi nyata melalui kegiatan kepramukaan yang inspiratif, inklusif, dan berdampak.</p>

                @php
                    $visionLines = array_values(array_filter(array_map(fn ($line) => trim((string) $line), preg_split('/\R/', trim((string) $aboutVision)))));
                    $missionLines = array_values(array_filter(array_map(function ($line): string {
                        $line = trim((string) $line);
                        $line = preg_replace('/^\s*\d+\.\s*/', '', $line) ?? $line;

                        return trim($line);
                    }, preg_split('/\R/', trim((string) $aboutMission))), fn ($line) => $line !== ''));
                @endphp

                <div class="mt-8 rounded-4xl bg-[#F5F5DC] p-6 shadow-sm">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-[#5D4037]">Anggota</div>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Pembina 08-137</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['pembina_08_137']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Pembina 08-138</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['pembina_08_138']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Anggota Racana Soetan Koemala Pontas</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['anggota_racana_soetan']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Anggota Racana Rasuna Said</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['anggota_racana_rasuna']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Anggota Ambalan Soetan Koemala Pontas</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['anggota_ambalan_soetan']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Anggota Ambalan Rasuna Said</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['anggota_ambalan_rasuna']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Tamu</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['tamu']) }}</div>
                        </div>
                        <div class="rounded-3xl bg-white p-4 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Purna</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['purna']) }}</div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl bg-[#F5F5DC] p-6 shadow-sm">
                        <div class="text-sm font-semibold uppercase text-[#5D4037]">Visi</div>
                        <div class="mt-3 text-sm leading-6 text-slate-700">
                            @foreach ($visionLines as $line)
                                <div>{{ $line }}</div>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-3xl bg-[#F5F5DC] p-6 shadow-sm">
                        <div class="text-sm font-semibold uppercase text-[#5D4037]">Misi</div>
                        <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm leading-6 text-slate-700">
                            @foreach ($missionLines as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>

            <aside class="rounded-4xl bg-[#5D4037] p-8 text-white shadow-xl">
                <div class="text-sm font-semibold uppercase tracking-[0.24em] text-[#F7E4A7]">SIPRAUSU</div>
                <h2 class="mt-6 text-2xl font-bold">Sistem Informasi Pramuka USU</h2>
                <p class="mt-4 text-sm leading-6 text-[#F4E5C0]">Portal resmi untuk berita, agenda, galeri, dan profil organisasi Pramuka USU yang dikelola secara digital oleh tim admin.</p>
                <div class="mt-8 space-y-4 text-sm text-[#F4E5C0]">
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-white/10 text-sm font-bold text-[#5D4037]">1</span>
                        <span>Transparansi data organisasi dan kegiatan.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-white/10 text-sm font-bold text-[#5D4037]">2</span>
                        <span>Pengelolaan konten admin sederhana dan rapi.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-white/10 text-sm font-bold text-[#5D4037]">3</span>
                        <span>Dukungan profil tim majelis, racana, dan ambalan.</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="section-kicker">Anggota</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Anggota Pramuka Universitas Sumatera Utara</h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Pilih kategori untuk melihat anggota. Data ditampilkan otomatis dari profil pengguna.</p>
        </div>
    </div>

    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Submenu kategori anggota">
        @foreach ($teamGroups as $category => $units)
            <a href="#unit-{{ $loop->index }}" class="rounded-full border border-[#5D4037]/15 bg-white px-4 py-2 text-sm font-semibold text-[#5D4037] transition hover:bg-[#F5F5DC] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
                {{ $category }}
            </a>
        @endforeach
    </nav>

    <div class="mt-8 space-y-8">
        @foreach ($teamGroups as $category => $units)
            <section id="unit-{{ $loop->index }}" class="scroll-mt-24 rounded-4xl border border-[#5D4037]/10 bg-white p-5 shadow-[0_24px_80px_rgba(93,64,55,0.08)] sm:p-6">
                <h3 class="text-2xl font-bold text-[#5D4037]">{{ $category }}</h3>

                @forelse ($units as $satuan => $members)
                    <div class="mt-7">
                        <h4 class="mb-4 border-b border-[#5D4037]/10 pb-3 text-lg font-semibold text-slate-800">{{ $satuan }}</h4>
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach ($members as $member)
                                <article class="overflow-hidden rounded-2xl border border-[#5D4037]/10 bg-[#FFFEF8] shadow-sm">
                                    <div class="h-36 overflow-hidden bg-[#F5F5DC] sm:h-40">
                                        <img src="{{ $member->avatar_url }}" alt="Foto {{ $member->name }}" class="h-full w-full object-cover object-top">
                                    </div>
                                    <div class="p-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#5D4037]">{{ $member->jabatan ?: 'Anggota' }}</p>
                                        <h5 class="mt-1 text-base font-bold text-slate-900">{{ $member->name }}</h5>
                                        <p class="mt-1 text-xs leading-5 text-slate-600">{{ filled($member->satuan) ? $member->satuan : 'Tamu' }}</p>
                                        <div class="mt-3 flex items-center gap-3 border-t border-[#5D4037]/10 pt-3">
                                            @if (filled($member->qr_code_url))
                                                <img src="{{ $member->qr_code_url }}" alt="QR profil {{ $member->name }}" class="h-14 w-14 rounded-lg border border-[#5D4037]/10 bg-white p-1">
                                                <span class="text-xs leading-5 text-slate-600">QR profil</span>
                                            @else
                                                <p class="text-xs text-slate-500">QR profil belum tersedia.</p>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="mt-5 rounded-2xl bg-[#F5F5DC] p-5 text-sm text-slate-700">Belum ada pengguna aktif pada satuan ini.</p>
                @endforelse
            </section>
        @endforeach
    </div>
</section>
@endsection

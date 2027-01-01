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
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Anggota Mabigus dan LPK</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['mabigus_lpk']) }}</div>
                        </div>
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
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Calon Anggota</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($memberStats['calon_anggota']) }}</div>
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
        </div>
    </div>

    <nav id="anggota" aria-label="Kategori anggota" class="mt-5 flex flex-wrap gap-2">
        @foreach ($teamGroups as $category => $units)
            <button
                type="button"
                data-team-category="{{ $category }}"
                aria-pressed="{{ $selectedTeamCategory === $category ? 'true' : 'false' }}"
                data-active-class="border-[#5D4037] bg-[#5D4037] text-white"
                data-inactive-class="border-[#5D4037]/20 bg-white text-[#5D4037] hover:bg-[#F5F5DC]"
                class="inline-flex min-h-9 items-center rounded-full border px-3 py-1.5 text-xs font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037] sm:text-sm {{ $selectedTeamCategory === $category ? 'border-[#5D4037] bg-[#5D4037] text-white' : 'border-[#5D4037]/20 bg-white text-[#5D4037] hover:bg-[#F5F5DC]' }}"
            >
                {{ $category }}
            </button>
        @endforeach
    </nav>

    <div class="mt-6">
        @foreach ($teamGroups as $category => $units)
            @php($isManualMabigus = $category === 'Majelis Pembimbing Gugus Depan dan LPK')
                <section data-team-panel="{{ $category }}" aria-labelledby="team-category-title-{{ $loop->index }}" @if ($selectedTeamCategory !== $category) hidden @endif class="overflow-hidden rounded-3xl border border-[#5D4037]/10 bg-white p-5 shadow-[0_24px_80px_rgba(93,64,55,0.08)] sm:p-6">
                    <h3 id="team-category-title-{{ $loop->index }}" class="mb-5 text-xl font-bold text-[#5D4037]">{{ $category }}</h3>

                    @forelse ($units as $satuan => $members)
                        <div @class(['mt-7 border-t border-[#5D4037]/10 pt-6' => ! $loop->first])>
                            <h4 class="mb-4 text-lg font-semibold text-slate-800">{{ $satuan }}</h4>
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5">
                                @foreach ($members as $member)
                                    @php($profilePhotoPath = $isManualMabigus ? $member->photo_path : $member->avatar_path)
                                    <article class="flex h-full w-full max-w-64 flex-col overflow-hidden rounded-2xl border border-[#5D4037]/10 bg-[#FFFEF8] shadow-sm">
                                        <div class="w-full overflow-hidden bg-[#F5F5DC]" style="aspect-ratio: 3 / 4;">
                                            @if (filled($profilePhotoPath))
                                                <img src="{{ $isManualMabigus ? asset('storage/'.$member->photo_path) : $member->avatar_url }}" alt="Foto {{ $member->name }}" loading="lazy" decoding="async" class="h-full w-full object-cover object-top" style="width: 100%; height: 100%; object-fit: cover; object-position: top;">
                                            @else
                                                <div role="img" aria-label="Foto profil {{ $member->name }} belum tersedia" class="flex h-full w-full items-center justify-center text-[#5D4037]/40">
                                                    <svg aria-hidden="true" class="h-20 w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <circle cx="12" cy="9" r="3" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.8 19a6.7 6.7 0 0 1 12.4 0" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex flex-1 flex-col p-4">
                                            <p class="min-h-8 text-xs font-semibold uppercase tracking-[0.12em] text-[#5D4037]">{{ $category === 'Calon Anggota' ? 'Calon Anggota' : ($member->jabatan ?: 'Anggota') }}</p>
                                            <h5 class="mt-1 min-h-24 text-base font-bold text-slate-900">{{ $member->name }}</h5>
                                            @if ($isManualMabigus)
                                                <p class="mt-1 min-h-5 text-xs leading-5 text-slate-600">NTA: {{ $member->nta }}</p>
                                                @if (filled($member->qr_code_url))
                                                    <div class="mt-auto flex items-center gap-3 border-t border-[#5D4037]/10 pt-3">
                                                        <img src="{{ $member->qr_code_url }}" alt="QR profil {{ $member->name }}" loading="lazy" decoding="async" class="h-16 w-16 shrink-0 rounded-lg border border-[#5D4037]/10 bg-white p-1" style="width: 4rem; height: 4rem; flex: 0 0 4rem;">
                                                        <div class="min-w-0">
                                                            <span class="block text-xs leading-5 text-slate-600">QR profil</span>
                                                            <a href="{{ route('mabigus.show', ['uuid' => $member->uuid]) }}" class="mt-1 inline-flex min-h-8 items-center rounded-lg bg-[#5D4037] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#3E271A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">Buka Profil</a>
                                                        </div>
                                                    </div>
                                                @endif
                                            @else
                                                @if (in_array($category, ['Gugus Depan', 'Ambalan', 'Racana'], true))
                                                    <p class="mt-1 min-h-5 text-xs leading-5 text-slate-600">NTA: {{ filled($member->nta) ? $member->nta : 'Belum tersedia' }}</p>
                                                @else
                                                    <p class="mt-1 min-h-5 text-xs leading-5 text-slate-600">{{ $category === 'Calon Anggota' ? 'Calon Anggota' : (filled($member->satuan) ? $member->satuan : 'Tamu') }}</p>
                                                @endif
                                                <div class="mt-auto flex items-center gap-3 border-t border-[#5D4037]/10 pt-3">
                                                    @if (filled($member->qr_code_url))
                                                        <img src="{{ $member->qr_code_url }}" alt="QR profil {{ $member->name }}" loading="lazy" decoding="async" class="h-24 w-24 shrink-0 rounded-lg border border-[#5D4037]/10 bg-white p-1" style="width: 6rem; height: 6rem; flex: 0 0 6rem;">
                                                        <div class="min-w-0">
                                                            <span class="block text-xs leading-5 text-slate-600">QR profil</span>
                                                            <a href="{{ route('member.show', ['uuid' => $member->uuid]) }}" class="mt-1 inline-flex min-h-8 items-center rounded-lg bg-[#5D4037] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#3E271A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">Buka Profil</a>
                                                        </div>
                                                    @else
                                                        <p class="text-xs text-slate-500">QR profil belum tersedia.</p>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="rounded-2xl bg-[#F5F5DC] p-5 text-sm text-slate-700">Belum ada data anggota untuk bagian ini.</p>
                    @endforelse
                </section>
        @endforeach
    </div>
</section>

<script>
    (() => {
        const navigation = document.querySelector('#anggota');

        if (! navigation) {
            return;
        }

        const links = Array.from(navigation.querySelectorAll('[data-team-category]'));
        const panels = Array.from(document.querySelectorAll('[data-team-panel]'));
        let currentCategory = null;

        const activateCategory = (category, updateHistory = true) => {
            const activeLink = links.find((link) => link.dataset.teamCategory === category) ?? links[0];

            if (! activeLink) {
                return;
            }

            const activeCategory = activeLink.dataset.teamCategory;
            const categoryChanged = activeCategory !== currentCategory;

            panels.forEach((panel) => {
                panel.hidden = panel.dataset.teamPanel !== activeCategory;
            });

            links.forEach((link) => {
                const isActive = link === activeLink;

                link.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                link.classList.remove(...(isActive ? link.dataset.inactiveClass : link.dataset.activeClass).split(' '));
                link.classList.add(...(isActive ? link.dataset.activeClass : link.dataset.inactiveClass).split(' '));
            });

            currentCategory = activeCategory;

            if (updateHistory && categoryChanged) {
                const url = new URL(window.location.href);
                url.searchParams.set('kategori', activeCategory);
                url.hash = 'anggota';
                window.history.pushState({ category: activeCategory }, '', url);
            }
        };

        const initialCategory = new URL(window.location.href).searchParams.get('kategori') ?? links[0]?.dataset.teamCategory;
        activateCategory(initialCategory, false);
        const currentState = window.history.state;
        window.history.replaceState({
            ...(currentState && typeof currentState === 'object' ? currentState : {}),
            category: currentCategory,
        }, '', window.location.href);

        navigation.addEventListener('click', (event) => {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const link = event.target.closest('[data-team-category]');

            if (! link || ! navigation.contains(link)) {
                return;
            }

            event.preventDefault();
            activateCategory(link.dataset.teamCategory);
        });

        window.addEventListener('popstate', (event) => {
            const category = event.state?.category
                ?? new URL(window.location.href).searchParams.get('kategori')
                ?? links[0]?.dataset.teamCategory;
            activateCategory(category, false);
        });
    })();
</script>
@endsection

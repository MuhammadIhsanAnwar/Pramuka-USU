@extends('layouts.public')

@section('content')
<section class="w-full bg-top relative overflow-hidden" style="min-height: 420px; {{ $backgroundImage ? "background-image: url('{$backgroundImage}');" : '' }} background-size: cover; background-position: top center; background-repeat: no-repeat;">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/20 via-slate-950/10 to-slate-950/20"></div>
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24 relative z-10">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
            <div>
                <h1 class="mt-4 inline-block bg-[#5D4037] px-3 py-1 rounded-md font-semibold text-white text-sm sm:text-base">Selamat datang di laman resmi</h1>
                <div class="mt-6 max-w-3xl flex flex-col items-start gap-1">
                    <div class="bg-[#5D4037] px-4 py-2 rounded-md text-white font-extrabold text-2xl sm:text-3xl">Pramuka</div>
                    <div class="bg-[#5D4037] px-4 py-3 rounded-md text-white font-extrabold text-2xl sm:text-3xl">Universitas Sumatera Utara</div>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('news.index') }}" class="btn-primary">Lihat Berita</a>
                    <a href="{{ route('about') }}" class="btn-secondary">Tentang Kami</a>
                </div>
            </div>
            <div class="flex flex-col items-center justify-end gap-5">
                @if ($videoIntro)
                    <div class="w-full max-w-md overflow-hidden rounded-4xl bg-white/10 shadow-[0_30px_60px_-20px_rgba(15,23,42,0.65)] ring-1 ring-white/10 backdrop-blur-xl aspect-video">
                        <video src="{{ $videoIntro }}" autoplay muted loop playsinline class="h-full w-full rounded-4xl block object-cover"></video>
                    </div>
                @endif
                @if (! empty($brandLogos))
                    <div class="mx-auto w-max overflow-hidden rounded-full bg-white px-4 py-3 shadow-[0_20px_45px_-20px_rgba(15,23,42,0.25)] ring-1 ring-slate-300/80 backdrop-blur-sm">
                        <div class="flex items-center justify-center gap-1.5 whitespace-nowrap">
                            @foreach ($brandLogos as $logo)
                                <img src="{{ $logo }}" alt="Logo" class="h-8 w-auto flex-none object-contain">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-5 rounded-3xl border border-[#eadfd5] bg-gradient-to-br from-[#fffdf9] to-[#f5ede4] p-6 shadow-lg sm:flex-row sm:items-center sm:justify-between sm:p-9">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#8b6b57]">Mari bertumbuh bersama</span>
            <h2 class="mt-2 text-2xl font-extrabold text-[#3E271A]">Ingin Bergabung dengan Pramuka USU?</h2>
            <p class="mt-2 text-sm text-slate-600">Ayo lakukan pendaftaran sebagai calon anggota Pramuka USU.</p>
        </div>
        <a href="{{ route('registration.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-[#3E271A] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#2B1B10]">Ayo lakukan pendaftaran</a>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <span class="section-kicker">Berita Terbaru</span>
        </div>
        <a href="{{ route('news.index') }}" class="hidden text-sm font-semibold text-[#5D4037] md:inline-flex">Lihat semua</a>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @forelse ($latestNews as $post)
        <article class="surface-card overflow-hidden">
            <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" loading="lazy" decoding="async" class="h-56 w-full object-cover">
            <div class="p-6">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">{{ $post->category?->name ?? 'Berita' }}</div>
                <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $post->title }}</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $post->excerpt }}</p>
                <a href="{{ route('news.show', $post->slug) }}" class="mt-5 inline-flex text-sm font-semibold text-[#5D4037]">Baca selengkapnya</a>
            </div>
        </article>
        @empty
        <div class="surface-card p-6 text-sm text-slate-600">Belum ada berita yang dipublikasikan.</div>
        @endforelse
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <span class="section-kicker">Agenda Mendatang</span>
        </div>
        <a href="{{ route('agenda.index') }}" class="hidden text-sm font-semibold text-[#5D4037] md:inline-flex">Lihat semua agenda</a>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @forelse ($upcomingAgendas as $agenda)
        <article class="surface-card overflow-hidden">
            <div class="p-6">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">{{ $agenda->status }}</div>
                <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $agenda->name }}</h3>
                <p class="mt-3 text-sm text-slate-600">{{ $agenda->location }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ $agenda->starts_at?->format('d M Y, H:i') }}</p>
                @if (filled($agenda->organizer))
                <p class="mt-2 text-sm text-slate-500">Penyelenggara: {{ $agenda->organizer }}</p>
                @endif
                <a href="{{ route('agenda.show', $agenda) }}" class="mt-5 inline-flex text-sm font-semibold text-[#5D4037]">Lihat detail</a>
            </div>
        </article>
        @empty
        <div class="surface-card p-6 text-sm text-slate-600">Belum ada agenda mendatang.</div>
        @endforelse
    </div>
</section>

<section class="bg-[#5D4037]">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <span class="section-kicker text-[#C9A227]">SDGS</span>
                <h2 class="mt-2 text-3xl font-bold text-white">Peran Pramuka USU Berdampak</h2>
            </div>

            <div class="w-full max-w-4xl overflow-hidden rounded-4xl bg-[#8B5A2B]/95 p-2 shadow-lg shadow-slate-950/20">
                <div class="sdgs-slider flex items-center gap-2">
                    @foreach (range(1, 17) as $goal)
                    <div class="shrink-0">
                        <img src="{{ asset(sprintf('storage/sdgs/E-WEB-Goal-%02d.png', $goal)) }}" alt="SDG {{ $goal }}" loading="lazy" decoding="async" class="h-16 w-16 rounded-2xl bg-white/10 p-1 shadow-sm" />
                    </div>
                    @endforeach
                    @foreach (range(1, 17) as $goal)
                    <div class="shrink-0">
                        <img src="{{ asset(sprintf('storage/sdgs/E-WEB-Goal-%02d.png', $goal)) }}" alt="SDG {{ $goal }}" loading="lazy" decoding="async" class="h-16 w-16 rounded-2xl bg-white/10 p-1 shadow-sm" />
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <style>
        .sdgs-slider {
            min-width: 200%;
            animation: sdgs-scroll 36s linear infinite;
        }

        @keyframes sdgs-scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }
    </style>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div>
        <span class="section-kicker">Galeri</span>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($galleryItems as $item)
        <figure class="surface-card overflow-hidden">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async" class="h-56 w-full object-cover">
            <figcaption class="p-4 text-sm font-medium text-slate-700">{{ $item->title }}</figcaption>
        </figure>
        @empty
        <div class="surface-card p-6 text-sm text-slate-600">Belum ada foto galeri.</div>
        @endforelse
    </div>
</section>

<section class="overflow-hidden bg-[#5D4037]">
    <div class="grid gap-10 px-4 py-16 sm:px-6 lg:mx-auto lg:grid-cols-2 lg:max-w-7xl lg:items-center">

        {{-- Text --}}
        <div class="flex items-center">
            <div class="mx-auto w-full max-w-xl px-0 lg:px-12">

                <span class="section-kicker">Kutipan</span>

                <h2 class="mt-6 max-w-3xl text-3xl font-semibold leading-tight text-white lg:text-4xl">
                    “{{ $quoteText }}”
                </h2>

                <p class="quote-attribution mt-4">
                    <span class="text-[#C9A227]">—</span>
                    <span class="quote-name">
                        {{ $quoteAuthor }}
                    </span>
                </p>

                <div class="mt-8 h-1 w-24 rounded-full bg-[#C9A227]"></div>

            </div>
        </div>

        {{-- Image --}}
        <div class="flex items-end justify-end">
            <img
                src="{{ asset('storage/kutipan/Baden Powell.png') }}"
                alt="{{ $quoteAuthor }}"
                loading="lazy"
                decoding="async"
                class="quote-portrait" />
        </div>
    </div>
</section>

@endsection

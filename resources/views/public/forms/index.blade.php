@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="max-w-3xl">
            <span class="section-kicker">Formulir Online</span>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Forms Pramuka USU</h1>
            <p class="mt-4 text-base leading-7 text-slate-600">Daftar formulir yang sedang dibuka untuk anggota dan masyarakat.</p>
        </div>

        @if ($googleForms->isEmpty())
            <div class="mt-8 rounded-3xl border border-[#5D4037]/10 bg-white p-8 text-center shadow-sm sm:p-12">
                <h2 class="text-lg font-bold text-[#5D4037]">Belum ada formulir yang tersedia saat ini.</h2>
                <p class="mt-2 text-sm text-slate-600">Silakan periksa kembali nanti untuk melihat formulir yang sedang dibuka.</p>
            </div>
        @else
            <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($googleForms as $googleForm)
                    <article class="flex h-full flex-col rounded-3xl border border-[#5D4037]/10 bg-white p-6 shadow-[0_18px_50px_rgba(93,64,55,0.08)]">
                        <h2 class="text-xl font-bold text-[#5D4037]">{{ $googleForm->name }}</h2>

                        @if (filled($googleForm->description))
                            <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">{{ $googleForm->description }}</p>
                        @else
                            <div class="flex-1"></div>
                        @endif

                        <div class="mt-5 rounded-2xl bg-[#F5F5DC]/50 px-4 py-3 text-sm text-slate-700">
                            <p class="font-semibold text-[#5D4037]">Periode pendaftaran</p>
                            <p class="mt-1">{{ $googleForm->starts_at->locale('id')->translatedFormat('d F Y, H:i') }} – {{ $googleForm->ends_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
                        </div>

                        <a href="{{ $googleForm->google_forms_url }}" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-full bg-[#3E271A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
                            Buka Forms
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection

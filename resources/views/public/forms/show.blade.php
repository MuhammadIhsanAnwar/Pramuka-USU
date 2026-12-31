@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="max-w-3xl">
                <span class="section-kicker">Formulir Online</span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $googleForm->name }}</h1>
                @if (filled($googleForm->description))
                    <p class="mt-4 text-base leading-7 text-slate-600">{{ $googleForm->description }}</p>
                @endif
                <p class="mt-4 text-sm text-slate-600">
                    Waktu Forms:
                    {{ $googleForm->starts_at->locale('id')->translatedFormat('d F Y, H:i') }}
                    –
                    {{ $googleForm->ends_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <a href="{{ route('forms.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-[#5D4037]/20 bg-white px-5 py-3 text-sm font-semibold text-[#5D4037] transition hover:bg-[#F5F5DC]/50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
                Kembali ke Forms
            </a>
        </div>

        <div class="mt-8 rounded-3xl border border-[#5D4037]/10 bg-[#F5F5DC]/50 p-5 sm:p-6 md:hidden">
            <p class="text-sm leading-6 text-slate-700">Buka formulir langsung di Google Forms untuk mengisinya melalui ponsel.</p>
            <a
                href="{{ $googleForm->google_forms_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-full bg-[#3E271A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037] sm:w-auto"
            >Buka Form di Google Forms</a>
        </div>

        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-[#5D4037]/10 bg-white shadow-[0_18px_50px_rgba(93,64,55,0.08)] md:block">
            <iframe
                src="{{ $embeddedUrl }}"
                title="Google Forms: {{ $googleForm->name }}"
                class="h-[80vh] min-h-[600px] w-full border-0"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
            ></iframe>
        </div>

        <p class="mt-4 text-center text-sm text-slate-600 md:text-right">
            Jika formulir tidak tampil, <a href="{{ $googleForm->google_forms_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#5D4037] underline underline-offset-2">buka langsung di Google Forms</a>.
        </p>
    </section>
@endsection

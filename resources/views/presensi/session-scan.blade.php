@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <article class="surface-card overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-6">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Presensi Sesi</div>
                <h1 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $session->name }}</h1>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    <div class="font-semibold">Perbaiki kesalahan berikut:</div>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($alreadyRecorded)
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-800">
                    <p class="font-semibold">Presensi untuk sesi ini sudah tercatat.</p>
                    <p class="mt-2">Status: {{ ucfirst($alreadyRecorded->status) }}</p>
                    <p class="mt-1">Waktu presensi: {{ $alreadyRecorded->scanned_at?->format('d M Y, H:i:s') ?? '-' }}</p>
                    @if ($alreadyRecorded->photo_url)
                        <a href="{{ $alreadyRecorded->photo_url }}" target="_blank" rel="noopener" class="mt-4 inline-flex">
                            <img src="{{ $alreadyRecorded->photo_url }}" alt="Bukti presensi {{ $session->name }}" loading="lazy" class="h-32 w-24 rounded-xl border border-emerald-200 object-cover">
                        </a>
                    @endif
                </div>
            @else
            <form action="{{ $signedSubmitUrl }}" method="POST" enctype="multipart/form-data" class="space-y-6" data-qr-presensi-form>
                @csrf

                @include('presensi.partials.camera-capture')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="latitude">Latitude</label>
                        <input id="latitude" name="latitude" type="text" value="{{ old('latitude') }}" readonly required class="block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-700 shadow-sm" />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="longitude">Longitude</label>
                        <input id="longitude" name="longitude" type="text" value="{{ old('longitude') }}" readonly required class="block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-700 shadow-sm" />
                    </div>
                </div>

                @include('presensi.partials.location-map', [
                    'mapId' => 'presensi-session-location-map',
                    'latitudeInputId' => 'latitude',
                    'longitudeInputId' => 'longitude',
                    'buttonId' => 'getLocation',
                    'statusId' => 'presensi-session-location-status',
                    'submitButtonId' => 'presensi-session-submit',
                    'targetLatitude' => $session->latitude,
                    'targetLongitude' => $session->longitude,
                    'radiusMeters' => $session->radius ?? 500,
                ])

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                    <div class="font-semibold text-slate-900">Lokasi Presensi</div>
                    <p class="mt-2">Radius presensi: {{ $session->radius ?? 500 }} meter</p>
                    <p class="mt-1">Koordinat target: {{ $session->latitude }}, {{ $session->longitude }}</p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <button id="presensi-session-submit" type="submit" data-presensi-submit disabled class="inline-flex items-center justify-center rounded-2xl bg-[#3e271a] px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#2b1b10] disabled:cursor-not-allowed disabled:opacity-50">Kirim Presensi</button>
                </div>
            </form>
            @endif
        </article>
    </section>
@endsection

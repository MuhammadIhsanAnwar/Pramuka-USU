@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="section-kicker">Agenda</span>
                <h1 class="mt-5 text-4xl font-extrabold text-slate-900">Agenda Kegiatan</h1>
            </div>
            <form method="GET" action="{{ route('agenda.index') }}" class="agenda-filter-panel">
                @php
                    $defaultTypes = ['internal', 'eksternal'];
                    $types = array_values(array_unique(array_merge($defaultTypes, $availableTypes ?? [])));
                    $sel = strtolower((string) ($selectedType ?? ''));
                    $selectedTypeLabel = 'Semua jenis';
                    foreach ($types as $type) {
                        if (strtolower(trim((string) $type)) === $sel) {
                            $selectedTypeLabel = $sel === 'internal'
                                ? 'Internal'
                                : ($sel === 'eksternal' ? 'Eksternal' : Str::title(str_replace(['_', '-'], ' ', $type)));
                            break;
                        }
                    }
                    $selectedYearLabel = filled($selectedYear) ? (string) $selectedYear : 'Semua tahun';
                @endphp

                <div class="agenda-filter-field">
                    <span>Jenis kegiatan</span>
                    <details class="agenda-filter-dropdown">
                        <summary class="agenda-filter-trigger">
                            <span>{{ $selectedTypeLabel }}</span>
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" /></svg>
                        </summary>
                        <nav class="agenda-filter-menu" aria-label="Jenis kegiatan">
                            <a class="agenda-filter-option {{ $sel === '' ? 'is-selected' : '' }}" @if ($sel === '') aria-current="page" @endif href="{{ route('agenda.index', ['tahun' => filled($selectedYear) ? $selectedYear : null]) }}">Semua jenis</a>
                            @foreach ($types as $type)
                                @php
                                    $typeValue = strtolower(trim((string) $type));
                                    $typeLabel = $typeValue === 'internal'
                                        ? 'Internal'
                                        : ($typeValue === 'eksternal' ? 'Eksternal' : Str::title(str_replace(['_', '-'], ' ', $type)));
                                @endphp
                                <a class="agenda-filter-option {{ $sel === $typeValue ? 'is-selected' : '' }}" @if ($sel === $typeValue) aria-current="page" @endif href="{{ route('agenda.index', ['jenis' => $typeValue, 'tahun' => filled($selectedYear) ? $selectedYear : null]) }}">{{ $typeLabel }}</a>
                            @endforeach
                        </nav>
                    </details>
                </div>

                <div class="agenda-filter-field">
                    <span>Tahun</span>
                    <details class="agenda-filter-dropdown">
                        <summary class="agenda-filter-trigger">
                            <span>{{ $selectedYearLabel }}</span>
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" /></svg>
                        </summary>
                        <nav class="agenda-filter-menu" aria-label="Tahun">
                            <a class="agenda-filter-option {{ filled($selectedYear) ? '' : 'is-selected' }}" @if (! filled($selectedYear)) aria-current="page" @endif href="{{ route('agenda.index', ['jenis' => filled($selectedType) ? $selectedType : null]) }}">Semua tahun</a>
                            @foreach ($availableYears as $year)
                                <a class="agenda-filter-option {{ (string) $year === (string) $selectedYear ? 'is-selected' : '' }}" @if ((string) $year === (string) $selectedYear) aria-current="page" @endif href="{{ route('agenda.index', ['jenis' => filled($selectedType) ? $selectedType : null, 'tahun' => $year]) }}">{{ $year }}</a>
                            @endforeach
                        </nav>
                    </details>
                </div>
            </form>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($agendas as $agenda)
                <article class="surface-card overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <h2 class="mt-3 text-xl font-bold text-slate-900"><a class="hover:text-[#5D4037] hover:underline" href="{{ route('agenda.show', $agenda) }}">{{ $agenda->name }}</a></h2>
                                @if (filled($agenda->type))
                                    <span class="inline-flex items-center rounded-full bg-[#F1F5F9] px-3 py-1 text-xs font-semibold text-slate-700">{{ Str::title($agenda->type) }}</span>
                                @endif
                            </div>
                            <p class="mt-3 text-sm text-slate-600">{{ $agenda->location }}</p>
                            <p class="mt-2 text-sm text-slate-500">{{ $agenda->starts_at?->format('d M Y, H:i') }}</p>
                            @if (filled($agenda->organizer))
                                <p class="mt-2 text-sm text-slate-500">Penyelenggara: {{ $agenda->organizer }}</p>
                            @endif
                            <a class="mt-5 inline-flex items-center rounded-full bg-[#5D4037] px-4 py-2 text-sm font-semibold text-white hover:bg-[#3E271A]" href="{{ route('agenda.show', $agenda) }}">Detail agenda</a>
                        </div>
                </article>
            @empty
                <div class="surface-card p-6 text-sm text-slate-600">Tidak ada agenda untuk tahun yang dipilih.</div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $agendas->links() }}
        </div>
    </section>
@endsection

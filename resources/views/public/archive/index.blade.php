@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <span class="inline-flex rounded-full bg-[#F5F5DC] px-3 py-1 text-sm font-semibold text-[#5D4037]">Dokumen</span>
            <h1 class="mt-4 text-3xl font-bold text-slate-900">Arsip Pramuka USU</h1>

            @if ($folders->isEmpty() && $unfiledLinks->isEmpty())
                <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <p class="text-base font-medium text-slate-700">Belum ada arsip yang tersedia.</p>
                </div>
            @else
                @foreach ($folders as $folder)
                    <details class="group mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white transition open:border-[#5D4037]/30 open:shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 marker:content-none hover:bg-[#fbf8f2] [&::-webkit-details-marker]:hidden sm:px-6">
                            <span class="min-w-0">
                                <span class="block truncate text-lg font-bold text-slate-900">{{ $folder->name }}</span>
                                <span class="mt-1 block text-sm text-slate-500">
                                    {{ count($folder->files ?? []) }} berkas
                                    @if ($folder->links->isNotEmpty())
                                        · {{ $folder->links->count() }} tautan
                                    @endif
                                </span>
                            </span>
                            <svg class="h-5 w-5 shrink-0 text-[#5D4037] transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>

                        <div class="border-t border-slate-100 px-5 pb-5 pt-4 sm:px-6">
                            @if (filled($folder->description))
                                <p class="mb-4 text-sm leading-6 text-slate-600">{{ $folder->description }}</p>
                            @endif

                            @if (filled($folder->files))
                                <ul class="divide-y divide-slate-100 rounded-xl border border-slate-100 px-3">
                                    @foreach ($folder->files as $fileIndex => $file)
                                        <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                                            <span class="min-w-0 flex-1 break-all text-sm text-slate-700">{{ $folder->file_names[$file] ?? basename($file) }}</span>
                                            <a href="{{ route('archive.download', [$folder, $fileIndex]) }}" download class="inline-flex min-h-9 shrink-0 items-center rounded-lg bg-[#5D4037] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#3E271A]">
                                                Unduh
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($folder->links->isNotEmpty())
                                <div class="{{ filled($folder->files) ? 'mt-4 border-t border-slate-100 pt-4' : '' }}">
                                    <h3 class="text-sm font-semibold text-slate-800">Tautan Arsip</h3>
                                    <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                                        @foreach ($folder->links as $link)
                                            <li>@include('public.archive.partials.link-card', ['link' => $link])</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </details>
                @endforeach

                @if ($unfiledLinks->isNotEmpty())
                    <section class="mt-8 rounded-2xl border border-slate-200 p-6">
                        <h2 class="text-xl font-bold text-slate-900">Tautan Arsip</h2>
                        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($unfiledLinks as $link)
                                <li>@include('public.archive.partials.link-card', ['link' => $link])</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endif
        </div>
    </section>
@endsection

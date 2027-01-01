<article class="flex h-full items-start gap-3 rounded-xl border border-slate-200 bg-gradient-to-br from-white to-[#fbf8f2] p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-[#b98a68] hover:shadow-md">
    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#efe7dc] text-[#5D4037]" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none">
            <path d="M10.5 13.5a4.25 4.25 0 0 0 6.01 0l2.24-2.24a4.25 4.25 0 0 0-6.01-6.01l-1.29 1.29M13.5 10.5a4.25 4.25 0 0 0-6.01 0l-2.24 2.24a4.25 4.25 0 0 0 6.01 6.01l1.29-1.29" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </span>

    <div class="min-w-0 flex-1">
        <h4 class="line-clamp-2 text-sm font-bold leading-5 text-slate-900">{{ $link->title }}</h4>
        @if (filled($link->description))
            <p class="mt-1 line-clamp-3 text-sm leading-5 text-slate-600">{{ $link->description }}</p>
        @endif
        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex min-h-9 items-center gap-2 rounded-lg bg-[#5D4037] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#3E271A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
            Buka tautan
            <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" aria-hidden="true">
                <path d="M7 4h9v9M16 4 8 12M15 11v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
    </div>
</article>

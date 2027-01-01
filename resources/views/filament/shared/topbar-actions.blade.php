<div class="filament-panel-topbar-actions" style="display:inline-flex !important; flex:0 0 auto !important; align-items:center !important; gap:0.25rem !important; position:relative !important; z-index:30 !important; visibility:visible !important; opacity:1 !important;">
    @if ($panelSearchScope === 'user')
        @include('components.notification-bell')
    @endif

    <button type="button" data-panel-search-open aria-label="Buka pencarian" aria-haspopup="dialog"
        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-600 transition hover:bg-[#F5F5DC] hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]"
        style="display:inline-flex !important; width:2.25rem !important; height:2.25rem !important; flex:0 0 2.25rem !important; align-items:center !important; justify-content:center !important; padding:0 !important; border:0 !important; color:#3E271A !important; background:transparent !important; visibility:visible !important; opacity:1 !important; cursor:pointer !important;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-5 w-5">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
        </svg>
    </button>

    <dialog data-panel-search-dialog aria-labelledby="panel-search-title"
        class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-2xl overflow-hidden rounded-3xl border-0 bg-white p-0 text-left shadow-2xl backdrop:bg-slate-950/50">
        <header class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
                <h2 id="panel-search-title" class="text-lg font-bold text-[#5D4037]">Cari konten panel</h2>
                <p class="mt-1 text-xs text-slate-500">Pencarian semantik pada konten yang tersedia di panel ini.</p>
            </div>
            <button type="button" data-panel-search-close aria-label="Tutup pencarian" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100">×</button>
        </header>
        <div class="p-5">
            <form data-panel-search-form action="{{ $panelSearchScope === 'admin' ? route('admin.search') : route('user.search') }}" role="search" class="flex gap-2">
                <label class="sr-only" for="panel-search-{{ $panelSearchScope }}">Cari konten</label>
                <input id="panel-search-{{ $panelSearchScope }}" data-panel-search-input type="search" minlength="2" maxlength="120" required
                    placeholder="Ketik kata kunci…" class="min-w-0 flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-[#5D4037] focus:outline-none focus:ring-2 focus:ring-[#5D4037]/10">
                <button type="submit" class="shrink-0 rounded-2xl bg-[#3E271A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#2B1B10]">Cari</button>
            </form>
            <p data-panel-search-status class="mt-3 text-sm text-slate-500" aria-live="polite">Ketik untuk mencari konten.</p>
            <div data-panel-search-results class="mt-3 max-h-[60vh] space-y-2 overflow-y-auto"></div>
        </div>
    </dialog>
</div>

<div class="filament-panel-topbar-actions" style="display:inline-flex !important; flex:0 0 auto !important; align-items:center !important; gap:0.25rem !important; position:relative !important; z-index:30 !important; visibility:visible !important; opacity:1 !important;">
    @if ($panelSearchScope === 'user')
        @include('components.notification-bell')
    @endif

    <button type="button" data-panel-search-open aria-label="Buka pencarian" aria-haspopup="dialog"
        class="panel-search-trigger"
        style="display:inline-flex !important; width:2.25rem !important; height:2.25rem !important; flex:0 0 2.25rem !important; align-items:center !important; justify-content:center !important; padding:0 !important; border:0 !important; color:#3E271A !important; background:transparent !important; visibility:visible !important; opacity:1 !important; cursor:pointer !important;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-5 w-5">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
        </svg>
    </button>

    <dialog data-panel-search-dialog aria-labelledby="panel-search-title" class="panel-search-dialog">
        <header class="panel-search-dialog__header">
            <div class="panel-search-dialog__heading">
                <span class="panel-search-dialog__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                </span>
                <div>
                    <h2 id="panel-search-title">Cari konten panel</h2>
                    <p>Pencarian semantik pada konten yang tersedia di panel ini.</p>
                </div>
            </div>
            <button type="button" data-panel-search-close aria-label="Tutup pencarian" class="panel-search-dialog__close">×</button>
        </header>
        <div class="panel-search-dialog__body">
            <form data-panel-search-form action="{{ $panelSearchScope === 'admin' ? route('admin.search') : route('user.search') }}" role="search" class="panel-search-form">
                <label class="sr-only" for="panel-search-{{ $panelSearchScope }}">Cari konten</label>
                <span class="panel-search-form__input-wrap">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                    <input id="panel-search-{{ $panelSearchScope }}" data-panel-search-input type="search" minlength="2" maxlength="120" required
                        placeholder="Cari kegiatan, anggota, arsip…" class="panel-search-form__input">
                </span>
                <button type="submit" class="panel-search-form__submit">Cari</button>
            </form>
            <p data-panel-search-status class="panel-search-dialog__status" aria-live="polite">Ketik minimal 2 karakter untuk mulai mencari.</p>
            <div data-panel-search-results class="panel-search-dialog__results"></div>
        </div>
    </dialog>
</div>

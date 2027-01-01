<div class="relative inline-flex shrink-0 items-center" style="display:inline-flex !important; flex:0 0 2.25rem !important; width:2.25rem !important; height:2.25rem !important; align-items:center !important; justify-content:center !important; position:relative !important; visibility:visible !important; opacity:1 !important;" data-notification-center
    data-notifications-url="{{ route('user.notifications.index') }}"
    data-read-url="{{ route('user.notifications.read', ['notification' => '__NOTIFICATION__']) }}"
    data-delete-url="{{ route('user.notifications.destroy', ['notification' => '__NOTIFICATION__']) }}"
    data-csrf="{{ csrf_token() }}">
    <button type="button" data-notification-toggle aria-expanded="false" aria-label="Buka notifikasi"
        class="relative inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-600 transition hover:bg-[#F5F5DC] hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]"
        style="display:inline-flex !important; width:2.25rem !important; height:2.25rem !important; flex:0 0 2.25rem !important; align-items:center !important; justify-content:center !important; padding:0 !important; border:0 !important; color:#3E271A !important; background:transparent !important; visibility:visible !important; opacity:1 !important; cursor:pointer !important;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-5 w-5">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10 21h4" />
        </svg>
        <span data-notification-count hidden class="absolute -right-1 -top-1 min-w-4 rounded-full bg-red-600 px-1 text-center text-[10px] font-bold leading-4 text-white"></span>
    </button>

    <section data-notification-popover hidden aria-label="Daftar notifikasi"
        style="position: fixed; right: 12px; width: min(26rem, calc(100vw - 24px)); max-height: min(65vh, 28rem); z-index: 100;"
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-xl">
        <header class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <h2 class="text-sm font-bold text-slate-900">Notifikasi</h2>
            <button type="button" data-notification-refresh aria-label="Muat ulang notifikasi" title="Muat ulang notifikasi"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full text-[#5D4037] transition hover:bg-[#F5F5DC] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-4 w-4">
                    <path d="M20 7v5h-5" />
                    <path d="M4.9 9A8 8 0 0 1 18.2 6L20 7M4 17v-5h5" />
                    <path d="M19.1 15A8 8 0 0 1 5.8 18L4 17" />
                </svg>
            </button>
        </header>
        <p data-notification-status class="px-4 py-3 text-sm text-slate-500" aria-live="polite">Memuat notifikasi…</p>
        <div data-notification-list style="max-height: min(65vh, 25rem);" class="overflow-y-auto"></div>
    </section>
</div>

<div class="relative" data-notification-center
    data-notifications-url="{{ route('user.notifications.index') }}"
    data-read-url="{{ route('user.notifications.read', ['notification' => '__NOTIFICATION__']) }}"
    data-delete-url="{{ route('user.notifications.destroy', ['notification' => '__NOTIFICATION__']) }}"
    data-csrf="{{ csrf_token() }}">
    <button type="button" data-notification-toggle aria-expanded="false" aria-label="Buka notifikasi"
        class="relative inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-600 transition hover:bg-[#F5F5DC] hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-5 w-5">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10 21h4" />
        </svg>
        <span data-notification-count hidden class="absolute -right-1 -top-1 min-w-4 rounded-full bg-red-600 px-1 text-center text-[10px] font-bold leading-4 text-white"></span>
    </button>

    <section data-notification-popover hidden aria-label="Daftar notifikasi"
        class="absolute right-0 z-[100] mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-xl">
        <header class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <h2 class="text-sm font-bold text-slate-900">Notifikasi</h2>
            <button type="button" data-notification-refresh class="text-xs font-semibold text-[#5D4037] hover:underline">Muat ulang</button>
        </header>
        <p data-notification-status class="px-4 py-3 text-sm text-slate-500" aria-live="polite">Memuat notifikasi…</p>
        <div data-notification-list class="max-h-[min(65vh,24rem)] overflow-y-auto"></div>
    </section>
</div>

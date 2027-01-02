<div class="relative inline-flex shrink-0 items-center" style="display:inline-flex !important; flex:0 0 1.75rem !important; width:1.75rem !important; height:1.75rem !important; align-items:center !important; justify-content:center !important; position:relative !important; visibility:visible !important; opacity:1 !important;" data-notification-center
    data-notifications-url="{{ route('notifications.index') }}"
    data-read-url="{{ route('notifications.read', ['notification' => '__NOTIFICATION__']) }}"
    data-delete-url="{{ route('notifications.destroy', ['notification' => '__NOTIFICATION__']) }}"
    data-read-all-url="{{ route('notifications.read-all') }}"
    data-delete-all-url="{{ route('notifications.destroy-all') }}"
    data-csrf="{{ csrf_token() }}">
    <button type="button" data-notification-toggle aria-expanded="false" aria-label="Buka notifikasi"
        class="relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-slate-600 transition hover:bg-[#F5F5DC] hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]"
        style="display:inline-flex !important; width:2.5rem !important; height:2.5rem !important; flex:0 0 2.5rem !important; min-width:2.5rem !important; align-items:center !important; justify-content:center !important; padding:0 !important; border:0 !important; color:#3E271A !important; background:transparent !important; visibility:visible !important; opacity:1 !important; cursor:pointer !important;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:block !important;width:1.35rem !important;height:1.35rem !important;min-width:1.35rem !important;max-width:1.35rem !important;min-height:1.35rem !important;max-height:1.35rem !important;" class="h-5 w-5">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10 21h4" />
        </svg>
        <span data-notification-count hidden aria-live="polite" class="absolute -right-1 -top-1 min-w-4 rounded-full bg-red-600 px-1 text-center text-[10px] font-bold leading-4 text-white"
            style="position:absolute !important; top:-2px !important; right:-3px !important; z-index:2 !important; min-width:16px !important; height:16px !important; align-items:center !important; justify-content:center !important; padding:0 4px !important; border:2px solid #fff !important; border-radius:9999px !important; background:#dc2626 !important; color:#fff !important; font-size:10px !important; font-weight:700 !important; line-height:1 !important; text-align:center !important;"></span>
    </button>

    <section data-notification-popover hidden aria-label="Daftar notifikasi"
        style="position:fixed; display:none; top:0; left:12px; width:min(380px, calc(100vw - 24px)); max-height:min(65vh, 28rem); overflow:hidden; z-index:9999; box-sizing:border-box; border:1px solid #e7ded3; border-radius:16px; background:#fff; color:#3e271a; text-align:left; box-shadow:0 18px 48px rgba(44, 29, 20, .2);">
        <header style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 16px; border-bottom:1px solid #eee8e1; background:#fffdfa;">
            <h2 style="margin:0; font-size:15px; line-height:1.4; font-weight:700; color:#3e271a;">Notifikasi</h2>
            <button type="button" data-notification-refresh aria-label="Muat ulang notifikasi" title="Muat ulang notifikasi"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full text-[#5D4037] transition hover:bg-[#F5F5DC] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-4 w-4">
                    <path d="M20 7v5h-5" />
                    <path d="M4.9 9A8 8 0 0 1 18.2 6L20 7M4 17v-5h5" />
                    <path d="M19.1 15A8 8 0 0 1 5.8 18L4 17" />
                </svg>
            </button>
        </header>
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px; padding:10px 12px; border-bottom:1px solid #eee8e1; background:#fff;">
            <button type="button" data-notification-read-all class="notification-bulk-action">
                Tandai semua dibaca
            </button>
            <button type="button" data-notification-delete-all class="notification-bulk-action notification-bulk-action--delete">
                Hapus semua
            </button>
        </div>
        <p data-notification-status style="margin:0; padding:14px 16px; font-size:13px; line-height:1.5; color:#76685d;" aria-live="polite">Memuat notifikasi…</p>
        <div data-notification-list style="max-height:min(65vh, 25rem); overflow-y:auto;"></div>
    </section>
</div>
<style>
    .notification-bulk-action { min-height:32px; padding:6px 10px; border:1px solid #e7ded3; border-radius:10px; background:#fffdfa; color:#5d4037; font-family:inherit; font-size:11px; font-weight:600; line-height:1.3; cursor:pointer; }
    .notification-bulk-action:hover { background:#f5f0e8; }
    .notification-bulk-action--delete { color:#a23f36; }
    .notification-bulk-action:disabled { opacity:.55; cursor:wait; }
</style>

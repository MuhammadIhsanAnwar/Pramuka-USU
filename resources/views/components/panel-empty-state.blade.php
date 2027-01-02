@props([
    'title' => 'Belum ada data',
    'message' => 'Data akan muncul di sini setelah tersedia.',
])

<div role="status" {{ $attributes->class(['panel-empty-state']) }}>
    <span class="panel-empty-state__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3.5" y="5" width="17" height="16" rx="2.5" />
            <path d="M7.5 3v4M16.5 3v4M3.5 9.5h17M8 13h3M8 16.5h3" />
        </svg>
    </span>
    <div class="panel-empty-state__copy">
        <h3>{{ $title }}</h3>
        <p>{{ $message }}</p>
    </div>
</div>

<style>
    .panel-empty-state { display:flex; align-items:center; gap:16px; width:100%; box-sizing:border-box; padding:20px 22px; border:1px dashed #d9c9bb; border-radius:18px; background:linear-gradient(135deg,#fffdfa 0%,#faf6f0 100%); color:#594638; }
    .panel-empty-state__icon { display:grid; width:48px; height:48px; flex:0 0 48px; place-items:center; border:1px solid #eadfd4; border-radius:15px; background:#fff; color:#9b765a; }
    .panel-empty-state__icon svg { width:23px; height:23px; }
    .panel-empty-state__copy { min-width:0; }
    .panel-empty-state__copy h3 { margin:0; color:#3e271a; font-size:14px; font-weight:750; line-height:1.45; }
    .panel-empty-state__copy p { margin:4px 0 0; color:#76685d; font-size:13px; line-height:1.55; }
    @media (max-width:480px) { .panel-empty-state { align-items:flex-start; gap:12px; padding:16px; } .panel-empty-state__icon { width:42px; height:42px; flex-basis:42px; } }
</style>

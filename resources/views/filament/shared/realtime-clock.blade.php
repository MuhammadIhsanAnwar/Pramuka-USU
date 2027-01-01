<div
    x-data="{ now: new Date(), timer: null }"
    x-init="timer = setInterval(() => now = new Date(), 1000)"
    x-on:destroy="clearInterval(timer)"
    class="siprausu-realtime-clock"
    role="timer"
    aria-label="Jam dan tanggal waktu Indonesia Barat"
>
    <svg class="siprausu-realtime-clock__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7" />
        <path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <div class="siprausu-realtime-clock__content">
        <span
            class="siprausu-realtime-clock__date"
            x-text="new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' }).format(now)"
        ></span>
        <time
            class="siprausu-realtime-clock__time"
            x-text="new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta' }).format(now) + ' WIB'"
        ></time>
    </div>
</div>

<style>
    .siprausu-realtime-clock {
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        margin-inline: .5rem;
        box-sizing: border-box;
        min-height: 3.625rem;
        padding: .25rem .75rem;
        border: 1px solid rgba(62, 39, 26, .12);
        border-radius: 999px;
        background: #fbf8f2;
        color: #3e271a;
        line-height: 1.25;
        white-space: nowrap;
    }

    .siprausu-realtime-clock__icon {
        width: 1.15rem;
        height: 1.15rem;
        flex: 0 0 auto;
        color: #a9784f;
    }

    .siprausu-realtime-clock__content {
        display: flex;
        flex-direction: column;
        gap: .1rem;
    }

    .siprausu-realtime-clock__date {
        color: #756458;
        font-size: .68rem;
        font-weight: 500;
        text-transform: capitalize;
    }

    .siprausu-realtime-clock__time {
        font-size: .82rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        letter-spacing: .025em;
    }

    @media (max-width: 640px) {
        .siprausu-realtime-clock {
            gap: .35rem;
            margin-inline: .25rem;
            padding: .25rem .5rem;
        }

        .siprausu-realtime-clock__icon {
            display: none;
        }

        .siprausu-realtime-clock__date {
            font-size: .58rem;
        }

        .siprausu-realtime-clock__time {
            font-size: .72rem;
        }
    }
</style>

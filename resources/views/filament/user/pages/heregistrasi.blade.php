<x-filament-panels::page>
    <style>
        .heregistration-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(15, 23, 42, 0.65);
        }

        .heregistration-dialog {
            display: flex;
            flex-direction: column;
            width: min(100%, 80rem);
            max-height: calc(100vh - 2rem);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            background: #fff;
            box-shadow: 0 24px 80px rgba(15, 23, 42, 0.28);
        }

        .heregistration-dialog-header,
        .heregistration-dialog-footer {
            flex: none;
            padding: 1.25rem 1.5rem;
        }

        .heregistration-dialog-header {
            border-bottom: 1px solid #e2e8f0;
            background: #faf8f4;
        }

        .heregistration-dialog-body {
            min-height: 0;
            overflow-y: auto;
            padding: 1.25rem 1.5rem;
        }

        .heregistration-dialog-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 640px) {
            .heregistration-overlay {
                inset: 0 0 auto;
                padding: 0;
                height: 100vh;
                height: 100dvh;
            }

            .heregistration-dialog {
                width: 100%;
                max-height: 100%;
                height: 100%;
                border-radius: 0;
            }

            .heregistration-dialog-header,
            .heregistration-dialog-body,
            .heregistration-dialog-footer {
                padding: 1rem;
            }
        }
    </style>

    <div class="heregistration-overlay" role="presentation">
        <section
            class="heregistration-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="heregistration-title"
        >
            <header class="heregistration-dialog-header">
                <h1 id="heregistration-title" class="text-xl font-bold text-slate-900">Heregistrasi Wajib</h1>
                @if ($campaign)
                    <p class="mt-2 text-sm text-slate-700">{{ $campaign->name }}</p>
                    <p class="mt-1 text-sm text-rose-700">
                        Lengkapi kembali seluruh data sebelum {{ $campaign->deadline_at?->format('d M Y H:i') }}.
                        Akun yang belum mengirimkan heregistrasi akan dinonaktifkan setelah batas akhir.
                    </p>
                @endif
            </header>

            <div class="heregistration-dialog-body">
                {{ $this->form }}
            </div>

            <footer class="heregistration-dialog-footer">
                <p class="text-sm text-slate-600">Periksa semua tab dan lengkapi data sebelum mengirim.</p>
                <button
                    type="button"
                    wire:click="submitHeregistration"
                    wire:loading.attr="disabled"
                    wire:target="submitHeregistration"
                    class="inline-flex items-center justify-center rounded-full bg-[#3E271A] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2e1d15] disabled:cursor-wait disabled:opacity-70"
                >
                    <span wire:loading.remove wire:target="submitHeregistration">Kirim Heregistrasi</span>
                    <span wire:loading wire:target="submitHeregistration">Menyimpan...</span>
                </button>
            </footer>
        </section>
    </div>
</x-filament-panels::page>

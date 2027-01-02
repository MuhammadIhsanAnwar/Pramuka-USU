<x-filament-panels::page>
    <div class="space-y-5 rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Buat Berita Baru</h2>
                <p class="mt-1 text-sm text-slate-600">Lengkapi informasi berita untuk dikirim ke admin.</p>
            </div>
            <x-filament::button tag="a" href="{{ url('/user/kirim-berita') }}" color="gray" icon="heroicon-o-arrow-left">
                Kembali ke Riwayat
            </x-filament::button>
        </div>

        <div class="rounded-[20px] border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
            <form wire:submit="submit" class="space-y-5">
                {{ $this->form }}
                <div class="flex justify-end">
                    <x-filament::button type="submit" icon="heroicon-o-paper-airplane">
                        Kirim Berita
                    </x-filament::button>
                </div>
            </form>
        </div>
    </div>
</x-filament-panels::page>

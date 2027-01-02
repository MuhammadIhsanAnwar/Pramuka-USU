<x-filament-panels::page>
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Riwayat Berita</h2>
                <p class="mt-1 text-sm text-slate-600">Pantau berita yang Anda kirim dan status peninjauannya.</p>
            </div>
            <x-filament::button tag="a" href="{{ url('/user/berita-kirim') }}" icon="heroicon-o-plus">
                Buat Berita Baru
            </x-filament::button>
        </div>

        <div class="rounded-[24px] border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            {{ $this->table }}
        </div>
    </div>
</x-filament-panels::page>

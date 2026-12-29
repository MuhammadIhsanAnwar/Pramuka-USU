<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <x-slot name="heading">Jalankan perintah Artisan</x-slot>

            <p class="text-sm text-gray-600 dark:text-gray-300">
                Pilih perintah yang tersedia. Perintah bebas tidak dapat dimasukkan dari halaman ini.
            </p>

            <div class="mt-5 grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <h3 class="font-semibold">Status migrasi</h3>
                    <code class="mt-1 block text-sm">php artisan migrate:status</code>
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                        Periksa migration yang sudah dan belum diterapkan.
                    </p>
                    <x-filament::button class="mt-4" wire:click="checkMigrationStatus" wire:loading.attr="disabled">
                        Periksa status
                    </x-filament::button>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <h3 class="font-semibold">Bersihkan cache</h3>
                    <code class="mt-1 block text-sm">php artisan optimize:clear</code>
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                        Hapus cache konfigurasi, route, view, event, dan cache aplikasi.
                    </p>
                    <x-filament::button class="mt-4" color="gray" wire:click="clearOptimizedCaches" wire:loading.attr="disabled">
                        Bersihkan cache
                    </x-filament::button>
                </div>

                <div class="rounded-xl border border-warning-300 p-4 dark:border-warning-700">
                    <h3 class="font-semibold">Jalankan migrasi</h3>
                    <code class="mt-1 block text-sm">php artisan migrate --force</code>
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                        Terapkan perubahan skema database. Pastikan backup tersedia sebelum melanjutkan.
                    </p>
                    <x-filament::button
                        class="mt-4"
                        color="warning"
                        wire:click="runMigrations"
                        wire:confirm="Jalankan migrasi database sekarang? Pastikan backup tersedia."
                        wire:loading.attr="disabled"
                    >
                        Jalankan migrasi
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        @if ($lastCommand !== null)
            <x-filament::section>
                <x-slot name="heading">Output terakhir</x-slot>

                <div class="mb-3 flex flex-wrap items-center gap-2 text-sm">
                    <code>{{ 'php artisan '.$lastCommand }}</code>
                    <x-filament::badge :color="$lastExitCode === 0 ? 'success' : 'danger'">
                        Exit code: {{ $lastExitCode }}
                    </x-filament::badge>
                </div>

                <pre class="max-h-96 overflow-auto rounded-xl bg-gray-950 p-4 text-sm text-gray-100">{{ $lastOutput !== '' ? $lastOutput : 'Perintah selesai tanpa output.' }}</pre>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>

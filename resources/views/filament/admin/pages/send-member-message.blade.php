<x-filament-panels::page>
    <form wire:submit="sendMessage" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit" icon="heroicon-o-paper-airplane">
                Kirim Pesan
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>

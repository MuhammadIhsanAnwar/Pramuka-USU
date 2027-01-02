<x-filament-panels::page>
    @php($messages = $this->inboxMessages())
    @php($selectedDelivery = $this->selectedMessage())

    <div class="user-inbox-page">
        <section class="user-inbox-list" aria-label="Daftar pesan masuk">
            <header class="user-inbox-list__header">
                <div>
                    <h2>Pesan Masuk</h2>
                    <p>Email dari Admin Pramuka USU dikirim ke alamat email akun Anda.</p>
                </div>
                <span>{{ number_format($messages->total()) }} pesan</span>
            </header>

            @forelse ($messages as $delivery)
                @php($message = $delivery->message)
                @if ($message)
                    <article class="user-inbox-item {{ $delivery->read_at === null ? 'is-unread' : '' }} {{ $selectedDeliveryId === $delivery->getKey() ? 'is-selected' : '' }}">
                        <div class="user-inbox-item__content">
                            <div class="user-inbox-item__meta">
                                @if ($delivery->read_at === null)
                                    <span class="user-inbox-item__unread">Baru</span>
                                @endif
                                <span>{{ $message->sent_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <h3>{{ $message->subject }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($message->body)), 160) }}</p>
                            @if (filled($message->attachments))
                                <span class="user-inbox-item__attachment">{{ count($message->attachments) }} lampiran</span>
                            @endif
                        </div>
                        <div class="user-inbox-item__actions">
                            <x-filament::button
                                type="button"
                                color="gray"
                                icon="heroicon-o-envelope-open"
                                wire:click="openMessage({{ $delivery->getKey() }})"
                            >
                                Buka
                            </x-filament::button>
                            <x-filament::button
                                type="button"
                                color="danger"
                                icon="heroicon-o-trash"
                                wire:click="deleteMessage({{ $delivery->getKey() }})"
                                wire:confirm="Hapus pesan ini dari kotak masuk Anda? Pesan admin dan salinan penerima lain tetap tersimpan."
                            >
                                Hapus
                            </x-filament::button>
                        </div>
                    </article>
                @endif
            @empty
                <div class="user-inbox-empty">
                    <span aria-hidden="true">✉</span>
                    <strong>Kotak masuk masih kosong</strong>
                    <p>Pesan baru dari admin akan muncul di sini.</p>
                </div>
            @endforelse

            @if ($messages->hasPages())
                <div class="user-inbox-pagination">{{ $messages->links() }}</div>
            @endif
        </section>

        @if ($selectedDelivery?->message)
            @php($message = $selectedDelivery->message)
            <article class="user-inbox-reading">
                <header class="user-inbox-reading__header">
                    <div>
                        <span class="user-inbox-reading__eyebrow">PESAN DARI ADMIN PRAMUKA USU</span>
                        <h2>{{ $message->subject }}</h2>
                        <p>Dikirim {{ $message->sent_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <x-filament::button type="button" color="gray" icon="heroicon-o-x-mark" wire:click="closeMessage">
                        Tutup
                    </x-filament::button>
                </header>

                <div class="user-inbox-reading__body">{!! $message->body !!}</div>

                @if (filled($message->attachments))
                    <section class="user-inbox-reading__attachments">
                        <h3>Lampiran</h3>
                        <div>
                            @foreach ($message->attachments as $attachment)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public_storage')->url($attachment['path']) }}" target="_blank" rel="noopener">
                                    <span aria-hidden="true">↧</span>
                                    {{ $attachment['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <footer class="user-inbox-reading__footer">
                    Email ini dikirim otomatis dan tidak menerima balasan.
                </footer>
            </article>
        @endif
    </div>
</x-filament-panels::page>

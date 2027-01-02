<x-filament-panels::page>
    <div class="member-message-page">
    <form wire:submit="sendMessage" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit" icon="heroicon-o-paper-airplane" class="member-message-submit">
                Kirim Pesan
            </x-filament::button>
        </div>
    </form>

    @php($history = $this->messageHistory())
    <section class="member-message-history">
        <div class="member-message-history__heading">
            <div>
                <h2>Riwayat Pesan</h2>
                <p>Pesan yang berhasil dikirim dari panel admin.</p>
            </div>
            <span>{{ number_format($history->total()) }} pesan</span>
        </div>

        @forelse ($history as $message)
            <article class="member-message-history__item">
                <div class="member-message-history__summary">
                    <div class="member-message-history__meta">
                        <span>{{ $message->sent_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                        <span>{{ $message->recipient_count }} penerima</span>
                        <span>{{ \App\Services\EmailNotificationService::AUDIENCES[$message->recipient_type] ?? 'Akun tertentu' }}</span>
                    </div>
                    <h3>{{ $message->subject }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($message->body)), 180) }}</p>
                </div>
                <div class="member-message-history__actions">
                    <details>
                        <summary>Lihat isi</summary>
                        <div class="member-message-history__detail">
                            <div class="member-message-history__recipients">
                                @foreach ($message->recipients ?? [] as $recipient)
                                    <span>{{ $recipient['name'] ?? 'Pengguna' }} <small>{{ $recipient['email'] ?? '' }}</small></span>
                                @endforeach
                            </div>
                            <div class="member-message-history__body">{!! $message->body !!}</div>
                            @if (filled($message->attachments))
                                <div class="member-message-history__attachments">
                                    @foreach ($message->attachments as $attachment)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public_storage')->url($attachment['path']) }}" target="_blank" rel="noopener">
                                            {{ $attachment['name'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>
                    <x-filament::button
                        type="button"
                        color="danger"
                        icon="heroicon-o-trash"
                        wire:click="deleteMessageHistory({{ $message->getKey() }})"
                        wire:confirm="Hapus riwayat pesan ini dan lampirannya dari penyimpanan? Email yang sudah terkirim tidak dapat ditarik kembali."
                    >
                        Hapus
                    </x-filament::button>
                </div>
            </article>
        @empty
            <div class="member-message-history__empty">
                <span class="fi-icon fi-size-lg">✉</span>
                <strong>Belum ada pesan terkirim</strong>
                <p>Riwayat pengiriman akan muncul di sini.</p>
            </div>
        @endforelse

        @if ($history->hasPages())
            <div class="member-message-history__pagination">{{ $history->links() }}</div>
        @endif
    </section>
    </div>
</x-filament-panels::page>

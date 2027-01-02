<?php

namespace App\Filament\User\Pages;

use App\Models\AdminMemberMessageDelivery;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use UnitEnum;

class InboxMessages extends Page
{
    use WithPagination;

    protected static ?string $title = 'Pesan Masuk';

    protected static ?string $slug = 'pesan-masuk';

    protected static ?string $navigationLabel = 'Pesan Masuk';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static string|UnitEnum|null $navigationGroup = 'Surat';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.user.inbox-messages';

    public ?int $selectedDeliveryId = null;

    public function mount(): void
    {
        $deliveryId = request()->integer('message');

        if ($deliveryId > 0) {
            $this->openMessage($deliveryId);
        }
    }

    /** @return LengthAwarePaginator<int, AdminMemberMessageDelivery> */
    public function inboxMessages(): LengthAwarePaginator
    {
        return Auth::user()
            ->memberMessageDeliveries()
            ->with(['message.sender'])
            ->whereHas('message')
            ->latest()
            ->paginate(10);
    }

    public function selectedMessage(): ?AdminMemberMessageDelivery
    {
        if ($this->selectedDeliveryId === null) {
            return null;
        }

        return Auth::user()
            ->memberMessageDeliveries()
            ->with(['message.sender'])
            ->find($this->selectedDeliveryId);
    }

    public function openMessage(int $deliveryId): void
    {
        $delivery = Auth::user()
            ->memberMessageDeliveries()
            ->with('message')
            ->findOrFail($deliveryId);

        if ($delivery->read_at === null) {
            $delivery->forceFill(['read_at' => now()])->save();
        }

        Auth::user()->unreadNotifications
            ->filter(fn (DatabaseNotification $notification): bool =>
                (int) data_get($notification->data, 'admin_member_message_id') === (int) $delivery->admin_member_message_id
            )
            ->each(fn (DatabaseNotification $notification) => $notification->markAsRead());

        $this->selectedDeliveryId = (int) $delivery->getKey();
    }

    public function closeMessage(): void
    {
        $this->selectedDeliveryId = null;
    }

    public function deleteMessage(int $deliveryId): void
    {
        $user = Auth::user();
        $delivery = $user->memberMessageDeliveries()->findOrFail($deliveryId);
        $wasSelected = $this->selectedDeliveryId === (int) $delivery->getKey();
        $messageId = (int) $delivery->admin_member_message_id;
        $delivery->delete();

        $user->notifications
            ->filter(fn (DatabaseNotification $notification): bool =>
                (int) data_get($notification->data, 'admin_member_message_id') === $messageId
            )
            ->each(fn (DatabaseNotification $notification) => $notification->delete());

        if ($wasSelected) {
            $this->selectedDeliveryId = null;
        }

        $this->resetPage();

        Notification::make()
            ->title('Pesan dihapus dari kotak masuk')
            ->success()
            ->send();
    }
}

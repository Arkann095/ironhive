<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Новый заказ')
            ->body('Заказ №' . $this->order->id . ' на сумму ' . number_format($this->order->total, 0, ',', ' ') . ' ₽')
            ->icon('heroicon-o-shopping-cart')
            ->iconColor('success')
            ->getDatabaseMessage();
    }
}
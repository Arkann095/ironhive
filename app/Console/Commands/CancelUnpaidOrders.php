<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CancelUnpaidOrders extends Command
{
    protected $signature = 'orders:cancel-unpaid';
    protected $description = 'Отменяет заказы, которые не оплачены более 24 часов';

    public function handle(): void
    {
        $orders = Order::where('status', 'pending')
            ->where('created_at', '<', now()->subHours(24))
            ->get();

        foreach ($orders as $order) {
            $order->update(['status' => 'cancelled']);

            Log::info('Заказ отменён (не оплачен)', [
                'order_id' => $order->id,
                'created_at' => $order->created_at,
            ]);
        }

        $this->info("Отменено заказов: {$orders->count()}");
    }
}
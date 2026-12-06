<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SberbankService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function pay(Order $order)
    {
        try {
            $sberbank = new SberbankService();
            $result = $sberbank->pay($order->id, $order->total);

            if ($result['success']) {
                $order->update(['status' => 'paid']);

                Log::info('Оплата успешна', [
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'amount' => $order->total,
                ]);

                return redirect()->route('payment.success', $order->id);
            }

            Log::warning('Оплата не прошла', [
                'order_id' => $order->id,
                'message' => $result['message'] ?? 'Неизвестная ошибка',
            ]);

            return back()->with('error', 'Ошибка оплаты');

        } catch (\Exception $e) {
            Log::error('Ошибка при оплате', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Произошла ошибка. Попробуйте позже.');
        }
    }

    public function success(Order $order)
    {
        return view('order.success', compact('order'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\DeliveryService;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Notifications\NewOrderNotification;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();
        
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        $delivery = new DeliveryService();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'districts' => $delivery->getDistricts(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'district' => 'required|string',
            'comment' => 'nullable|string|max:500',
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $delivery = new DeliveryService();
        $deliveryPrice = $delivery->getPrice($request->district);
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $total = $subtotal + $deliveryPrice;

        DB::transaction(function () use ($request, $cartItems, $deliveryPrice, $total, &$order) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'status' => 'pending',
                'total' => $total,
                'delivery_price' => $deliveryPrice,
                'phone' => $request->phone,
                'address' => $request->address,
                'comment' => $request->comment,
                'tracking_number' => 'TRK-' . strtoupper(uniqid()),
        ]);

        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewOrderNotification($order));
        }

        Log::info('Заказ создан', [
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'total' => $order->total,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        CartItem::where('user_id', auth()->id())->delete();
        });

        return redirect()->route('payment.success', $order->id);
    }
}
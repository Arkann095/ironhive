<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index(Request $request)
    {   
        try {

            $cartItems = CartItem::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

            return CartItemResource::collection($cartItems);
        } catch (\Exception $e) {
            Log::error('Ошибка в CartController', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Что-то пошло не так'], 500);
        }

    }
}
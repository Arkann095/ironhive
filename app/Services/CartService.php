<?php

namespace App\Services;

use App\Models\CartItem;

class CartService
{
    public function add(int $productId, ?int $userId, string $sessionId): void
    {
        if ($userId) {
            $existing = CartItem::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();
        } else {
            $existing = CartItem::where('session_id', $sessionId)
                ->where('product_id', $productId)
                ->first();
        }

        if ($existing) {
            $existing->increment('quantity');
            return;
        }

        CartItem::create([
            'product_id' => $productId,
            'user_id'    => $userId,
            'session_id' => $sessionId,
            'quantity'   => 1,
        ]);
    }
}
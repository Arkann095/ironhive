<?php

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;

test('user can create order', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    CartItem::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response = $this->actingAs($user)
        ->post('/checkout', [
            'phone' => '+79998887766',
            'address' => 'Москва, ул. Ленина 1',
            'district' => 'center',
            'comment' => 'Тестовый заказ',
        ]);

    dump($response->status());                    // 302? 500? 200?
    dump($response->headers->get('Location'));    // куда редирект?
    dump(CartItem::where('user_id', $user->id)->count()); // корзина до запроса?
    // ↑↑↑ ОТЛАДКА ↑↑↑

$response->assertRedirect();

    $response->assertRedirect();

    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    $this->assertDatabaseHas('order_items', [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $this->assertDatabaseMissing('cart_items', [
        'user_id' => $user->id,
    ]);
});
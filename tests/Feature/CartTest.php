<?php

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\CartItem;
use Livewire\Livewire; // ← ВАЖНО: хелпер Volt, а не Livewire

beforeEach(function () {
    $this->withoutMiddleware(\App\Http\Middleware\CheckSessionTimer::class);
});

test('user can increment cart item', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    $cartItem = CartItem::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    // ВОТ ТУТ ГЛАВНОЕ ОТЛИЧИЕ:
    Livewire::actingAs($user)
        ->test('cart') // ← имя компонента (путь к файлу без .blade.php)
        ->call('increment', $cartItem->id);

    $this->assertDatabaseHas('cart_items', [
        'id' => $cartItem->id,
        'quantity' => 2,
    ]);
});
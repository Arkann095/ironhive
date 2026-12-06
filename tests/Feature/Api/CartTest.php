<?php

use App\Models\Category;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('can get cart items with token', function () {
    $user = User::factory()->create();
    
    $category = Category::create([
        'name' => 'Дрели',
        'slug' => 'drills',
    ]);
    
    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    CartItem::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user, ['*']);

    $response = $this->getJson('/api/cart');
    // dd($response->json());

    $response->assertOk()
             ->assertJsonCount(1);
});

it('cannot get cart items without token', function () {
    $response = $this->getJson('/api/cart');

    $response->assertUnauthorized();
});
<?php

use App\Models\Product;
use App\Models\Category;

test('catalog page opens', function () {
    $response = $this->get('/catalog');
    $response->assertStatus(200);
});

test('catalog shows products', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    $response = $this->get('/catalog');
    $response->assertSee($product->title);
});

test('catalog filters by category', function () {
    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();

    $product1 = Product::factory()->create(['category_id' => $category1->id]);
    $product2 = Product::factory()->create(['category_id' => $category2->id]);

    $response = $this->get('/catalog?category=' . $category1->id);
    $response->assertSee($product1->title);
    $response->assertDontSee($product2->title);
});
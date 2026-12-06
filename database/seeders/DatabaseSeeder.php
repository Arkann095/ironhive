<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Review;
use App\Models\Payment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call([
            AdminUserSeeder::class,
            CategoriesSeeder::class,
        ]);

        User::factory(20)->create();        
        Product::factory(50)->create();     
        Order::factory(30)->create();       
        OrderItem::factory(100)->create();  
        CartItem::factory(50)->create();    
        Review::factory(100)->create();     
        Payment::factory(30)->create();     
    }
}
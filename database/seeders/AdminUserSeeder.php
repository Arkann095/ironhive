<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),  
            'email_verified_at' => now(),
            'is_admin' => true,
            'phone' => '+79998887766',      
            'address' => 'Москва, ул. Административная 1',  
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

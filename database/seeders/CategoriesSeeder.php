<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Дрели', 'slug' => 'drills', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Пилы', 'slug' => 'saws', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Шлифмашины', 'slug' => 'grinders', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Перфораторы', 'slug' => 'perforators', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Электролобзики', 'slug' => 'jigsaws', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

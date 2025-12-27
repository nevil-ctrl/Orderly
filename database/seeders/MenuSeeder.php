<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'pizza', 'name' => 'Пицца', 'description' => 'Тонкое тесто, свежие ингредиенты и запечённый сыр.'],
            ['slug' => 'drinks', 'name' => 'Напитки', 'description' => 'Освежающие напитки и авторские коктейли.'],
            ['slug' => 'salads', 'name' => 'Салаты', 'description' => 'Свежие овощи и фирменные заправки.'],
            ['slug' => 'desserts', 'name' => 'Десерты', 'description' => 'Сладкие шедевры от шефа.'],
            ['slug' => 'appetizers', 'name' => 'Закуски', 'description' => 'Идеально под бокал напитка.'],
            ['slug' => 'sides', 'name' => 'Гарниры', 'description' => 'Дополняют основное блюдо.'],
        ];

        foreach ($categories as $c) {
            $category = Category::create([
                'name' => $c['name'],
                'description' => $c['description'],
            ]);

            // create 6 products per category
            for ($i = 1; $i <= 6; $i++) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => "{$category->name} " . ($i),
                    'description' => "Наш ресторан предлагает: " . strtolower($category->description),
                    'price' => rand(150, 800),
                    'image' => "https://picsum.photos/seed/" . urlencode($category->slug . $i) . "/800/600",
                    'is_active' => true,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Food
            ['name' => 'Fried Rice', 'description' => 'Delicious garlic fried rice', 'price' => 45, 'category' => 'Food', 'available' => true],
            ['name' => 'Chicken Adobo', 'description' => 'Classic Filipino chicken adobo', 'price' => 60, 'category' => 'Food', 'available' => true],
            ['name' => 'Spaghetti', 'description' => 'Sweet style Filipino spaghetti', 'price' => 50, 'category' => 'Food', 'available' => true],
            ['name' => 'Pancit Canton', 'description' => 'Stir fried noodles with vegetables', 'price' => 45, 'category' => 'Food', 'available' => true],
            ['name' => 'Burger', 'description' => 'Beef burger with lettuce and tomato', 'price' => 55, 'category' => 'Food', 'available' => true],
            ['name' => 'Hotdog Sandwich', 'description' => 'Grilled hotdog in a bun', 'price' => 30, 'category' => 'Food', 'available' => true],

            // Drinks
            ['name' => 'Bottled Water', 'description' => '500ml purified water', 'price' => 15, 'category' => 'Drinks', 'available' => true],
            ['name' => 'Iced Tea', 'description' => 'Refreshing cold iced tea', 'price' => 25, 'category' => 'Drinks', 'available' => true],
            ['name' => 'Softdrink', 'description' => 'Coke, Sprite, or Royal', 'price' => 25, 'category' => 'Drinks', 'available' => true],
            ['name' => 'Fruit Juice', 'description' => 'Fresh mango or pineapple juice', 'price' => 30, 'category' => 'Drinks', 'available' => true],

            // Snacks
            ['name' => 'Banana Cue', 'description' => 'Caramelized banana on a stick', 'price' => 15, 'category' => 'Snacks', 'available' => true],
            ['name' => 'Camote Cue', 'description' => 'Caramelized sweet potato', 'price' => 15, 'category' => 'Snacks', 'available' => true],
            ['name' => 'Chips', 'description' => 'Assorted chips snacks', 'price' => 20, 'category' => 'Snacks', 'available' => true],
            ['name' => 'Bread Roll', 'description' => 'Soft and fluffy bread roll', 'price' => 10, 'category' => 'Snacks', 'available' => true],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}
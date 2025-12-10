<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed categories
        $categories = [
            [
                'name' => 'Italian',
                'slug' => 'italian',
                'description' => 'Authentic Italian pasta, pizza, and more',
                'icon' => 'fas fa-pizza-slice',
                'color' => 'from-orange-400 to-red-400',
            ],
            [
                'name' => 'Mexican',
                'slug' => 'mexican',
                'description' => 'Spicy and flavorful Mexican cuisine',
                'icon' => 'fas fa-pepper-hot',
                'color' => 'from-green-400 to-yellow-400',
            ],
            [
                'name' => 'Vegetarian',
                'slug' => 'vegetarian',
                'description' => 'Healthy plant-based recipes',
                'icon' => 'fas fa-leaf',
                'color' => 'from-green-400 to-teal-400',
            ],
            [
                'name' => 'Chicken',
                'slug' => 'chicken',
                'description' => 'Delicious chicken recipes',
                'icon' => 'fas fa-drumstick-bite',
                'color' => 'from-yellow-400 to-orange-400',
            ],
            [
                'name' => 'Seafood',
                'slug' => 'seafood',
                'description' => 'Fresh fish and seafood dishes',
                'icon' => 'fas fa-fish',
                'color' => 'from-blue-400 to-cyan-400',
            ],
            [
                'name' => 'Desserts',
                'slug' => 'desserts',
                'description' => 'Sweet treats and baked goods',
                'icon' => 'fas fa-ice-cream',
                'color' => 'from-purple-400 to-pink-400',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create a test user
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create some sample recipes
        \App\Models\Recipe::factory(20)->create();
    }
}
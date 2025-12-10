<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Recipe;

class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        // Temporary dummy data for categories
        $categories = collect([
            (object)[
                'id' => 1,
                'name' => 'Italian',
                'slug' => 'italian',
                'description' => 'Authentic Italian pasta, pizza, and more',
                'icon' => 'fas fa-pizza-slice',
                'color' => 'from-orange-400 to-red-400',
                'recipes_count' => 12,
                'avg_time' => 35
            ],
            (object)[
                'id' => 2,
                'name' => 'Mexican',
                'slug' => 'mexican',
                'description' => 'Spicy and flavorful Mexican cuisine',
                'icon' => 'fas fa-pepper-hot',
                'color' => 'from-green-400 to-yellow-400',
                'recipes_count' => 15,
                'avg_time' => 40
            ],
            (object)[
                'id' => 3,
                'name' => 'Vegetarian',
                'slug' => 'vegetarian',
                'description' => 'Healthy plant-based recipes',
                'icon' => 'fas fa-leaf',
                'color' => 'from-green-400 to-teal-400',
                'recipes_count' => 18,
                'avg_time' => 30
            ],
            (object)[
                'id' => 4,
                'name' => 'Chicken',
                'slug' => 'chicken',
                'description' => 'Delicious chicken recipes',
                'icon' => 'fas fa-drumstick-bite',
                'color' => 'from-yellow-400 to-orange-400',
                'recipes_count' => 22,
                'avg_time' => 45
            ],
            (object)[
                'id' => 5,
                'name' => 'Seafood',
                'slug' => 'seafood',
                'description' => 'Fresh fish and seafood dishes',
                'icon' => 'fas fa-fish',
                'color' => 'from-blue-400 to-cyan-400',
                'recipes_count' => 14,
                'avg_time' => 35
            ],
            (object)[
                'id' => 6,
                'name' => 'Desserts',
                'slug' => 'desserts',
                'description' => 'Sweet treats and baked goods',
                'icon' => 'fas fa-ice-cream',
                'color' => 'from-purple-400 to-pink-400',
                'recipes_count' => 20,
                'avg_time' => 60
            ],
            (object)[
                'id' => 7,
                'name' => 'Indian',
                'slug' => 'indian',
                'description' => 'Spicy and aromatic Indian dishes',
                'icon' => 'fas fa-pepper-hot',
                'color' => 'from-red-400 to-orange-400',
                'recipes_count' => 8,
                'avg_time' => 50
            ],
            (object)[
                'id' => 8,
                'name' => 'Japanese',
                'slug' => 'japanese',
                'description' => 'Fresh and healthy Japanese cuisine',
                'icon' => 'fas fa-fish',
                'color' => 'from-blue-400 to-purple-400',
                'recipes_count' => 9,
                'avg_time' => 40
            ],
        ]);

        $popularRecipes = collect([
            (object)[
                'id' => 1,
                'title' => 'Chocolate Chip Cookies',
                'description' => 'Classic chocolate chip cookies perfect for any occasion. Crispy edges with soft centers.',
                'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'user' => (object)['name' => 'Baker John'],
                'category' => (object)['name' => 'Desserts'],
                'reviews_avg_rating' => 4.8
            ],
            (object)[
                'id' => 2,
                'title' => 'Chicken Biryani',
                'description' => 'Flavorful Indian rice dish with aromatic spices and tender chicken pieces.',
                'image' => 'https://images.unsplash.com/photo-1563379091339-03246963d9d6?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'user' => (object)['name' => 'Chef Raj'],
                'category' => (object)['name' => 'Indian'],
                'reviews_avg_rating' => 4.9
            ],
            (object)[
                'id' => 3,
                'title' => 'Margherita Pizza',
                'description' => 'Classic Neapolitan pizza with fresh mozzarella, tomatoes, and basil leaves.',
                'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'user' => (object)['name' => 'Chef Antonio'],
                'category' => (object)['name' => 'Italian'],
                'reviews_avg_rating' => 4.7
            ],
        ]);

        return view('categories.index', compact('categories', 'popularRecipes'));
    }

    // Show single category with recipes
    public function show($slug)
    {
        // Redirect to recipes by category
        return redirect()->route('recipes.category', $slug);
    }
}
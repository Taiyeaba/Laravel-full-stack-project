@extends('layouts.app')

@section('title', 'Recipe Categories - RecipeShare')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Recipe Categories</h1>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
            Explore recipes by category. Find your next favorite dish!
        </p>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
        @php
            $categoryImages = [
                'italian' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'mexican' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'vegetarian' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'chicken' => 'https://images.unsplash.com/photo-1562967914-608f82629710?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'seafood' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'desserts' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'indian' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'japanese' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            ];
        @endphp

        @foreach($categories as $category)
        <a href="{{ route('recipes.category', $category->slug) }}" 
           class="block transform hover:-translate-y-2 transition duration-300 group">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <!-- Category Image Section - FIXED -->
                <div class="h-40 overflow-hidden">
                    @php
                        $categoryName = strtolower($category->name);
                        $imageUrl = $categoryImages[$categoryName] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <img src="{{ $imageUrl }}" 
                         alt="{{ $category->name }} Cuisine" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-800">{{ $category->name }}</h3>
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $category->recipes_count }} recipes
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">{{ $category->description }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-1"></i>
                            <span>Avg: {{ $category->avg_time }} min</span>
                        </div>
                        <span class="text-orange-500 text-sm font-medium group-hover:translate-x-1 transition duration-300">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </span>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- Popular Recipes -->
    <div class="mb-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Popular Recipes Across Categories</h2>
            <a href="{{ route('recipes.index') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                View All Recipes <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $popularRecipesImages = [
                    1 => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    2 => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    3 => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    4 => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    5 => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    6 => 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    7 => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&h=450&q=80',
                    8 => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                ];
            @endphp

            @foreach($popularRecipes as $recipe)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <a href="{{ route('recipes.show', $recipe->id) }}" class="block">
                    <!-- Recipe Image Section - FIXED -->
                    <div class="relative h-48 overflow-hidden">
                        @php
                            $recipeImage = $popularRecipesImages[$recipe->id] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                        @endphp
                        <img src="{{ $recipeImage }}" 
                             alt="{{ $recipe->title }}" 
                             class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        
                        <div class="absolute top-3 left-3">
                            <span class="bg-white text-orange-600 px-3 py-1 rounded-full text-sm font-medium shadow-sm">
                                <i class="fas fa-clock mr-1"></i> 30 min
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="bg-white text-gray-700 px-3 py-1 rounded-full text-sm font-medium shadow-sm">
                                <i class="fas fa-user-friends mr-1"></i> {{ rand(2, 8) }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                {{ $recipe->category->name }}
                            </span>
                            @auth
                            <button class="text-gray-400 hover:text-red-500 favorite-btn" data-recipe-id="{{ $recipe->id }}">
                                <i class="far fa-heart"></i>
                            </button>
                            @endauth
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2 hover:text-orange-500 transition">{{ $recipe->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($recipe->description, 80) }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                                    {{ strtoupper(substr($recipe->user->name, 0, 1)) }}
                                </div>
                                <span class="text-sm text-gray-700">{{ $recipe->user->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <div class="flex text-yellow-500 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= floor($recipe->reviews_avg_rating ?? 4) ? 'text-yellow-500' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="ml-1 text-gray-700 text-sm">
                                    {{ number_format($recipe->reviews_avg_rating ?? 4.0, 1) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="mb-12">
        <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-8 text-white">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">
                        @php
                            $totalRecipes = 0;
                            foreach($categories as $cat) {
                                $totalRecipes += $cat->recipes_count;
                            }
                        @endphp
                        {{ $totalRecipes }}
                    </div>
                    <div class="text-orange-100">Total Recipes</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">{{ count($categories) }}</div>
                    <div class="text-orange-100">Categories</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">
                        @php
                            $totalAvgTime = 0;
                            foreach($categories as $cat) {
                                $totalAvgTime += $cat->avg_time;
                            }
                            $avgCookTime = count($categories) > 0 ? $totalAvgTime / count($categories) : 0;
                        @endphp
                        {{ number_format($avgCookTime, 0) }}
                    </div>
                    <div class="text-orange-100">Avg Cook Time</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">100%</div>
                    <div class="text-orange-100">Tasty Guarantee</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-8 md:p-12 text-center text-white mb-12">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold mb-4">Ready to Explore More?</h2>
            <p class="text-xl mb-8 opacity-90">Discover thousands of amazing recipes from our community of food lovers!</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a href="{{ route('recipes.index') }}" class="bg-white text-orange-600 font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-utensils mr-2"></i> Browse All Recipes
                </a>
                @guest
                <a href="{{ route('register') }}" class="bg-transparent border-2 border-white text-white font-bold px-8 py-3 rounded-full hover:bg-white hover:text-orange-600 transition duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i> Join Free
                </a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Tips Section -->
    <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Cooking Tips & Tricks</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Time Saving Tips</h3>
                <p class="text-gray-600 text-sm">Learn how to prepare meals faster without compromising taste.</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Healthy Cooking</h3>
                <p class="text-gray-600 text-sm">Discover healthy alternatives for your favorite recipes.</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-seedling text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Seasonal Ingredients</h3>
                <p class="text-gray-600 text-sm">Make the most of seasonal produce for fresher flavors.</p>
            </div>
        </div>
    </div>
</div>

@auth
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Favorite button functionality
    document.querySelectorAll('.favorite-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const recipeId = this.getAttribute('data-recipe-id');
            const heartIcon = this.querySelector('i');
            
            // Toggle heart icon
            if (heartIcon.classList.contains('far')) {
                heartIcon.classList.remove('far');
                heartIcon.classList.add('fas', 'text-red-500');
                alert('Added to favorites!');
            } else {
                heartIcon.classList.remove('fas', 'text-red-500');
                heartIcon.classList.add('far');
                alert('Removed from favorites!');
            }
        });
    });
});
</script>
@endsection
@endauth

<style>
    /* Additional styles for better image display */
    img {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    .group:hover img {
        transform: scale(1.05);
        transition: transform 0.5s ease;
    }
</style>
@endsection
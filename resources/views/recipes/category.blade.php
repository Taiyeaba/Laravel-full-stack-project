@extends('layouts.app')

@section('title', $category->name . ' Recipes - RecipeShare')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm text-gray-600 mb-6">
        <a href="/" class="hover:text-orange-500">Home</a>
        <i class="fas fa-chevron-right mx-2"></i>
        <a href="{{ route('recipes.index') }}" class="hover:text-orange-500">Recipes</a>
        <i class="fas fa-chevron-right mx-2"></i>
        <span class="text-gray-800 font-medium">{{ $category->name }}</span>
    </nav>

    <!-- Category Header -->
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">{{ $category->name }} Recipes</h1>
        <p class="text-gray-600 text-lg">{{ $category->description }}</p>
        <div class="mt-4 flex items-center space-x-4">
            <span class="bg-orange-100 text-orange-800 px-4 py-1 rounded-full text-sm font-medium">
                <i class="fas fa-utensils mr-1"></i> {{ $recipes->count() }} Recipes
            </span>
        </div>
    </div>

    <!-- Recipes Grid -->
    @if($recipes->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($recipes as $recipe)
        <div class="recipe-card bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition duration-300">
            <a href="{{ route('recipes.show', $recipe->id) }}">
                <!-- Image Section -->
                <div class="relative h-48">
                    @php
                        // Recipe ID অনুসারে image select
                        $recipeId = $recipe->id;
                        $imageUrls = [
                            1 => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            2 => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            3 => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            4 => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            5 => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            6 => 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            7 => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            8 => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            9 => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            10 => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            11 => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                            12 => 'https://images.unsplash.com/photo-1476224203421-9ac39bcb3327?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                        ];
                        
                        $selectedImage = isset($imageUrls[$recipeId]) 
                            ? $imageUrls[$recipeId] 
                            : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';
                    @endphp
                    
                    <img src="{{ $selectedImage }}" 
                         alt="{{ $recipe->title }}" 
                         class="w-full h-full object-cover">
                    
                    <div class="absolute top-3 left-3">
                        <span class="bg-white text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-clock mr-1"></i> {{ $recipe->prep_time + $recipe->cook_time }} min
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="bg-white text-gray-700 px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-user-friends mr-1"></i> {{ $recipe->servings }}
                        </span>
                    </div>
                </div>
                
                <!-- Recipe Details -->
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $recipe->difficulty == 'easy' ? 'bg-green-100 text-green-800' : 
                                  ($recipe->difficulty == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($recipe->difficulty) }}
                            </span>
                            @if(isset($recipe->category) && $recipe->category)
                            <span class="ml-2 inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $recipe->category->name }}
                            </span>
                            @endif
                        </div>
                        @auth
                        <button class="text-gray-400 hover:text-red-500 favorite-btn" 
                                data-recipe-id="{{ $recipe->id }}">
                            <i class="far fa-heart"></i>
                        </button>
                        @endauth
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-2 hover:text-orange-500 transition">
                        {{ $recipe->title }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">
                        {{ Str::limit($recipe->description, 100) }}
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            @if(isset($recipe->user) && $recipe->user)
                            <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                                {{ strtoupper(substr($recipe->user->name, 0, 1)) }}
                            </div>
                            <span class="text-gray-700 text-sm">{{ $recipe->user->name }}</span>
                            @endif
                        </div>
                        <div class="flex items-center text-yellow-500">
                            <i class="fas fa-star"></i>
                            <span class="ml-1 text-gray-700 text-sm">
                                {{ $recipe->reviews_count ?? 0 }} reviews
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if(method_exists($recipes, 'links'))
    <div class="mt-8">
        {{ $recipes->links() }}
    </div>
    @endif
    @else
    <div class="text-center py-12">
        <div class="text-5xl text-gray-300 mb-4">
            <i class="fas fa-utensils"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">No recipes found in this category</h3>
        <p class="text-gray-500 mb-6">Be the first to share a {{ strtolower($category->name) }} recipe!</p>
        @auth
        <a href="{{ route('recipes.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white font-medium rounded-lg hover:shadow-lg transition duration-300">
            <i class="fas fa-plus mr-2"></i> Create Recipe
        </a>
        @endauth
    </div>
    @endif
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
            
            fetch(`/recipes/${recipeId}/favorite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (heartIcon.classList.contains('far')) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas', 'text-red-500');
                } else {
                    heartIcon.classList.remove('fas', 'text-red-500');
                    heartIcon.classList.add('far');
                }
            })
            .catch(error => {
                // Fallback if API fails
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
});
</script>
@endsection
@endauth
@endsection